<?php

namespace App\Http\Controllers\Produksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\TahapLayanan;
use App\Models\RiwayatStatusProduksi;
use App\Models\PerubahanTransaksi;
use App\Models\LaporanKerusakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProduksiController extends Controller
{
    /**
     * Tampilkan antrean cucian untuk produksi.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with(['pelanggan', 'jenisLayanan.tahapLayanan', 'detailPakaian', 'riwayatStatusProduksi.tahapLayanan', 'laporanKerusakan'])
            ->whereNotIn('status_transaksi', ['Dibatalkan', 'Sudah Diambil'])
            ->orderBy('tanggal_terima', 'asc');

        if ($request->filled('status')) {
            $query->where('status_transaksi', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('no_nota', 'like', "%{$q}%")
                  ->orWhereHas('pelanggan', function ($p) use ($q) {
                      $p->where('nama', 'like', "%{$q}%")
                        ->orWhere('no_telepon', 'like', "%{$q}%");
                  });
            });
        }

        $transaksiList = $query->paginate(15)->withQueryString();

        // Hitung statistik antrean
        $counts = [
            'total_aktif' => Transaksi::whereNotIn('status_transaksi', ['Dibatalkan', 'Sudah Diambil', 'Selesai'])->count(),
            'diterima' => Transaksi::where('status_transaksi', 'Diterima')->count(),
            'dicuci' => Transaksi::where('status_transaksi', 'Dicuci')->count(),
            'dikeringkan' => Transaksi::where('status_transaksi', 'Dikeringkan')->count(),
            'disetrika' => Transaksi::where('status_transaksi', 'Disetrika')->count(),
            'selesai' => Transaksi::where('status_transaksi', 'Selesai')->count(),
        ];

        return view('produksi.antrean', compact('transaksiList', 'counts'));
    }

    /**
     * Maju ke tahap produksi berikutnya secara berurutan (Rule 7).
     */
    public function majuTahap(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500',
            'tahap_layanan_id' => 'nullable|integer',
        ]);

        if (in_array($transaksi->status_transaksi, ['Selesai', 'Sudah Diambil', 'Dibatalkan'])) {
            return back()->with('error', "Transaksi dalam status {$transaksi->status_transaksi} tidak dapat diubah tahap produksinya.");
        }

        $nextTahap = $transaksi->nextTahap();

        // Validasi jika pengguna mengirim tahap_layanan_id spesifik, harus cocok dengan tahap berikutnya
        if ($request->filled('tahap_layanan_id') && $nextTahap) {
            if ((int)$request->tahap_layanan_id !== (int)$nextTahap->id) {
                return back()->with('error', "Tahap produksi harus berurutan. Tahap selanjutnya yang harus diproses adalah '{$nextTahap->nama_tahap}'.");
            }
        }

        return DB::transaction(function () use ($transaksi, $nextTahap, $request) {
            $waktu = now();
            $petugasId = Auth::id();

            if ($nextTahap) {
                // Maju ke tahap berikutnya
                $namaTahap = $nextTahap->nama_tahap;
                $tahapId = $nextTahap->id;

                // Tentukan mapping status_transaksi yang sesuai enum
                $newStatus = match (true) {
                    stripos($namaTahap, 'cuci') !== false || stripos($namaTahap, 'wash') !== false || stripos($namaTahap, 'clean') !== false => 'Dicuci',
                    stripos($namaTahap, 'kering') !== false || stripos($namaTahap, 'dry') !== false => 'Dikeringkan',
                    stripos($namaTahap, 'setrika') !== false || stripos($namaTahap, 'press') !== false => 'Disetrika',
                    in_array($namaTahap, ['Dicuci', 'Dikeringkan', 'Disetrika']) => $namaTahap,
                    default => 'Dicuci',
                };

                $transaksi->status_transaksi = $newStatus;
                $transaksi->save();

                RiwayatStatusProduksi::create([
                    'transaksi_id' => $transaksi->id,
                    'tahap_layanan_id' => $tahapId,
                    'nama_tahap' => $namaTahap,
                    'waktu_ubah' => $waktu,
                    'catatan' => $request->catatan ?? "Maju ke tahap {$namaTahap}",
                    'petugas_id' => $petugasId,
                ]);

                return back()->with('success', "Tahap produksi transaksi #{$transaksi->no_nota} berhasil diperbarui ke '{$namaTahap}'.");
            } else {
                // Semua tahap telah selesai -> Ubah status jadi Selesai
                $transaksi->status_transaksi = 'Selesai';
                $transaksi->save();

                RiwayatStatusProduksi::create([
                    'transaksi_id' => $transaksi->id,
                    'tahap_layanan_id' => null,
                    'nama_tahap' => 'Selesai',
                    'waktu_ubah' => $waktu,
                    'catatan' => $request->catatan ?? 'Seluruh tahapan produksi selesai dikerjakan.',
                    'petugas_id' => $petugasId,
                ]);

                return back()->with('success', "Seluruh tahap produksi transaksi #{$transaksi->no_nota} telah SELESAI!");
            }
        });
    }

    /**
     * Catat / revisi berat aktual pada saat proses produksi (Rule 6).
     */
    public function catatBeratAktual(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'berat_aktual' => 'required|numeric|gt:0',
        ]);

        if (in_array($transaksi->status_transaksi, ['Sudah Diambil', 'Dibatalkan'])) {
            return back()->with('error', "Transaksi yang sudah diambil atau dibatalkan tidak dapat diubah beratnya.");
        }

        $beratLama = (float) $transaksi->berat_aktual;
        $beratBaru = (float) $request->berat_aktual;

        if ($beratBaru === $beratLama) {
            return back()->with('info', "Berat aktual sama dengan sebelumnya, tidak ada perubahan.");
        }

        return DB::transaction(function () use ($transaksi, $beratLama, $beratBaru) {
            $jenis = $transaksi->jenisLayanan;

            if ($jenis->metode_hitung === 'BERAT') {
                $potongan = $transaksi->voucher ? (int) $transaksi->voucher->nilai_potongan : 0;
                $biayaBaru = max(0, (int) round($transaksi->harga_satuan_tersimpan * $beratBaru) - $potongan);
                $selisih = $biayaBaru - (int) $transaksi->total_biaya;

                PerubahanTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'jenis_perubahan' => 'BERAT',
                    'nilai_lama' => "{$beratLama} kg",
                    'nilai_baru' => "{$beratBaru} kg",
                    'selisih_biaya' => $selisih,
                    'waktu' => now(),
                    'petugas_id' => Auth::id(),
                ]);

                $transaksi->berat_aktual = $beratBaru;
                $transaksi->total_biaya = $biayaBaru;

                // Update status pembayaran
                $totalDibayar = $transaksi->totalDibayar();
                $totalKompensasi = $transaksi->totalKompensasi();
                if ($totalDibayar + $totalKompensasi >= $biayaBaru) {
                    $transaksi->status_pembayaran = 'Lunas';
                } else {
                    $transaksi->status_pembayaran = 'Belum Lunas';
                }

                $transaksi->save();

                $msg = "Berat aktual berhasil dicatat ({$beratLama} kg → {$beratBaru} kg). Total biaya diperbarui menjadi Rp " . number_format($biayaBaru, 0, ',', '.');
                if ($transaksi->kelebihanBayar() > 0) {
                    $msg .= ". Terdapat kelebihan bayar sebesar Rp " . number_format($transaksi->kelebihanBayar(), 0, ',', '.');
                }

                return back()->with('success', $msg);
            } else {
                // Untuk layanan berbasis jumlah, berat aktual hanya informasi fisik timbangan
                $transaksi->berat_aktual = $beratBaru;
                $transaksi->save();

                return back()->with('success', "Berat fisik cucian berhasil dicatat: {$beratBaru} kg.");
            }
        });
    }

    /**
     * Buat laporan kerusakan atau kehilangan (Rule 8).
     */
    public function storeKerusakan(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'detail_pakaian_id' => 'nullable|exists:detail_pakaian,id',
            'jenis_kejadian' => 'required|in:RUSAK,HILANG',
            'deskripsi' => 'required|string|max:1000',
            'nilai_kompensasi' => 'required|integer|min:0',
        ]);

        return DB::transaction(function () use ($transaksi, $request) {
            $laporan = LaporanKerusakan::create([
                'transaksi_id' => $transaksi->id,
                'detail_pakaian_id' => $request->detail_pakaian_id,
                'jenis_kejadian' => $request->jenis_kejadian,
                'deskripsi' => $request->deskripsi,
                'nilai_kompensasi' => (int) $request->nilai_kompensasi,
                'tanggal' => now(),
                'petugas_id' => Auth::id(),
            ]);

            // Cek apakah kompensasi melunasi sisa tagihan
            if ($transaksi->hitungSisaTagihan() === 0 && $transaksi->status_pembayaran !== 'Lunas') {
                $transaksi->status_pembayaran = 'Lunas';
                $transaksi->save();
            }

            return back()->with('success', "Laporan {$request->jenis_kejadian} berhasil dicatat. Nilai kompensasi Rp " . number_format($request->nilai_kompensasi, 0, ',', '.') . " mengurangi sisa tagihan.");
        });
    }
}
