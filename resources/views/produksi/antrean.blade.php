@extends('layouts.produksi')

@section('title', 'Antrean Produksi')
@section('page_title', 'Antrean & Tahapan Produksi Laundry')

@section('content')
<div class="space-y-6">
    <div class="bg-gradient-to-r from-amber-600 to-amber-800 rounded-2xl p-6 text-white shadow-lg">
        <h3 class="text-xl font-bold">Papan Kerja Tim Produksi</h3>
        <p class="text-amber-100 text-sm mt-1">Perbarui progres cucian berurutan: Diterima &rarr; Dicuci &rarr; Dikeringkan &rarr; Disetrika &rarr; Selesai.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 text-center text-slate-500">
        <p>Antrean cucian produksi siap dimuat pada modul produksi.</p>
    </div>
</div>
@endsection
