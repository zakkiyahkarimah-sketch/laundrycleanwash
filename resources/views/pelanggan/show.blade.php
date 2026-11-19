@extends('layouts.pelanggan')

@section('title', 'Pelacakan Pesanan #' . $transaksi->no_nota)
@section('page_title', 'Status & Detail Pesanan')

@section('content')
<div class="space-y-6">
    <!-- Header Back -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('pelanggan.pesanan') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-purple-600 transition mb-1">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Pesanan
            </a>
            <div class="flex items-center space-x-2">
                <h3 class="text-lg font-bold text-slate-800">Nota: <span class="font-mono text-purple-700">{{ $transaksi->no_nota }}</span></h3>
                @if($transaksi->tingkat_kecepatan === 'EXPRESS')
                    <span class="px-2 py-0.5 rounded text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">⚡ EXPRESS</span>
                @endif
            </div>
            <p class="text-xs text-slate-400 mt-0.5">Diterima di CleanWash pada {{ $transaksi->tanggal_terima->format('d F Y - H:i') }} WIB</p>
        </div>

        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 rounded-xl text-xs font-bold
                @if($transaksi->status_transaksi === 'Selesai') bg-emerald-100 text-emerald-800 border border-emerald-200
                @elseif($transaksi->status_transaksi === 'Sudah Diambil') bg-slate-100 text-slate-800 border border-slate-200
                @elseif($transaksi->status_transaksi === 'Dibatalkan') bg-rose-100 text-rose-800 border border-rose-200
                @else bg-purple-100 text-purple-800 border border-purple-200 animate-pulse
                @endif">
                Status: {{ $transaksi->status_transaksi }}
            </span>
        </div>
    </div>

    <!-- Visual Production Stepper -->
    @php
        $allTahap = $transaksi->jenisLayanan->tahapLayanan()->orderBy('urutan')->get();
        $currentTahap = $transaksi->currentTahap();
    @endphp
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-6">Alur Proses Pencucian</h4>
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 relative">
            <!-- Step: Diterima -->
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs {{ $transaksi->status_transaksi !== 'Diterima' ? 'bg-emerald-600 text-white' : 'bg-purple-600 text-white ring-4 ring-purple-100' }}">
                    ✓
                </div>
                <span class="text-xs font-bold text-slate-800 mt-2">Diterima</span>
                <span class="text-[10px] text-slate-400">Kasir Outlet</span>
            </div>

            <!-- Steps from Layanan Tahap -->
            @foreach($allTahap as $st)
                @php
                    $isPassed = false;
                    $isCurrent = false;
                    if ($transaksi->status_transaksi === 'Selesai' || $transaksi->status_transaksi === 'Sudah Diambil') {
                        $isPassed = true;
                    } elseif ($currentTahap && $currentTahap->id === $st->id) {
                        $isCurrent = true;
                    } elseif ($currentTahap && $currentTahap->urutan > $st->urutan) {
                        $isPassed = true;
                    }
                @endphp
                <div class="hidden md:block flex-1 h-0.5 {{ $isPassed ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                <div class="flex flex-col items-center text-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs
                        {{ $isPassed ? 'bg-emerald-600 text-white' : ($isCurrent ? 'bg-purple-600 text-white ring-4 ring-purple-100 animate-pulse' : 'bg-slate-100 text-slate-400') }}">
                        {{ $loop->iteration + 1 }}
                    </div>
                    <span class="text-xs font-bold {{ $isCurrent ? 'text-purple-700' : ($isPassed ? 'text-slate-800' : 'text-slate-400') }} mt-2">
                        {{ $st->nama_tahap }}
                    </span>
                    <span class="text-[10px] text-slate-400">Produksi</span>
                </div>
            @endforeach

            <!-- Step: Selesai -->
            <div class="hidden md:block flex-1 h-0.5 {{ in_array($transaksi->status_transaksi, ['Selesai', 'Sudah Diambil']) ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
            <div class="flex flex-col items-center text-center">
                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-xs {{ in_array($transaksi->status_transaksi, ['Selesai', 'Sudah Diambil']) ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-400' }}">
                    ★
                </div>
                <span class="text-xs font-bold {{ in_array($transaksi->status_transaksi, ['Selesai', 'Sudah Diambil']) ? 'text-emerald-700' : 'text-slate-400' }} mt-2">Selesai</span>
                <span class="text-[10px] text-slate-400">Siap Diambil/Kirim</span>
            </div>
        </div>
    </div>

    <!-- Status Pengantaran Kurir (Jika ada) -->
    @if($transaksi->itemPengantaran)
        @php
            $itemAntar = $transaksi->itemPengantaran;
            $antar = $itemAntar->pengantaran;
        @endphp
        <div class="bg-gradient-to-r from-sky-50 to-blue-50 border border-sky-200 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3 border-b border-sky-100 pb-2">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                    <h4 class="font-bold text-sky-950 text-sm">Status Pengantaran ke Alamat Anda</h4>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                    @if($itemAntar->status === 'Diterima') bg-emerald-100 text-emerald-800
                    @elseif($itemAntar->status === 'Gagal') bg-red-100 text-red-800
                    @elseif($itemAntar->status === 'Dalam Perjalanan') bg-sky-200 text-sky-900 animate-pulse
                    @else bg-amber-100 text-amber-800
                    @endif">
                    {{ $itemAntar->status }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div>
                    <span class="text-slate-400">Petugas Kurir:</span>
                    <p class="font-bold text-slate-800 mt-0.5">{{ $antar->petugas->nama }}</p>
                </div>
                <div>
                    <span class="text-slate-400">Alamat Tujuan:</span>
                    <p class="font-medium text-slate-800 mt-0.5">{{ $transaksi->pelanggan->alamat }}</p>
                </div>
                <div>
                    <span class="text-slate-400">Update Pengantaran:</span>
                    @if($itemAntar->status === 'Gagal')
                        <p class="font-bold text-red-600 mt-0.5">Alasan: {{ $itemAntar->alasan_gagal }}</p>
                        @if($itemAntar->isMaxFailed())
                            <p class="text-[11px] font-semibold text-red-700 mt-1">Disarankan mengambil langsung di outlet CleanWash.</p>
                        @endif
                    @elseif($itemAntar->status === 'Diterima')
                        <p class="font-bold text-emerald-700 mt-0.5">Diterima pada {{ $itemAntar->waktu_diterima?->format('d/m/Y H:i') }}</p>
                    @else
                        <p class="font-semibold text-sky-800 mt-0.5">Kurir sedang membawa paket cucian Anda</p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Detail Pakaian & Riwayat Timeline -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Rincian Pakaian -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 border-b border-slate-100 pb-2">Rincian Pakaian yang Dicuci</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-100">
                            <tr>
                                <th class="py-2.5 px-3">No</th>
                                <th class="py-2.5 px-3">Nama Pakaian</th>
                                <th class="py-2.5 px-3 text-center">Jumlah</th>
                                <th class="py-2.5 px-3">Kondisi Awal Saat Masuk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($transaksi->detailPakaian as $dp)
                                <tr>
                                    <td class="py-2.5 px-3 text-slate-400">{{ $loop->iteration }}</td>
                                    <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $dp->nama_pakaian }}</td>
                                    <td class="py-2.5 px-3 text-center font-bold text-slate-700">{{ $dp->jumlah }} pcs</td>
                                    <td class="py-2.5 px-3 text-slate-600">{{ $dp->kondisi_awal ?: 'Baik / Normal' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Timeline Status Produksi -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 border-b border-slate-100 pb-2">Catatan Riwayat Pengerjaan</h4>
                <div class="space-y-4">
                    @forelse($transaksi->riwayatStatusProduksi as $rw)
                        <div class="flex items-start space-x-3 text-xs">
                            <div class="w-2.5 h-2.5 rounded-full bg-purple-600 mt-1 flex-shrink-0"></div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="font-bold text-slate-900">{{ $rw->nama_tahap }}</p>
                                    <span class="text-slate-400 text-[10px]">{{ $rw->waktu_ubah->format('d/m/Y H:i') }} WIB</span>
                                </div>
                                <p class="text-slate-500 text-[11px] mt-0.5">Petugas: {{ $rw->petugas->nama }}</p>
                                @if($rw->catatan)
                                    <p class="text-slate-700 mt-1 p-2 bg-slate-50 rounded-lg border border-slate-100">{{ $rw->catatan }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada riwayat pengerjaan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Billing Breakdown & Voucher -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100 pb-2">Rincian Pembayaran & Biaya</h4>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Layanan:</span>
                        <span class="font-semibold text-slate-800">{{ $transaksi->jenisLayanan->nama }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Tarif Satuan (Tersimpan):</span>
                        <span class="font-semibold text-slate-800">Rp {{ number_format($transaksi->harga_satuan_tersimpan, 0, ',', '.') }}/{{ $transaksi->jenisLayanan->satuan }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Bobot / Jumlah:</span>
                        <span class="font-semibold text-slate-800">
                            {{ $transaksi->jenisLayanan->metode_hitung === 'BERAT' ? $transaksi->berat_aktual . ' kg' : $transaksi->jumlah_pakaian . ' pcs' }}
                        </span>
                    </div>

                    @if($transaksi->voucher)
                        <div class="flex justify-between text-purple-700 pt-1 border-t border-slate-100">
                            <span>Voucher ({{ $transaksi->voucher->nomor_voucher }}):</span>
                            <span class="font-bold">- Rp {{ number_format($transaksi->voucher->nilai_potongan, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    @if($transaksi->totalKompensasi() > 0)
                        <div class="flex justify-between text-red-600 pt-1 border-t border-slate-100">
                            <span>Kompensasi Kerusakan/Kehilangan:</span>
                            <span class="font-bold">- Rp {{ number_format($transaksi->totalKompensasi(), 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-slate-900 font-extrabold text-sm pt-2 border-t border-slate-200">
                        <span>Total Biaya Akhir:</span>
                        <span>Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between text-emerald-700 pt-1">
                        <span>Sudah Dibayar:</span>
                        <span class="font-bold">Rp {{ number_format($transaksi->totalDibayar(), 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-black {{ $transaksi->hitungSisaTagihan() > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        <span>Sisa Tagihan:</span>
                        <span>Rp {{ number_format($transaksi->hitungSisaTagihan(), 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <span class="text-xs text-slate-400 block mb-1 font-semibold uppercase">Status Pembayaran:</span>
                    @if($transaksi->status_pembayaran === 'Lunas')
                        <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 text-center">
                            Lunas ✓ Terima kasih telah mencuci di CleanWash!
                        </div>
                    @elseif($transaksi->status_pembayaran === 'Tertunda')
                        <div class="p-2.5 rounded-lg bg-amber-50 text-amber-800 text-xs font-semibold border border-amber-200 text-center">
                            Pembayaran Tertunda (Bisa dilunasi setelah ambil)
                        </div>
                    @else
                        <div class="p-2.5 rounded-lg bg-rose-50 text-rose-800 text-xs font-semibold border border-rose-200 text-center">
                            Belum Lunas (Harap bayar saat pakaian diserahkan/diantar)
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
