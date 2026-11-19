<?php

namespace App\Http\Controllers;

use App\Models\JenisLayanan;
use App\Models\Transaksi;
use App\Models\Voucher;
use Illuminate\Http\Request;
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
}
