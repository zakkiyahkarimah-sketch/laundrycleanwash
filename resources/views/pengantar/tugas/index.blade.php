@extends('layouts.pengantar')

@section('title', 'Tugas Pengantaran')
@section('page_title', 'Daftar Pengantaran Cucian Bersih')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-800">Jadwal & Rute Pengantaran</h3>
            <p class="text-sm text-slate-500">Kelola status pengantaran item pelanggan: Menunggu &rarr; Diambil &rarr; Dalam Perjalanan &rarr; Diterima / Gagal.</p>
        </div>
        <a href="{{ route('pengantar.tugas.create') }}" class="inline-flex items-center px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-semibold rounded-lg shadow-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Batch Antar
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 text-center text-slate-500">
        <p>Daftar tugas pengantaran siap dimuat pada modul pengantaran.</p>
    </div>
</div>
@endsection
