@extends('layouts.kasir')

@section('title', 'Detail Nota ' . $transaksi->no_nota)
@section('page_title', 'Detail Transaksi ' . $transaksi->no_nota)

@section('content')
<div class="space-y-6">
    <!-- Top Action Toolbar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <a href="{{ route('kasir.transaksi.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h3 class="text-xl font-bold text-slate-900 font-mono">{{ $transaksi->no_nota }}</h3>
                <span class="text-xs text-slate-500">Dibuat pada {{ $transaksi->tanggal_terima->format('d F Y, H:i') }} oleh {{ $transaksi->pembuat->nama }}</span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Cetak Nota -->
            <a href="{{ route('kasir.transaksi.nota', $transaksi) }}" target="_blank"
               class="inline-flex items-center px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Nota
            </a>

            <!-- Tombol Revisi (Hanya jika belum diambil atau dibatalkan) -->
            @if(!in_array($transaksi->status_transaksi, ['Sudah Diambil', 'Dibatalkan']))
                <a href="{{ route('kasir.transaksi.revisi', $transaksi) }}"
                   class="inline-flex items-center px-3.5 py-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-lg text-xs font-semibold transition border border-indigo-200">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Revisi Berat / Layanan
                </a>
            @endif

            <!-- Tombol Batal (Hanya jika status Diterima - Aturan Bisnis 5) -->
            @if($transaksi->canCancel())
                <button type="button" onclick="document.getElementById('modalBatalTransaksi').classList.remove('hidden')"
                        class="inline-flex items-center px-3.5 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-semibold transition border border-rose-200">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Batalkan Transaksi
                </button>
            @endif
        </div>
    </div>

    <!-- Status & Alerts Banner -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Status Transaksi -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold uppercase text-slate-400 tracking-wider">Status Tahap Laundry</span>
            <div class="mt-2 flex items-center space-x-2">
                <span class="w-3 h-3 rounded-full {{ $transaksi->status_transaksi === 'Selesai' ? 'bg-emerald-500 animate-pulse' : ($transaksi->status_transaksi === 'Dibatalkan' ? 'bg-rose-500' : 'bg-blue-500') }}"></span>
                <span class="text-lg font-bold text-slate-900">{{ $transaksi->status_transaksi }}</span>
            </div>
        </div>

        <!-- Status Pembayaran -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold uppercase text-slate-400 tracking-wider">Status Pembayaran</span>
            <div class="mt-2 flex items-center space-x-2">
                @if($transaksi->status_pembayaran === 'Lunas')
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Lunas</span>
                @elseif($transaksi->status_pembayaran === 'Tertunda')
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Tertunda (Pasca-Ambil)</span>
                @else
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Belum Lunas</span>
                @endif
            </div>
        </div>

        <!-- Total Biaya & Dibayar -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold uppercase text-slate-400 tracking-wider">Total Biaya Nota</span>
            <p class="text-xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</p>
            <span class="text-xs text-slate-500">Sudah bayar: Rp {{ number_format($transaksi->totalDibayar(), 0, ',', '.') }}</span>
        </div>

        <!-- Sisa Tagihan / Kelebihan -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            @if($transaksi->kelebihanBayar() > 0)
                <span class="text-xs font-semibold uppercase text-indigo-600 tracking-wider">Kelebihan Bayar</span>
                <p class="text-xl font-extrabold text-indigo-700 mt-1">Rp {{ number_format($transaksi->kelebihanBayar(), 0, ',', '.') }}</p>
                <span class="text-xs text-indigo-500">Perlu dikembalikan ke pelanggan</span>
            @else
                <span class="text-xs font-semibold uppercase text-slate-400 tracking-wider">Sisa Tagihan</span>
                <p class="text-xl font-extrabold {{ $transaksi->hitungSisaTagihan() > 0 ? 'text-rose-600' : 'text-emerald-600' }} mt-1">
                    Rp {{ number_format($transaksi->hitungSisaTagihan(), 0, ',', '.') }}
                </p>
                <span class="text-xs text-slate-500">{{ $transaksi->hitungSisaTagihan() == 0 ? 'Tidak ada sisa tagihan' : 'Harus dilunasi' }}</span>
            @endif
        </div>
    </div>

    @if($transaksi->status_transaksi === 'Dibatalkan')
        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg">
            <h4 class="font-bold text-rose-900 text-sm">Transaksi Dibatalkan</h4>
            <p class="text-xs text-rose-800 mt-1">Alasan: {{ $transaksi->alasan_batal }}</p>
            @if($transaksi->totalDibayar() > 0)
                <p class="text-xs font-bold text-rose-900 mt-2">Perhatian: Sudah ada uang masuk sebesar Rp {{ number_format($transaksi->totalDibayar(), 0, ',', '.') }}. Lakukan proses refund ke pelanggan.</p>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Customer, Service & Clothes -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Pelanggan & Paket -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Informasi Layanan</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs text-slate-400 block">Nama Pelanggan</span>
                        <strong class="text-slate-800 font-semibold">{{ $transaksi->pelanggan->nama }}</strong>
                        <span class="text-xs text-slate-500 block">{{ $transaksi->pelanggan->no_telepon }}</span>
                        <span class="text-xs text-slate-500 block mt-1">{{ $transaksi->pelanggan->alamat }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block">Paket Cucian</span>
                        <strong class="text-slate-800 font-semibold">{{ $transaksi->jenisLayanan->nama }}</strong>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-700 inline-block mt-0.5">{{ $transaksi->tingkat_kecepatan }}</span>
                        <span class="text-xs text-slate-500 block mt-1">Tarif Tersimpan: Rp {{ number_format($transaksi->harga_satuan_tersimpan, 0, ',', '.') }}/{{ $transaksi->jenisLayanan->satuan }}</span>
                        <span class="text-xs text-slate-500 block">Kuantitas: {{ $transaksi->jenisLayanan->metode_hitung === 'BERAT' ? $transaksi->berat_aktual . ' kg' : $transaksi->jumlah_pakaian . ' pcs' }}</span>
                    </div>
                </div>

                @if($transaksi->voucher)
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs bg-emerald-50 p-2.5 rounded-lg border border-emerald-100">
                        <span class="font-bold text-emerald-800">Voucher Diterapkan: {{ $transaksi->voucher->nomor_voucher }}</span>
                        <span class="font-bold text-emerald-700">- Rp {{ number_format($transaksi->voucher->nilai_potongan, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <!-- Detail Pakaian -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Rincian Pakaian Pelanggan</h4>
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                        <tr>
                            <th class="p-2 text-left">Nama Pakaian</th>
                            <th class="p-2 text-center w-24">Jumlah</th>
                            <th class="p-2 text-left">Kondisi Awal / Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @foreach($transaksi->detailPakaian as $item)
                            <tr>
                                <td class="p-2 font-medium">{{ $item->nama_pakaian }}</td>
                                <td class="p-2 text-center">{{ $item->jumlah }}</td>
                                <td class="p-2 text-xs text-slate-500">{{ $item->kondisi_awal ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Riwayat Perubahan Transaksi -->
            @if($transaksi->perubahanTransaksi->isNotEmpty())
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                    <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Riwayat Revisi Transaksi</h4>
                    <div class="space-y-3">
                        @foreach($transaksi->perubahanTransaksi as $rev)
                            <div class="p-3 bg-amber-50 rounded-lg border border-amber-200 text-xs">
                                <div class="flex justify-between font-bold text-amber-900">
                                    <span>Revisi {{ $rev->jenis_perubahan }}: {{ $rev->nilai_lama }} &rarr; {{ $rev->nilai_baru }}</span>
                                    <span>{{ $rev->waktu->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="flex justify-between text-amber-800 mt-1">
                                    <span>Selisih Biaya: {{ $rev->selisih_biaya >= 0 ? '+ Rp ' . number_format($rev->selisih_biaya, 0, ',', '.') : '- Rp ' . number_format(abs($rev->selisih_biaya), 0, ',', '.') }}</span>
                                    <span>Petugas: {{ $rev->petugas->nama }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Laporan Kerusakan & Kompensasi (Rule 8) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-2">
                    <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider">Laporan Kerusakan & Kehilangan</h4>
                    @if($transaksi->status_transaksi !== 'Dibatalkan')
                        <button type="button" onclick="document.getElementById('modalKerusakanKasir').classList.remove('hidden')" class="px-2.5 py-1 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg border border-rose-200 transition">
                            + Lapor Insiden
                        </button>
                    @endif
                </div>

                <div class="space-y-3">
                    @forelse($transaksi->laporanKerusakan as $lk)
                        <div class="p-3 bg-rose-50 rounded-lg border border-rose-200 text-xs">
                            <div class="flex justify-between font-semibold text-rose-900">
                                <span>{{ $lk->jenis_kejadian === 'RUSAK' ? '⚠️ Pakaian Rusak' : '❌ Pakaian Hilang' }}</span>
                                <span>{{ $lk->tanggal->format('d/m/Y H:i') }}</span>
                            </div>
                            <p class="text-rose-800 mt-1 font-medium">{{ $lk->deskripsi }}</p>
                            @if($lk->detailPakaian)
                                <p class="text-rose-700 text-[11px] mt-0.5">Item: {{ $lk->detailPakaian->nama_pakaian }}</p>
                            @endif
                            <div class="flex justify-between text-rose-900 mt-1 pt-1 border-t border-rose-200 font-bold">
                                <span>Kompensasi (Memotong Tagihan):</span>
                                <span>Rp {{ number_format($lk->nilai_kompensasi, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Tidak ada laporan kerusakan atau kehilangan pakaian.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Payments & Production Timeline -->
        <div class="space-y-6">
            <!-- Pembayaran & Aksi Kasir -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider border-b border-slate-100 pb-2">Catatan Pembayaran</h4>

                <div class="space-y-2">
                    @forelse($transaksi->pembayaran as $byr)
                        <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 text-xs border border-slate-200">
                            <div>
                                <span class="font-bold text-slate-800">{{ $byr->jenis }} ({{ $byr->metode_pembayaran }})</span>
                                <span class="block text-slate-400 text-[10px]">{{ $byr->tanggal_bayar->format('d/m/Y H:i') }} oleh {{ $byr->petugas->nama }}</span>
                            </div>
                            <span class="font-bold text-emerald-700">Rp {{ number_format($byr->jumlah, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada pembayaran dicatat.</p>
                    @endforelse
                </div>

                <!-- Form Pelunasan di Modul 4 nanti atau tombol aksi cepat -->
                @if($transaksi->hitungSisaTagihan() > 0 && $transaksi->status_transaksi !== 'Dibatalkan')
                    <div class="pt-3 border-t border-slate-100">
                        <button type="button" onclick="document.getElementById('modalBayarKasir').classList.remove('hidden')"
                                class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-xs shadow-sm transition">
                            Catat Pelunasan / Pembayaran
                        </button>
                    </div>
                @endif

                <!-- Serah Pakaian -->
                @if($transaksi->canHandover())
                    <div class="pt-2 border-t border-slate-100">
                        <form action="{{ route('kasir.transaksi.serah', $transaksi) }}" method="POST" onsubmit="return confirm('Serahkan pakaian kepada pelanggan?')">
                            @csrf
                            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-xs shadow-sm transition">
                                Serahkan Pakaian Bersih
                            </button>
                        </form>
                    </div>
                @elseif($transaksi->status_transaksi === 'Sudah Diambil')
                    <div class="p-3 bg-purple-50 text-purple-900 rounded-lg text-xs font-semibold border border-purple-200">
                        Pakaian telah diserahkan pada {{ $transaksi->tanggal_serah?->format('d/m/Y H:i') ?: '-' }}
                    </div>
                @endif
            </div>

            <!-- Timeline Status Produksi -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">Timeline Produksi</h4>
                <div class="space-y-4">
                    @forelse($transaksi->riwayatStatusProduksi as $rw)
                        <div class="flex items-start space-x-3 text-xs">
                            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 mt-1 flex-shrink-0"></div>
                            <div class="flex-1">
                                <p class="font-bold text-slate-900">{{ $rw->nama_tahap }}</p>
                                <span class="text-slate-400 text-[10px]">{{ $rw->waktu_ubah->format('d/m/Y H:i') }} - Petugas: {{ $rw->petugas->nama }}</span>
                                @if($rw->catatan)
                                    <p class="text-slate-600 mt-0.5">{{ $rw->catatan }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada progres produksi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Batalkan Transaksi -->
<div id="modalBatalTransaksi" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-2">Batalkan Transaksi</h3>
        <p class="text-xs text-slate-500 mb-4">Pembatalan hanya berlaku untuk cucian yang masih berstatus <strong>Diterima</strong> dan belum masuk ke tahap produksi.</p>
        <form action="{{ route('kasir.transaksi.batal', $transaksi) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Alasan Pembatalan (Wajib)</label>
                <textarea name="alasan_batal" rows="3" required placeholder="Contoh: Pelanggan salah membawa jenis pakaian, butuh segera dipakai..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-rose-500"></textarea>
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalBatalTransaksi').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Tutup</button>
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-sm font-semibold">Konfirmasi Pembatalan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Bayar Kasir -->
<div id="modalBayarKasir" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Catat Pembayaran</h3>
        <p class="text-xs text-slate-500 mb-4">Sisa Tagihan: <strong class="text-rose-600 font-bold">Rp {{ number_format($transaksi->hitungSisaTagihan(), 0, ',', '.') }}</strong></p>
        <form action="{{ route('kasir.transaksi.bayar', $transaksi) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nominal yang Diterima (Rp)</label>
                <input type="number" name="jumlah" required min="1000" value="{{ $transaksi->hitungSisaTagihan() }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                    <option value="TUNAI">TUNAI</option>
                    <option value="TRANSFER">TRANSFER BANK</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Catatan</label>
                <input type="text" name="catatan" placeholder="Pelunasan nota..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalBayarKasir').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold">Simpan Pembayaran</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Lapor Kerusakan Kasir -->
<div id="modalKerusakanKasir" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-base font-bold text-red-700 flex items-center mb-1">
            <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Laporan Kerusakan / Kehilangan
        </h3>
        <p class="text-xs text-slate-500 mb-4">Nota: <strong class="font-mono text-slate-800">{{ $transaksi->no_nota }}</strong></p>

        <form action="{{ route('kasir.transaksi.laporan-kerusakan', $transaksi) }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Item Pakaian (Opsional)</label>
                <select name="detail_pakaian_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500">
                    <option value="">-- Seluruh / Umum --</option>
                    @foreach($transaksi->detailPakaian as $dp)
                        <option value="{{ $dp->id }}">{{ $dp->nama_pakaian }} ({{ $dp->jumlah }} pcs)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kejadian</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex items-center p-2 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 text-xs">
                        <input type="radio" name="jenis_kejadian" value="RUSAK" checked class="text-red-600 focus:ring-red-500 mr-2">
                        <span>Pakaian Rusak</span>
                    </label>
                    <label class="flex items-center p-2 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 text-xs">
                        <input type="radio" name="jenis_kejadian" value="HILANG" class="text-red-600 focus:ring-red-500 mr-2">
                        <span>Pakaian Hilang</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Kejadian</label>
                <textarea name="deskripsi" required rows="2" placeholder="Jelaskan kondisi kerusakan atau kronologi..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Kompensasi (Rp)</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-xs text-slate-400 font-bold">Rp</span>
                    <input type="number" min="0" step="1000" name="nilai_kompensasi" required placeholder="0" class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-lg text-sm font-semibold focus:ring-2 focus:ring-red-500">
                </div>
                <p class="text-[11px] text-red-600 mt-1">Nilai kompensasi akan memotong sisa tagihan pelanggan secara otomatis.</p>
            </div>
            <div class="pt-3 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalKerusakanKasir').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-xs font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold">Simpan Laporan</button>
            </div>
        </form>
    </div>
</div>
@endsection
