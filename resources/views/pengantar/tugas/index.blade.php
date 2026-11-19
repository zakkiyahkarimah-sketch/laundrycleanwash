@extends('layouts.pengantar')

@section('title', 'Daftar Pengantaran Cucian')
@section('page_title', 'Tugas & Jadwal Pengantaran')

@section('content')
<div class="space-y-6">
    <!-- Header Action & Overview -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-slate-800">Manajemen Pengantaran Pakaian Bersih</h3>
            <p class="text-xs text-slate-500 mt-0.5">Kelola kloter pengantaran cucian berstatus Selesai langsung ke alamat pelanggan.</p>
        </div>
        <a href="{{ route('pengantar.tugas.create') }}" class="inline-flex items-center px-4 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            + Buat Kloter Pengantaran Baru
        </a>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-500 font-medium">Total Kloter Pengantaran</p>
                <p class="text-2xl font-black text-slate-800 mt-1">{{ $pengantaranList->total() }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-amber-600 font-medium">Item Sedang Berjalan / Antrean</p>
                <p class="text-2xl font-black text-slate-800 mt-1">{{ $pendingItemsCount }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs text-emerald-600 font-medium">SOP Pengantaran</p>
                <p class="text-xs font-semibold text-slate-700 mt-1">Maks. 3x Gagal &rarr; Ambil di Outlet</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <form action="{{ route('pengantar.tugas.index') }}" method="GET" class="flex items-center gap-2">
            <div class="relative flex-1">
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari keterangan rute, nomor nota, nama, atau alamat pelanggan..." class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white font-medium text-sm rounded-lg transition shadow-sm">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('pengantar.tugas.index') }}" class="px-3 py-2 text-slate-600 hover:text-slate-800 text-sm font-medium">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Daftar Batch Pengantaran -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        @if($pengantaranList->isEmpty())
            <div class="p-12 text-center text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="font-medium text-slate-600">Belum ada tugas pengantaran</p>
                <p class="text-sm text-slate-400 mt-1">Buat kloter pengantaran baru dari cucian yang sudah berstatus Selesai.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-medium">
                        <tr>
                            <th class="py-3 px-4">Kloter & Tanggal</th>
                            <th class="py-3 px-4">Petugas Kurir</th>
                            <th class="py-3 px-4">Keterangan / Rute</th>
                            <th class="py-3 px-4 text-center">Jumlah Cucian</th>
                            <th class="py-3 px-4">Status Item</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pengantaranList as $p)
                            @php
                                $diterimaCount = $p->items->where('status', 'Diterima')->count();
                                $gagalCount = $p->items->where('status', 'Gagal')->count();
                                $totalCount = $p->items->count();
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900">Kloter #{{ $p->id }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $p->tanggal->format('d/m/Y H:i') }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $p->petugas->nama }}</div>
                                    <div class="text-xs text-slate-400">Kurir Pengantar</div>
                                </td>
                                <td class="py-3.5 px-4 max-w-xs">
                                    <p class="text-xs text-slate-700 font-medium line-clamp-2">{{ $p->keterangan ?: 'Pengantaran pakaian bersih' }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800">
                                        {{ $totalCount }} Pesanan
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-xs space-y-1">
                                        <div class="flex items-center text-slate-600">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5"></span>
                                            <span>Diterima: <strong>{{ $diterimaCount }}</strong> / {{ $totalCount }}</span>
                                        </div>
                                        @if($gagalCount > 0)
                                            <div class="flex items-center text-red-600 font-semibold">
                                                <span class="w-2 h-2 rounded-full bg-red-500 mr-1.5"></span>
                                                <span>Gagal: {{ $gagalCount }} item</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('pengantar.tugas.show', $p) }}" class="inline-flex items-center px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                        <span>Buka Rute & Proses</span>
                                        <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $pengantaranList->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
