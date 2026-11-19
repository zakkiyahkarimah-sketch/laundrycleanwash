<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisLayanan;
use App\Models\TarifLayanan;
use App\Models\TahapLayanan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class LayananController extends Controller
{
    public function index(): View
    {
        $query = JenisLayanan::with(['tarifLayanan', 'tahapLayanan']);
        if (\Illuminate\Support\Facades\Schema::hasTable('transaksi')) {
            $query->withCount('transaksi');
        }
        $layanan = $query->get();

        return view('admin.layanan.index', compact('layanan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'metode_hitung' => ['required', 'in:BERAT,JUMLAH'],
            'satuan' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
            'harga_reguler' => ['required', 'integer', 'min:0'],
            'harga_express' => ['required', 'integer', 'min:0'],
        ], [
            'nama.required' => 'Nama layanan wajib diisi.',
            'metode_hitung.required' => 'Pilih metode hitung (BERAT atau JUMLAH).',
            'harga_reguler.required' => 'Harga tarif reguler wajib diisi.',
            'harga_express.required' => 'Harga tarif express wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {
            $layanan = JenisLayanan::create([
                'nama' => $validated['nama'],
                'metode_hitung' => $validated['metode_hitung'],
                'satuan' => $validated['satuan'],
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            // Default Tarif Reguler & Express
            TarifLayanan::create([
                'jenis_layanan_id' => $layanan->id,
                'tingkat_kecepatan' => 'REGULER',
                'harga' => $validated['harga_reguler'],
                'berlaku_mulai' => now()->toDateString(),
            ]);

            TarifLayanan::create([
                'jenis_layanan_id' => $layanan->id,
                'tingkat_kecepatan' => 'EXPRESS',
                'harga' => $validated['harga_express'],
                'berlaku_mulai' => now()->toDateString(),
            ]);

            // Default Tahapan Produksi: Dicuci -> Dikeringkan -> Disetrika
            $defaultTahap = ['Dicuci', 'Dikeringkan', 'Disetrika'];
            foreach ($defaultTahap as $idx => $tahap) {
                TahapLayanan::create([
                    'jenis_layanan_id' => $layanan->id,
                    'nama_tahap' => $tahap,
                    'urutan' => $idx + 1,
                ]);
            }
        });

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Jenis layanan baru beserta tarif dan tahapan produksi berhasil dibuat.');
    }

    public function update(Request $request, JenisLayanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'metode_hitung' => ['required', 'in:BERAT,JUMLAH'],
            'satuan' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $layanan->update($validated);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Informasi layanan berhasil diperbarui.');
    }

    public function storeTarif(Request $request, JenisLayanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'tingkat_kecepatan' => ['required', 'in:REGULER,EXPRESS'],
            'harga' => ['required', 'integer', 'min:0'],
            'berlaku_mulai' => ['required', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:berlaku_mulai'],
        ]);

        $layanan->tarifLayanan()->create($validated);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Tarif baru berhasil ditambahkan untuk layanan ' . $layanan->nama . '.');
    }

    public function destroyTarif(TarifLayanan $tarif): RedirectResponse
    {
        $tarif->delete();
        return redirect()->route('admin.layanan.index')->with('success', 'Tarif berhasil dihapus.');
    }

    public function storeTahap(Request $request, JenisLayanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tahap' => ['required', 'string', 'max:50'],
            'urutan' => ['required', 'integer', 'min:1'],
        ]);

        // Cek duplikasi urutan
        if ($layanan->tahapLayanan()->where('urutan', $validated['urutan'])->exists()) {
            return back()->with('error', 'Urutan tahap ' . $validated['urutan'] . ' sudah ada pada layanan ini.');
        }

        $layanan->tahapLayanan()->create($validated);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Tahapan produksi baru berhasil ditambahkan.');
    }

    public function destroyTahap(TahapLayanan $tahap): RedirectResponse
    {
        $tahap->delete();
        return redirect()->route('admin.layanan.index')->with('success', 'Tahapan produksi berhasil dihapus.');
    }

    public function destroy(JenisLayanan $layanan): RedirectResponse
    {
        // Aturan Bisnis 11: Layanan yang masih dipakai transaksi aktif tidak boleh dihapus.
        if (class_exists(\App\Models\Transaksi::class)) {
            $hasActiveTransactions = $layanan->transaksi()
                ->whereNotIn('status_transaksi', ['Sudah Diambil', 'Dibatalkan'])
                ->exists();

            if ($hasActiveTransactions) {
                return back()->with('error', 'Layanan "' . $layanan->nama . '" tidak boleh dihapus karena masih digunakan pada transaksi aktif.');
            }
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
