<?php

namespace App\Http\Controllers\Pengantar;

use App\Http\Controllers\Controller;
use App\Models\Pengantaran;
use App\Models\ItemPengantaran;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PengantaranController extends Controller
{
    /**
     * Daftar tugas pengantaran (batch).
     */
    public function index(Request $request)
    {
        $query = Pengantaran::with(['petugas', 'items.transaksi.pelanggan'])
            ->latest('tanggal');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('keterangan', 'like', "%{$q}%")
                  ->orWhereHas('items.transaksi', function ($t) use ($q) {
                      $t->where('no_nota', 'like', "%{$q}%")
                        ->orWhereHas('pelanggan', function ($p) use ($q) {
                            $p->where('nama', 'like', "%{$q}%")
                              ->orWhere('alamat', 'like', "%{$q}%");
                        });
                  });
            });
        }

        $pengantaranList = $query->paginate(10)->withQueryString();

        // Hitung total item aktif yang belum selesai diantar
        $pendingItemsCount = ItemPengantaran::whereIn('status', ['Menunggu', 'Diambil', 'Dalam Perjalanan'])->count();

        return view('pengantar.tugas.index', compact('pengantaranList', 'pendingItemsCount'));
    }

    /**
     * Form pembuatan batch pengantaran baru dari transaksi berstatus Selesai.
     */
    public function create()
    {
        // Hanya transaksi berstatus Selesai dengan alamat lengkap yang belum aktif di pengantaran lain (Rule 10)
        $activeItemTrxIds = ItemPengantaran::whereIn('status', ['Menunggu', 'Diambil', 'Dalam Perjalanan'])->pluck('transaksi_id');

        $readyTransaksi = Transaksi::with(['pelanggan', 'jenisLayanan'])
            ->where('status_transaksi', 'Selesai')
            ->whereNotIn('id', $activeItemTrxIds)
            ->whereHas('pelanggan', function ($q) {
                $q->whereNotNull('alamat')->where('alamat', '!=', '');
            })
            ->latest('tanggal_terima')
            ->get();

        return view('pengantar.tugas.create', compact('readyTransaksi'));
    }

    /**
     * Simpan batch pengantaran baru (Rule 10).
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
            'keterangan' => 'nullable|string|max:500',
            'transaksi_ids' => 'required|array|min:1',
            'transaksi_ids.*' => 'required|integer|exists:transaksi,id',
        ], [
            'transaksi_ids.required' => 'Pilih minimal satu transaksi cucian yang akan diantar.',
            'transaksi_ids.min' => 'Pilih minimal satu transaksi cucian yang akan diantar.',
        ]);

        foreach ($request->transaksi_ids as $trxId) {
            $trx = Transaksi::with('pelanggan')->findOrFail($trxId);

            // Validasi Rule 10: Status Selesai dan Alamat Lengkap
            if ($trx->status_transaksi !== 'Selesai') {
                return back()->with('error', "Transaksi #{$trx->no_nota} belum berstatus Selesai.");
            }

            if (empty(trim($trx->pelanggan->alamat ?? ''))) {
                return back()->with('error', "Transaksi #{$trx->no_nota} gagal dijadwalkan: Alamat pelanggan belum lengkap.");
            }
        }

        return DB::transaction(function () use ($request) {
            $pengantaran = Pengantaran::create([
                'tanggal' => $request->tanggal ? now()->parse($request->tanggal) : now(),
                'keterangan' => $request->keterangan ?? 'Pengantaran pakaian bersih',
                'petugas_id' => Auth::id(),
            ]);

            foreach ($request->transaksi_ids as $trxId) {
                ItemPengantaran::create([
                    'pengantaran_id' => $pengantaran->id,
                    'transaksi_id' => $trxId,
                    'status' => 'Menunggu',
                    'jumlah_gagal' => 0,
                ]);
            }

            return redirect()->route('pengantar.tugas.show', $pengantaran)
                ->with('success', "Batch pengantaran baru berhasil dibuat dengan " . count($request->transaksi_ids) . " item pesanan.");
        });
    }

    /**
     * Detail item pengantaran dalam batch.
     */
    public function show(Pengantaran $pengantaran)
    {
        $pengantaran->load(['petugas', 'items.transaksi.pelanggan', 'items.transaksi.jenisLayanan', 'items.transaksi.detailPakaian']);

        return view('pengantar.tugas.show', compact('pengantaran'));
    }

    /**
     * Update alur status item pengantaran: Menunggu -> Diambil -> Dalam Perjalanan -> Diterima / Gagal (Rule 10).
     */
    public function updateStatusItem(Request $request, ItemPengantaran $item)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Diambil,Dalam Perjalanan,Diterima,Gagal',
            'alasan_gagal' => 'nullable|string|max:500',
            'bayar_di_tempat' => 'nullable|integer|min:0',
            'metode_pembayaran' => 'nullable|in:TUNAI,TRANSFER,QRIS',
        ]);

        $statusTujuan = $request->status;
        $statusSekarang = $item->status;

        // Validasi urutan alur
        $allowedNext = ItemPengantaran::allowedNextStatuses($statusSekarang);
        if (!in_array($statusTujuan, $allowedNext) && $statusSekarang !== $statusTujuan) {
            return back()->with('error', "Perubahan status dari '{$statusSekarang}' ke '{$statusTujuan}' tidak valid. Alur pengantaran: Menunggu → Diambil → Dalam Perjalanan → Diterima / Gagal.");
        }

        return DB::transaction(function () use ($item, $statusTujuan, $request) {
            $trx = $item->transaksi;

            if ($statusTujuan === 'Gagal') {
                if (empty(trim($request->alasan_gagal ?? ''))) {
                    return back()->with('error', "Alasan gagal pengantaran wajib diisi jika status pengantaran Gagal.");
                }

                $item->status = 'Gagal';
                $item->alasan_gagal = $request->alasan_gagal;
                $item->jumlah_gagal += 1;
                $item->save();

                $msg = "Pengantaran untuk nota #{$trx->no_nota} ditandai Gagal (Percobaan ke-{$item->jumlah_gagal}).";
                if ($item->isMaxFailed()) {
                    $msg .= " PERHATIAN: Pengantaran telah gagal {$item->jumlah_gagal} kali. Disarankan pelanggan mengambil sendiri pakaian di outlet CleanWash.";
                }

                return back()->with('error', $msg);
            }

            if ($statusTujuan === 'Diterima') {
                // Sisa tagihan
                $sisa = $trx->hitungSisaTagihan();

                // Pembayaran di tempat saat serah terima
                if ($request->filled('bayar_di_tempat') && $request->bayar_di_tempat > 0) {
                    Pembayaran::create([
                        'transaksi_id' => $trx->id,
                        'jumlah' => (int) $request->bayar_di_tempat,
                        'tanggal_bayar' => now(),
                        'jenis' => $trx->totalDibayar() > 0 ? 'PELUNASAN' : 'DP',
                        'metode_pembayaran' => $request->metode_pembayaran ?? 'TUNAI',
                        'catatan' => 'Pembayaran saat pengantaran diterima pelanggan',
                        'petugas_id' => Auth::id(),
                    ]);
                    $trx->refresh();
                }

                // Cek pelunasan atau hak bayar setelah ambil (Rule 9)
                if ($trx->hitungSisaTagihan() > 0) {
                    if ($trx->pelanggan->berhak_bayar_setelah_ambil) {
                        $trx->status_pembayaran = 'Tertunda';
                    } else {
                        return back()->with('error', "Pelanggan belum melunasi tagihan (Sisa: Rp " . number_format($trx->hitungSisaTagihan(), 0, ',', '.') . ") dan tidak memiliki hak bayar setelah ambil. Harap catat pembayaran terlebih dahulu.");
                    }
                } else {
                    $trx->status_pembayaran = 'Lunas';
                }

                // Tandai pakaian sudah diterima pelanggan
                $trx->status_transaksi = 'Sudah Diambil';
                $trx->tanggal_serah = now();
                $trx->save();

                $item->status = 'Diterima';
                $item->waktu_diterima = now();
                $item->save();

                return back()->with('success', "Pesanan #{$trx->no_nota} telah berhasil diserahkan dan diterima oleh pelanggan!");
            }

            // Status transisi normal: Diambil / Dalam Perjalanan
            $item->status = $statusTujuan;
            $item->save();

            return back()->with('success', "Status pengantaran nota #{$trx->no_nota} diperbarui menjadi '{$statusTujuan}'.");
        });
    }

    /**
     * Jadwalkan ulang item pengantaran yang gagal (Rule 10).
     */
    public function jadwalkanUlang(Request $request, ItemPengantaran $item)
    {
        $request->validate([
            'jadwal_ulang' => 'required|date',
            'catatan' => 'nullable|string|max:500',
        ]);

        $item->jadwal_ulang = now()->parse($request->jadwal_ulang);
        $item->status = 'Menunggu';
        $item->save();

        $msg = "Jadwal ulang pengantaran untuk nota #{$item->transaksi->no_nota} berhasil diset pada {$item->jadwal_ulang->format('d/m/Y H:i')}.";
        if ($item->isMaxFailed()) {
            $msg .= " (Peringatan: Riwayat gagal {$item->jumlah_gagal} kali. Pertimbangkan pelanggan mengambil di outlet jika gagal kembali).";
        }

        return back()->with('success', $msg);
    }
}
