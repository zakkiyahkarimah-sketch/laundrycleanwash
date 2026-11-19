@extends('layouts.kasir')

@section('title', 'Daftar Transaksi')
@section('page_title', 'Daftar Transaksi Laundry')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-800">Daftar Transaksi Kasir</h3>
            <p class="text-sm text-slate-500">Kelola pesanan pelanggan, pelunasan pembayaran, dan serah pakaian.</p>
        </div>
        <a href="{{ route('kasir.transaksi.create') }}" class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Transaksi Baru
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 text-center text-slate-500">
        <p>Tabel transaksi kasir siap dihubungkan pada modul transaksi.</p>
    </div>
</div>
@endsection
