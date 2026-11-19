@extends('layouts.kasir')

@section('title', 'Daftar Transaksi')
@section('page_title', 'Daftar Transaksi Laundry')

@section('content')
<div class="space-y-6">

    <!-- 3 Quick Bento Stats for Kasir -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-card-cozy p-4 rounded-3xl border border-cozy shadow-cozy flex items-center justify-between">
            <div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">Total Nota Terdaftar</p>
                <p class="text-2xl font-black text-slate-800 font-serif-title mt-1">{{ $transaksi->total() }} Nota</p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200/50 text-emerald-600 flex items-center justify-center text-xl shadow-sm">
                🧾
            </div>
        </div>

        <div class="bg-card-cozy p-4 rounded-3xl border border-cozy shadow-cozy flex items-center justify-between">
            <div>
                <p class="text-[10px] font-extrabold text-emerald-600 uppercase tracking-wider">Transaksi Baru</p>
                <p class="text-xs font-semibold text-slate-600 mt-1">Input item pakaian dinamis & tarif</p>
            </div>
            <a href="{{ route('kasir.transaksi.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-full shadow-sm transition">
                + Buat Nota 🍃
            </a>
        </div>

        <div class="bg-card-cozy p-4 rounded-3xl border border-cozy shadow-cozy flex items-center justify-between">
            <div>
                <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">SOP Penyerahan</p>
                <p class="text-xs text-slate-600 mt-1">Cucian <strong class="text-emerald-700">Selesai</strong> & <strong class="text-emerald-700">Lunas</strong></p>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-200/50 text-emerald-600 flex items-center justify-center text-xl shadow-sm">
                🧺
            </div>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-card-cozy p-4 rounded-3xl border border-cozy shadow-cozy flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form method="GET" action="{{ route('kasir.transaksi.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Nota, Pelanggan..."
                   class="px-4 py-2 border border-cozy rounded-full text-xs focus:ring-2 focus:ring-emerald-500 w-56 bg-[#F8F5EE]">

            <select name="status_transaksi" onchange="this.form.submit()" class="px-3 py-2 border border-cozy rounded-full text-xs focus:ring-2 focus:ring-emerald-500 bg-[#F8F5EE]">
                <option value="">Semua Tahap</option>
                @foreach(['Diterima', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Selesai', 'Sudah Diambil', 'Dibatalkan'] as $st)
                    <option value="{{ $st }}" {{ request('status_transaksi') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            <select name="status_pembayaran" onchange="this.form.submit()" class="px-3 py-2 border border-cozy rounded-full text-xs focus:ring-2 focus:ring-emerald-500 bg-[#F8F5EE]">
                <option value="">Semua Pembayaran</option>
                <option value="Belum Lunas" {{ request('status_pembayaran') === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="Lunas" {{ request('status_pembayaran') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="Tertunda" {{ request('status_pembayaran') === 'Tertunda' ? 'selected' : '' }}>Tertunda</option>
            </select>

            <button type="submit" class="px-5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-full transition shadow-sm">Filter</button>
            @if(request()->hasAny(['search', 'status_transaksi', 'status_pembayaran']))
                <a href="{{ route('kasir.transaksi.index') }}" class="px-3 py-2 text-slate-500 hover:text-slate-700 text-xs font-semibold">Reset</a>
            @endif
        </form>

        <a href="{{ route('kasir.transaksi.create') }}" class="inline-flex items-center px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-full shadow-sm transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Transaksi Baru
        </a>
    </div>

    <!-- Table -->
    <div class="bg-card-cozy rounded-3xl border border-cozy shadow-cozy overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3 text-left">No. Nota</th>
                    <th class="px-6 py-3 text-left">Tanggal</th>
                    <th class="px-6 py-3 text-left">Pelanggan</th>
                    <th class="px-6 py-3 text-left">Layanan & Kecepatan</th>
                    <th class="px-6 py-3 text-right">Kuantitas</th>
                    <th class="px-6 py-3 text-right">Total Biaya</th>
                    <th class="px-6 py-3 text-center">Pembayaran</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
                @forelse($transaksi as $t)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-bold text-slate-900">
                            <a href="{{ route('kasir.transaksi.show', $t) }}" class="text-emerald-700 hover:underline">
                                {{ $t->no_nota }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                            {{ $t->tanggal_terima->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-slate-900 block">{{ $t->pelanggan->nama }}</span>
                            <span class="text-xs text-slate-500">{{ $t->pelanggan->no_telepon }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-medium text-slate-800">{{ $t->jenisLayanan->nama }}</span>
                            <span class="ml-1 text-[10px] font-bold px-1.5 py-0.5 rounded {{ $t->tingkat_kecepatan === 'EXPRESS' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $t->tingkat_kecepatan }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right font-medium">
                            @if($t->jenisLayanan->metode_hitung === 'BERAT')
                                {{ $t->berat_aktual }} kg
                            @else
                                {{ $t->jumlah_pakaian }} pcs
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-slate-900 whitespace-nowrap">
                            Rp {{ number_format($t->total_biaya, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @if($t->status_pembayaran === 'Lunas')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Lunas
                                </span>
                            @elseif($t->status_pembayaran === 'Tertunda')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                    Tertunda
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                    Belum Lunas
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            @php
                                $badgeColor = match($t->status_transaksi) {
                                    'Diterima' => 'bg-slate-100 text-slate-700',
                                    'Dicuci' => 'bg-blue-100 text-blue-800',
                                    'Dikeringkan' => 'bg-indigo-100 text-indigo-800',
                                    'Disetrika' => 'bg-amber-100 text-amber-800',
                                    'Selesai' => 'bg-emerald-100 text-emerald-800 font-bold',
                                    'Sudah Diambil' => 'bg-purple-100 text-purple-800',
                                    'Dibatalkan' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeColor }}">
                                {{ $t->status_transaksi }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('kasir.transaksi.show', $t) }}" class="text-emerald-700 hover:text-emerald-900 font-semibold text-xs">Detail</a>
                            <a href="{{ route('kasir.transaksi.nota', $t) }}" target="_blank" class="text-slate-600 hover:text-slate-900 font-medium text-xs">Nota</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-slate-400">
                            Tidak ada transaksi yang cocok dengan kriteria pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($transaksi->hasPages())
            <div class="px-6 py-3 border-t border-slate-200 bg-slate-50">
                {{ $transaksi->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
