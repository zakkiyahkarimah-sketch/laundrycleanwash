@extends('layouts.pelanggan')

@section('title', 'Dashboard Saya')
@section('page_title', 'Portal Layanan Pelanggan CleanWash')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-purple-700 to-purple-900 rounded-2xl p-6 text-white shadow-lg">
        <h3 class="text-xl font-bold">Halo, {{ Auth::user()->nama }}!</h3>
        <p class="text-purple-200 text-sm mt-1">Pantau status proses laundry Anda secara langsung dari penerimaan hingga siap diambil atau diantar.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 text-center text-slate-500">
        <p>Pesanan dan histori transaksi Anda siap ditampilkan pada portal pelanggan.</p>
    </div>
</div>
@endsection
