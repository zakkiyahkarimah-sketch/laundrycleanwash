<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan Web Profile / Company Landing Page sesuai desain EXPRESS Fast & Clean.
     */
    public function index(Request $request): View
    {
        // Ambil data layanan & tarif aktif untuk ditampilkan di web profile
        $services = JenisLayanan::with(['tarifLayanan', 'tahapLayanan'])->get();

        // Fitur Lacak Pesanan Mandiri (Tracking Nota tanpa harus login)
        $trackedTransaksi = null;
        $searchPerformed = false;

        if ($request->filled('nota')) {
            $searchPerformed = true;
            $trackedTransaksi = Transaksi::with([
                'pelanggan',
                'jenisLayanan.tahapLayanan',
                'riwayatStatusProduksi.tahapLayanan',
                'detailPakaian',
                'itemPengantaran.pengantaran',
                'voucher',
            ])->where('no_nota', trim($request->nota))->first();
        }

        // Voucher promo yang aktif
        $vouchers = Voucher::where('status_penggunaan', 'AKTIF')
            ->whereDate('masa_berlaku', '>=', now())
            ->take(3)
            ->get();

        return view('welcome', compact('services', 'trackedTransaksi', 'searchPerformed', 'vouchers'));
    }

    /**
     * Endpoint pencarian pelacakan status pesanan.
     */
    public function lacak(Request $request)
    {
        $nota = trim($request->input('nota', $request->input('no_nota', '')));

        if (empty($nota)) {
            return redirect()->route('home')->with('error', 'Masukkan nomor nota untuk melacak cucian Anda.');
        }

        // Cek apakah nota ada
        $exists = Transaksi::where('no_nota', $nota)->exists();
        if (!$exists) {
            return redirect()->to(route('home', ['nota' => $nota]) . '#lacak')
                ->with('error', "Nomor nota '{$nota}' tidak ditemukan dalam sistem.");
        }

        return redirect()->to(route('home', ['nota' => $nota]) . '#lacak');
    }

    /**
     * Endpoint pemesanan mandiri oleh pelanggan (cukup pilih layanan, nama, dan no. HP).
     */
    public function pesan(Request $request)
    {
        $validated = $request->validate([
            'jenis_layanan_id' => ['required', 'exists:jenis_layanan,id'],
            'nama'             => ['required', 'string', 'max:100'],
            'no_telepon'       => ['required', 'string', 'max:20'],
            'alamat'           => ['required', 'string', 'max:500'],
        ], [
            'jenis_layanan_id.required' => 'Silakan pilih layanan terlebih dahulu.',
            'jenis_layanan_id.exists'   => 'Layanan yang dipilih tidak valid.',
            'nama.required'             => 'Nama wajib diisi.',
            'no_telepon.required'       => 'Nomor handphone wajib diisi.',
            'alamat.required'           => 'Alamat wajib diisi.',
        ]);

        $layanan = JenisLayanan::with('tarifLayanan')->findOrFail($validated['jenis_layanan_id']);
        $tarif = $layanan->getTarif('REGULER') ?? $layanan->tarifLayanan->first();

        if (!$tarif) {
            return redirect()->to(route('home') . '#pesan')
                ->withInput()
                ->with('error', 'Tarif untuk layanan ini belum tersedia.');
        }

        $stafId = User::where('role', 'Kasir')->value('id') ?? User::value('id');
        if (!$stafId) {
            return redirect()->to(route('home') . '#pesan')
                ->withInput()
                ->with('error', 'Sistem belum siap menerima pesanan (data staf belum tersedia).');
        }

        $transaksi = DB::transaction(function () use ($validated, $layanan, $tarif, $stafId) {
            $noTelepon = trim($validated['no_telepon']);
            $nama = trim($validated['nama']);
            $alamat = trim($validated['alamat']);

            $pelanggan = Pelanggan::firstOrCreate(
                ['no_telepon' => $noTelepon],
                [
                    'nama' => $nama,
                    'alamat' => $alamat,
                    'berhak_bayar_setelah_ambil' => false,
                ]
            );

            if ($pelanggan->nama !== $nama || $pelanggan->alamat !== $alamat) {
                $pelanggan->update([
                    'nama' => $nama,
                    'alamat' => $alamat,
                ]);
            }

            return Transaksi::create([
                'no_nota'                => Transaksi::generateNoNota(),
                'tanggal_terima'         => now(),
                'pelanggan_id'           => $pelanggan->id,
                'jenis_layanan_id'       => $layanan->id,
                'tingkat_kecepatan'      => $tarif->tingkat_kecepatan,
                'berat_aktual'           => 0,
                'jumlah_pakaian'         => 0,
                'harga_satuan_tersimpan' => $tarif->harga,
                'total_biaya'            => 0,
                'status_pembayaran'      => 'Belum Lunas',
                'status_transaksi'       => 'Diterima',
                'catatan_khusus'         => 'Pesanan mandiri pelanggan (menunggu penimbangan di outlet)',
                'dibuat_oleh'            => $stafId,
            ]);
        });

        return redirect()->to(route('home', ['nota' => $transaksi->no_nota]) . '#lacak')
            ->with('success', "Pesanan berhasil dibuat! Simpan nomor nota Anda: {$transaksi->no_nota}");
    }
}
