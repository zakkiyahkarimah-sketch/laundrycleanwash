@extends('layouts.admin')

@section('title', 'Ringkasan Usaha')
@section('page_title', 'Ringkasan Usaha CleanWash')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-indigo-800 to-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/30 text-indigo-200 border border-indigo-400/30 mb-2">
                Executive Owner Dashboard
            </span>
            <h3 class="text-xl sm:text-2xl font-black">Ringkasan Finansial dan Operasional Usaha</h3>
            <p class="text-indigo-200 text-xs sm:text-sm mt-1 max-w-xl">
                Laporan uang masuk riil, piutang pelanggan, klaim kompensasi kerusakan, dan kontribusi omset per layanan laundry.
            </p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3.5 py-2 rounded-xl bg-white/10 backdrop-blur-md text-white text-xs font-bold border border-white/10">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </div>

    <!-- 4 Key Financial Metrics (Prompt: Uang Masuk, Piutang, Laporan Kerusakan, Nilai per Layanan) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Uang Masuk -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Uang Masuk (Kas Riil)</span>
                    <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs">Rp</span>
                </div>
                <p class="text-2xl font-black text-emerald-700 mt-2">Rp {{ number_format($totalUangMasuk, 0, ',', '.') }}</p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex justify-between items-center">
                <span>Bulan ini:</span>
                <strong class="text-emerald-800 font-bold">Rp {{ number_format($uangMasukBulanIni, 0, ',', '.') }}</strong>
            </div>
        </div>

        <!-- Piutang Usaha -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Piutang Usaha</span>
                    <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center font-bold text-xs">!</span>
                </div>
                <p class="text-2xl font-black {{ $totalPiutang > 0 ? 'text-amber-600' : 'text-slate-800' }} mt-2">
                    Rp {{ number_format($totalPiutang, 0, ',', '.') }}
                </p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500">
                <span>Tagihan belum lunas / tertunda pasca-ambil</span>
            </div>
        </div>

        <!-- Laporan Kerusakan / Kehilangan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Klaim Kerusakan / Hilang</span>
                    <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-xs">⚠️</span>
                </div>
                <p class="text-2xl font-black text-rose-700 mt-2">{{ $totalInsiden }} Kasus</p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex justify-between items-center">
                <span>Total Kompensasi:</span>
                <strong class="text-rose-700 font-bold">Rp {{ number_format($totalKompensasi, 0, ',', '.') }}</strong>
            </div>
        </div>

        <!-- Status Produksi Berjalan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Cucian Dalam Proses</span>
                    <span class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">CW</span>
                </div>
                <p class="text-2xl font-black text-indigo-700 mt-2">
                    {{ $statusCounts['Diterima'] + $statusCounts['Dicuci'] + $statusCounts['Dikeringkan'] + $statusCounts['Disetrika'] }} Nota
                </p>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-100 text-[11px] text-slate-500 flex justify-between items-center">
                <span>Siap Diambil/Antar:</span>
                <strong class="text-emerald-700 font-bold">{{ $statusCounts['Selesai'] }} Nota</strong>
            </div>
        </div>
    </div>

    <!-- Status Antrean Cucian (Pipa Operasional) -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Pipa Alur Operasional Cucian</h4>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2">
            <div class="p-3 bg-blue-50/70 border border-blue-200 rounded-xl text-center">
                <span class="text-[10px] text-blue-700 font-semibold uppercase">1. Diterima</span>
                <p class="text-xl font-black text-blue-900 mt-1">{{ $statusCounts['Diterima'] }}</p>
            </div>
            <div class="p-3 bg-cyan-50/70 border border-cyan-200 rounded-xl text-center">
                <span class="text-[10px] text-cyan-700 font-semibold uppercase">2. Dicuci</span>
                <p class="text-xl font-black text-cyan-900 mt-1">{{ $statusCounts['Dicuci'] }}</p>
            </div>
            <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-xl text-center">
                <span class="text-[10px] text-amber-700 font-semibold uppercase">3. Dikeringkan</span>
                <p class="text-xl font-black text-amber-900 mt-1">{{ $statusCounts['Dikeringkan'] }}</p>
            </div>
            <div class="p-3 bg-purple-50/70 border border-purple-200 rounded-xl text-center">
                <span class="text-[10px] text-purple-700 font-semibold uppercase">4. Disetrika</span>
                <p class="text-xl font-black text-purple-900 mt-1">{{ $statusCounts['Disetrika'] }}</p>
            </div>
            <div class="p-3 bg-emerald-50/70 border border-emerald-200 rounded-xl text-center">
                <span class="text-[10px] text-emerald-700 font-semibold uppercase">5. Selesai</span>
                <p class="text-xl font-black text-emerald-900 mt-1">{{ $statusCounts['Selesai'] }}</p>
            </div>
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center">
                <span class="text-[10px] text-slate-600 font-semibold uppercase">6. Sudah Diambil</span>
                <p class="text-xl font-black text-slate-800 mt-1">{{ $statusCounts['Sudah Diambil'] }}</p>
            </div>
            <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-center">
                <span class="text-[10px] text-rose-700 font-semibold uppercase">Dibatalkan</span>
                <p class="text-xl font-black text-rose-800 mt-1">{{ $statusCounts['Dibatalkan'] }}</p>
            </div>
        </div>
    </div>

    <!-- Nilai per Layanan & Laporan Kerusakan Terkini -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Nilai Transaksi per Jenis Layanan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Nilai Omset per Jenis Layanan</h4>
                <a href="{{ route('admin.layanan.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Kelola Layanan &rarr;</a>
            </div>

            <div class="space-y-3">
                @foreach($layananStats as $ls)
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-slate-800 text-xs">{{ $ls['nama'] }}</p>
                            <span class="text-[11px] text-slate-500">{{ $ls['total_transaksi'] }} pesanan selesai/berjalan</span>
                        </div>
                        <div class="text-right">
                            <p class="font-black text-slate-900 text-sm">Rp {{ number_format($ls['total_nilai'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Laporan Kerusakan atau Kehilangan Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500">Laporan Kerusakan & Kehilangan</h4>
                <span class="text-xs text-rose-600 font-bold">Kompensasi Mengurangi Piutang</span>
            </div>

            @if($laporanKerusakanList->isEmpty())
                <div class="p-8 text-center text-slate-400">
                    <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs font-semibold text-slate-600">Tidak ada insiden kerusakan/kehilangan pakaian</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Operasional berjalan aman tanpa klaim kompensasi.</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($laporanKerusakanList as $lk)
                        <div class="p-3 bg-rose-50/60 rounded-xl border border-rose-200 text-xs">
                            <div class="flex justify-between font-bold text-rose-900">
                                <span>{{ $lk->jenis_kejadian === 'RUSAK' ? '⚠️ Pakaian Rusak' : '❌ Pakaian Hilang' }} (Nota #{{ $lk->transaksi->no_nota }})</span>
                                <span>{{ $lk->tanggal->format('d/m/Y') }}</span>
                            </div>
                            <p class="text-rose-800 mt-1 font-medium">{{ $lk->deskripsi }}</p>
                            <div class="flex justify-between text-rose-900 mt-1 pt-1 border-t border-rose-200/60 font-semibold">
                                <span>Pelanggan: {{ $lk->transaksi->pelanggan->nama }}</span>
                                <span class="font-bold text-rose-700">Kompensasi: Rp {{ number_format($lk->nilai_kompensasi, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600">Aktivitas Transaksi Terbaru</h4>
            <a href="{{ route('kasir.transaksi.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">Buka Semua Transaksi &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/50 text-slate-500 font-semibold border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Nota</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Bayar</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recentTransaksi as $rt)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3 px-4 font-mono font-bold text-slate-900">{{ $rt->no_nota }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800">{{ $rt->pelanggan->nama }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $rt->jenisLayanan->nama }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full font-bold text-[10px]
                                    @if($rt->status_transaksi === 'Selesai') bg-emerald-100 text-emerald-800
                                    @elseif($rt->status_transaksi === 'Sudah Diambil') bg-slate-100 text-slate-800
                                    @elseif($rt->status_transaksi === 'Dibatalkan') bg-rose-100 text-rose-800
                                    @else bg-blue-100 text-blue-800
                                    @endif">
                                    {{ $rt->status_transaksi }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $rt->status_pembayaran === 'Lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $rt->status_pembayaran }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold text-slate-900">Rp {{ number_format($rt->total_biaya, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('kasir.transaksi.show', $rt) }}" class="text-indigo-600 hover:text-indigo-800 font-bold">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
