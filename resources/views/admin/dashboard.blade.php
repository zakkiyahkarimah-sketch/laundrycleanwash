@extends('layouts.admin')

@section('title', 'Ringkasan Usaha')
@section('page_title', 'Ringkasan Usaha CleanWash')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-indigo-700 to-indigo-900 rounded-2xl p-6 text-white shadow-lg">
        <h3 class="text-xl font-bold">Selamat Datang di Panel Manajemen Pemilik</h3>
        <p class="text-indigo-200 text-sm mt-1">Pantau seluruh perputaran kas, piutang pelanggan, performa layanan, dan operasional CleanWash dalam satu kendali.</p>
    </div>

    <!-- Quick Stat Cards Placeholder -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Uang Masuk</span>
            <p class="text-2xl font-bold text-slate-800 mt-2">Rp {{ number_format($totalUangMasuk ?? 0, 0, ',', '.') }}</p>
            <span class="text-xs text-emerald-600 font-medium">Uang masuk terverifikasi</span>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Piutang Usaha</span>
            <p class="text-2xl font-bold text-amber-600 mt-2">Rp {{ number_format($totalPiutang ?? 0, 0, ',', '.') }}</p>
            <span class="text-xs text-slate-500">Belum lunas & tertunda</span>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Laporan Kerusakan</span>
            <p class="text-2xl font-bold text-rose-600 mt-2">{{ $totalLaporanKerusakan ?? 0 }} Kasus</p>
            <span class="text-xs text-rose-500">Nilai kompensasi tercatat</span>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Transaksi Aktif</span>
            <p class="text-2xl font-bold text-indigo-600 mt-2">{{ $transaksiAktif ?? 0 }} Nota</p>
            <span class="text-xs text-slate-500">Sedang diproses</span>
        </div>
    </div>
</div>
@endsection
