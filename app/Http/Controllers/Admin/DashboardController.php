<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\LaporanKerusakan;
use App\Models\JenisLayanan;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan eksekutif usaha laundry untuk Admin (Pemilik).
     */
    public function index()
    {
        // 1. Total Uang Masuk (Kas Masuk)
        $totalUangMasuk = (int) Pembayaran::sum('jumlah');
        $uangMasukBulanIni = (int) Pembayaran::whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah');

        // 2. Piutang Usaha (Tagihan belum terbayar dari pesanan yang tidak dibatalkan)
        $transaksiBelumLunas = Transaksi::where('status_transaksi', '!=', 'Dibatalkan')
            ->where('status_pembayaran', '!=', 'Lunas')
            ->get();
        $totalPiutang = $transaksiBelumLunas->sum(fn($t) => $t->hitungSisaTagihan());

        // 3. Ringkasan Laporan Kerusakan / Kehilangan
        $totalInsiden = LaporanKerusakan::count();
        $totalKompensasi = (int) LaporanKerusakan::sum('nilai_kompensasi');
        $laporanKerusakanList = LaporanKerusakan::with(['transaksi.pelanggan', 'detailPakaian', 'petugas'])
            ->latest('tanggal')
            ->take(5)
            ->get();

        // 4. Nilai Transaksi per Jenis Layanan
        $layananStats = JenisLayanan::withCount(['transaksi' => function ($q) {
                $q->where('status_transaksi', '!=', 'Dibatalkan');
            }])
            ->withSum(['transaksi' => function ($q) {
                $q->where('status_transaksi', '!=', 'Dibatalkan');
            }], 'total_biaya')
            ->get()
            ->map(function ($layanan) {
                return [
                    'nama' => $layanan->nama,
                    'total_transaksi' => $layanan->transaksi_count,
                    'total_nilai' => (int) ($layanan->transaksi_sum_total_biaya ?? 0),
                    'satuan' => $layanan->satuan,
                ];
            });

        // 5. Status Cucian Berjalan
        $statusCounts = [
            'Diterima' => Transaksi::where('status_transaksi', 'Diterima')->count(),
            'Dicuci' => Transaksi::where('status_transaksi', 'Dicuci')->count(),
            'Dikeringkan' => Transaksi::where('status_transaksi', 'Dikeringkan')->count(),
            'Disetrika' => Transaksi::where('status_transaksi', 'Disetrika')->count(),
            'Selesai' => Transaksi::where('status_transaksi', 'Selesai')->count(),
            'Sudah Diambil' => Transaksi::where('status_transaksi', 'Sudah Diambil')->count(),
            'Dibatalkan' => Transaksi::where('status_transaksi', 'Dibatalkan')->count(),
        ];

        // 6. Transaksi Terbaru
        $recentTransaksi = Transaksi::with(['pelanggan', 'jenisLayanan'])
            ->latest('tanggal_terima')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUangMasuk',
            'uangMasukBulanIni',
            'totalPiutang',
            'totalInsiden',
            'totalKompensasi',
            'laporanKerusakanList',
            'layananStats',
            'statusCounts',
            'recentTransaksi'
        ));
    }
}
