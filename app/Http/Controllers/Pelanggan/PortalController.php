<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalController extends Controller
{
    /**
     * Dashboard ringkasan pelanggan.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return view('pelanggan.dashboard', [
                'pelanggan' => null,
                'activePesanan' => collect(),
                'recentPesanan' => collect(),
                'activeVouchers' => collect(),
                'counts' => ['aktif' => 0, 'selesai' => 0, 'tagihan' => 0],
            ]);
        }

        $allPesanan = Transaksi::where('pelanggan_id', $pelanggan->id)
            ->with(['jenisLayanan', 'riwayatStatusProduksi'])
            ->latest('tanggal_terima')
            ->get();

        $activePesanan = $allPesanan->whereNotIn('status_transaksi', ['Sudah Diambil', 'Dibatalkan']);
        $recentPesanan = $allPesanan->take(5);

        // Hitung total sisa tagihan
        $totalTagihan = $allPesanan->sum(fn($t) => $t->hitungSisaTagihan());

        // Voucher yang masih berlaku dan aktif
        $activeVouchers = Voucher::where('status_penggunaan', 'AKTIF')
            ->whereDate('masa_berlaku', '>=', now())
            ->get();

        $counts = [
            'aktif' => $activePesanan->count(),
            'selesai' => $allPesanan->where('status_transaksi', 'Sudah Diambil')->count(),
            'tagihan' => $totalTagihan,
        ];

        return view('pelanggan.dashboard', compact('pelanggan', 'activePesanan', 'recentPesanan', 'activeVouchers', 'counts'));
    }

    /**
     * Daftar seluruh riwayat pesanan milik pelanggan.
     */
    public function pesanan(Request $request)
    {
        $user = Auth::user();
        $pelanggan = $user->pelanggan;

        if (!$pelanggan) {
            return redirect()->route('pelanggan.dashboard')->with('error', 'Akun Anda belum terhubung ke data pelanggan.');
        }

        $query = Transaksi::where('pelanggan_id', $pelanggan->id)
            ->with(['jenisLayanan', 'riwayatStatusProduksi', 'itemPengantaran'])
            ->latest('tanggal_terima');

        if ($request->filled('status')) {
            $query->where('status_transaksi', $request->status);
        }

        if ($request->filled('q')) {
            $query->where('no_nota', 'like', "%{$request->q}%");
        }

        $pesananList = $query->paginate(10)->withQueryString();

        return view('pelanggan.pesanan', compact('pesananList', 'pelanggan'));
    }

    /**
     * Detail pelacakan status cucian, timeline, tagihan, dan pengantaran milik sendiri.
     * Rule: Coba akses pesanan milik pelanggan lain WAJIB menghasilkan 403 Forbidden!
     */
    public function detailPesanan(Transaksi $transaksi)
    {
        $user = Auth::user();

        // Otorisasi ketat (Rule: Akses pesanan orang lain -> 403)
        if ($user->role === 'Pelanggan') {
            if (!$user->pelanggan_id || (int)$transaksi->pelanggan_id !== (int)$user->pelanggan_id) {
                abort(403, 'Akses Ditolak: Anda hanya berhak melihat data pesanan milik Anda sendiri.');
            }
        }

        $transaksi->load([
            'jenisLayanan.tahapLayanan',
            'detailPakaian.laporanKerusakan',
            'riwayatStatusProduksi.petugas',
            'pembayaran.petugas',
            'laporanKerusakan.petugas',
            'voucher',
            'itemPengantaran.pengantaran.petugas',
        ]);

        return view('pelanggan.show', compact('transaksi'));
    }

    /**
     * Daftar voucher diskon aktif yang siap dipakai saat laundry.
     */
    public function vouchers()
    {
        $vouchers = Voucher::where('status_penggunaan', 'AKTIF')
            ->whereDate('masa_berlaku', '>=', now())
            ->orderBy('masa_berlaku', 'asc')
            ->get();

        return view('pelanggan.vouchers', compact('vouchers'));
    }
}
