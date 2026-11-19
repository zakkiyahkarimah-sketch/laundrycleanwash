@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan')
@section('page_title', 'Selamat Datang, ' . (Auth::user()->nama ?? 'Pelanggan'))

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-purple-700 to-indigo-700 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
        <div class="relative z-10">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-purple-100 backdrop-blur-sm mb-3">
                Member CleanWash Laundry
            </span>
            <h2 class="text-xl sm:text-2xl font-black">Halo, {{ $pelanggan->nama ?? Auth::user()->nama }}!</h2>
            <p class="text-sm text-purple-100 mt-1 max-w-xl">
                Pantau proses pencucian pakaian, riwayat tagihan, dan voucher potongan harga langsung secara real-time.
            </p>
            @if($pelanggan && $pelanggan->berhak_bayar_setelah_ambil)
                <div class="mt-3 inline-flex items-center px-3 py-1 bg-amber-400 text-amber-950 font-bold text-xs rounded-lg shadow-sm">
                    ★ Status Istimewa: Anda berhak membayar laundry setelah pakaian diambil/diantar
                </div>
            @endif
        </div>
        <div class="absolute right-0 bottom-0 opacity-10 transform translate-x-6 translate-y-6">
            <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-purple-600 uppercase tracking-wider">Cucian Aktif Diproses</p>
            <p class="text-3xl font-black text-slate-800 mt-2">{{ $counts['aktif'] }}</p>
            <span class="text-xs text-slate-400 mt-1 block">Sedang dalam antrean / tahapan cuci</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Riwayat Cucian Selesai</p>
            <p class="text-3xl font-black text-slate-800 mt-2">{{ $counts['selesai'] }}</p>
            <span class="text-xs text-slate-400 mt-1 block">Pesanan yang sudah diambil / diterima</span>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sisa Tagihan Berjalan</p>
            <p class="text-3xl font-black {{ $counts['tagihan'] > 0 ? 'text-rose-600' : 'text-emerald-600' }} mt-2">
                Rp {{ number_format($counts['tagihan'], 0, ',', '.') }}
            </p>
            <span class="text-xs text-slate-400 mt-1 block">
                {{ $counts['tagihan'] > 0 ? 'Belum dilunasi' : 'Semua tagihan lunas' }}
            </span>
        </div>
    </div>

    <!-- Cucian Aktif Sedang Diproses -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 bg-purple-50/60 border-b border-purple-100 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="w-3 h-3 rounded-full bg-purple-600 animate-pulse"></span>
                <h4 class="text-xs font-bold uppercase tracking-wider text-purple-900">Cucian Anda yang Sedang Berjalan</h4>
            </div>
            <a href="{{ route('pelanggan.pesanan') }}" class="text-xs font-bold text-purple-700 hover:text-purple-900">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($activePesanan->isEmpty())
            <div class="p-8 text-center text-slate-400">
                <p class="text-sm font-medium text-slate-600">Saat ini tidak ada cucian yang sedang diproses.</p>
                <p class="text-xs text-slate-400 mt-1">Bawa cucian kotor Anda ke outlet CleanWash untuk diproses dengan bersih dan wangi!</p>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($activePesanan as $t)
                    <div class="p-4 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-mono font-bold text-slate-900 text-sm">{{ $t->no_nota }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold
                                    @if($t->status_transaksi === 'Diterima') bg-blue-100 text-blue-800
                                    @elseif($t->status_transaksi === 'Dicuci') bg-cyan-100 text-cyan-800
                                    @elseif($t->status_transaksi === 'Dikeringkan') bg-amber-100 text-amber-800
                                    @elseif($t->status_transaksi === 'Disetrika') bg-purple-100 text-purple-800
                                    @elseif($t->status_transaksi === 'Selesai') bg-emerald-100 text-emerald-800
                                    @else bg-slate-100 text-slate-700
                                    @endif">
                                    {{ $t->status_transaksi }}
                                </span>
                                @if($t->tingkat_kecepatan === 'EXPRESS')
                                    <span class="text-[10px] font-bold text-amber-600">⚡ EXPRESS</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $t->jenisLayanan->nama }} • Diterima {{ $t->tanggal_terima->format('d M Y H:i') }}
                            </p>
                        </div>

                        <div class="flex items-center space-x-3">
                            <div class="text-right">
                                <p class="text-xs text-slate-400">Total Biaya</p>
                                <p class="text-sm font-bold text-slate-800">Rp {{ number_format($t->total_biaya, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('pelanggan.pesanan.show', $t) }}" class="px-3.5 py-2 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs rounded-lg shadow-sm transition">
                                Lacak Progres &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Voucher Promo Promo Banner -->
    @if($activeVouchers->isNotEmpty())
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Voucher Diskon Siap Digunakan</h4>
                <a href="{{ route('pelanggan.vouchers') }}" class="text-xs font-bold text-purple-600 hover:text-purple-800">Semua Voucher &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($activeVouchers->take(3) as $v)
                    <div class="p-3 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border border-purple-200 flex items-center justify-between">
                        <div>
                            <span class="font-mono font-black text-sm text-purple-900 tracking-wider">{{ $v->nomor_voucher }}</span>
                            <p class="text-xs text-purple-700 font-semibold mt-0.5">Potongan Rp {{ number_format($v->nilai_potongan, 0, ',', '.') }}</p>
                            <p class="text-[10px] text-slate-500">Berlaku s/d {{ $v->masa_berlaku->format('d/m/Y') }}</p>
                        </div>
                        <span class="text-xs font-bold text-purple-600 bg-purple-100 px-2 py-1 rounded">AKTIF</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
