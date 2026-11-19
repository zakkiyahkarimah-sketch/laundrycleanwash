<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function store(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1000'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'jumlah.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah.min' => 'Nominal pembayaran minimal Rp 1.000.',
        ]);

        if ($transaksi->status_transaksi === 'Dibatalkan') {
            return back()->with('error', 'Tidak dapat menerima pembayaran untuk transaksi yang sudah dibatalkan.');
        }

        $sisaSebelum = $transaksi->hitungSisaTagihan();
        $nominalBayar = (int) $validated['jumlah'];
        $kembalian = max(0, $nominalBayar - $sisaSebelum);

        DB::transaction(function () use ($transaksi, $validated, $nominalBayar) {
            Pembayaran::create([
                'transaksi_id' => $transaksi->id,
                'jumlah' => $nominalBayar,
                'tanggal_bayar' => now(),
                'jenis' => 'PELUNASAN',
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'catatan' => $validated['catatan'] ?? 'Pelunasan di kasir',
                'petugas_id' => Auth::id() ?? 1,
            ]);

            // Cek pelunasan
            if ($transaksi->totalDibayar() + $transaksi->totalKompensasi() >= $transaksi->total_biaya) {
                $transaksi->update(['status_pembayaran' => 'Lunas']);
            }
        });

        $msg = 'Pembayaran sebesar Rp ' . number_format($nominalBayar, 0, ',', '.') . ' berhasil dicatat.';
        if ($kembalian > 0) {
            $msg .= ' Kembalian untuk pelanggan: Rp ' . number_format($kembalian, 0, ',', '.');
        }

        return redirect()->route('kasir.transaksi.show', $transaksi)->with('success', $msg);
    }
}
