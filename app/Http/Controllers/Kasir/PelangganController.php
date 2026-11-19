<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pelanggan::query();
        if (\Illuminate\Support\Facades\Schema::hasTable('transaksi')) {
            $query->withCount('transaksi');
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $pelanggan = $query->latest()->paginate(15)->withQueryString();

        return view('kasir.pelanggan.index', compact('pelanggan'));
    }

    public function searchJson(Request $request): JsonResponse
    {
        $search = $request->input('q');
        $data = Pelanggan::query()
            ->when($search, function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get(['id', 'nama', 'no_telepon', 'alamat', 'berhak_bayar_setelah_ambil']);

        return response()->json($data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:20', 'unique:pelanggan,no_telepon'],
            'alamat' => ['required', 'string'],
            'berhak_bayar_setelah_ambil' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'no_telepon.unique' => 'Nomor telepon sudah terdaftar.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $validated['berhak_bayar_setelah_ambil'] = $request->boolean('berhak_bayar_setelah_ambil');

        Pelanggan::create($validated);

        return redirect()->route('kasir.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function update(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_telepon' => ['required', 'string', 'max:20', 'unique:pelanggan,no_telepon,' . $pelanggan->id],
            'alamat' => ['required', 'string'],
            'berhak_bayar_setelah_ambil' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'no_telepon.unique' => 'Nomor telepon sudah terdaftar.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $validated['berhak_bayar_setelah_ambil'] = $request->boolean('berhak_bayar_setelah_ambil');

        $pelanggan->update($validated);

        return redirect()->route('kasir.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }
}
