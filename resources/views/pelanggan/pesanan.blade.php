@extends('layouts.pelanggan')

@section('title', 'Riwayat Pesanan Saya')
@section('page_title', 'Pesanan & Status Cucian')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-slate-800">Daftar Seluruh Pesanan Laundry</h3>
            <p class="text-xs text-slate-500">Lihat histori, lacak tahapan pencucian, dan status pembayaran Anda.</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 space-y-3">
        <form action="{{ route('pelanggan.pesanan') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-1 w-full">
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor nota (misal: CW-20261119-001)..." class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
            </div>

            <div class="w-full sm:w-auto flex items-center gap-2">
                <select name="status" class="w-full sm:w-auto px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-purple-500 text-xs">
                    <option value="">-- Semua Status --</option>
                    <option value="Diterima" {{ request('status') === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="Dicuci" {{ request('status') === 'Dicuci' ? 'selected' : '' }}>Dicuci</option>
                    <option value="Dikeringkan" {{ request('status') === 'Dikeringkan' ? 'selected' : '' }}>Dikeringkan</option>
                    <option value="Disetrika" {{ request('status') === 'Disetrika' ? 'selected' : '' }}>Disetrika</option>
                    <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Sudah Diambil" {{ request('status') === 'Sudah Diambil' ? 'selected' : '' }}>Sudah Diambil</option>
                    <option value="Dibatalkan" {{ request('status') === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium text-xs rounded-lg transition shadow-sm">
                    Filter
                </button>
                @if(request('q') || request('status'))
                    <a href="{{ route('pelanggan.pesanan') }}" class="px-3 py-2 text-slate-600 hover:text-slate-800 text-xs font-medium">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        @if($pesananList->isEmpty())
            <div class="p-12 text-center text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="font-bold text-slate-700">Belum ada transaksi</p>
                <p class="text-xs text-slate-400 mt-1">Anda belum memiliki riwayat cucian pada filter ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-medium text-xs">
                        <tr>
                            <th class="py-3 px-4">Nota & Tanggal</th>
                            <th class="py-3 px-4">Layanan & Muatan</th>
                            <th class="py-3 px-4 text-center">Status Cucian</th>
                            <th class="py-3 px-4 text-center">Pembayaran</th>
                            <th class="py-3 px-4 text-right">Total Tagihan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pesananList as $t)
                            <tr class="hover:bg-purple-50/30 transition">
                                <td class="py-3.5 px-4">
                                    <div class="font-mono font-bold text-slate-900 text-xs">{{ $t->no_nota }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $t->tanggal_terima->format('d/m/Y H:i') }}</div>
                                    @if($t->tingkat_kecepatan === 'EXPRESS')
                                        <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[10px] font-bold bg-amber-100 text-amber-800">⚡ EXPRESS</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800 text-xs">{{ $t->jenisLayanan->nama }}</div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ $t->jenisLayanan->metode_hitung === 'BERAT' ? $t->berat_aktual . ' kg' : $t->jumlah_pakaian . ' pcs' }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                        @if($t->status_transaksi === 'Diterima') bg-blue-100 text-blue-800
                                        @elseif($t->status_transaksi === 'Dicuci') bg-cyan-100 text-cyan-800
                                        @elseif($t->status_transaksi === 'Dikeringkan') bg-amber-100 text-amber-800
                                        @elseif($t->status_transaksi === 'Disetrika') bg-purple-100 text-purple-800
                                        @elseif($t->status_transaksi === 'Selesai') bg-emerald-100 text-emerald-800
                                        @elseif($t->status_transaksi === 'Sudah Diambil') bg-slate-100 text-slate-800
                                        @elseif($t->status_transaksi === 'Dibatalkan') bg-rose-100 text-rose-800
                                        @endif">
                                        {{ $t->status_transaksi }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if($t->status_pembayaran === 'Lunas')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Lunas</span>
                                    @elseif($t->status_pembayaran === 'Tertunda')
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Tertunda</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">Belum Lunas</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="font-bold text-slate-900 text-xs">Rp {{ number_format($t->total_biaya, 0, ',', '.') }}</div>
                                    @if($t->hitungSisaTagihan() > 0)
                                        <div class="text-[11px] text-rose-600 font-semibold">Sisa: Rp {{ number_format($t->hitungSisaTagihan(), 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('pelanggan.pesanan.show', $t) }}" class="inline-flex items-center px-3 py-1.5 bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                        <span>Lacak & Detail</span>
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $pesananList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
