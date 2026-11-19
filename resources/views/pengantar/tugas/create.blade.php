@extends('layouts.pengantar')

@section('title', 'Buat Jadwal Kloter Pengantaran')
@section('page_title', 'Buat Jadwal Antar Baru')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('pengantar.tugas.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-sky-600 transition mb-1">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Tugas
            </a>
            <h3 class="text-base font-bold text-slate-800">Form Kloter Pengantaran Cucian</h3>
        </div>
    </div>

    <form action="{{ route('pengantar.tugas.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Rincian Kloter -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Informasi Rute & Waktu</h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu Keberangkatan</label>
                    <input type="datetime-local" name="tanggal" value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-sky-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Rute Pengantaran</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Rute Wilayah Timur & Sukolilo (Siang)" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-medium focus:ring-2 focus:ring-sky-500">
                </div>
            </div>
        </div>

        <!-- Pilihan Transaksi Cucian yang Siap Diantar -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600">Pilih Cucian Siap Diantar (Status: Selesai & Alamat Lengkap)</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">Satu kloter dapat memuat beberapa pesanan cucian dari pelanggan yang berbeda.</p>
                </div>
                @if($readyTransaksi->isNotEmpty())
                    <button type="button" onclick="toggleSelectAll()" class="text-xs font-semibold text-sky-600 hover:text-sky-800">
                        Pilih Semua
                    </button>
                @endif
            </div>

            @if($readyTransaksi->isEmpty())
                <div class="p-12 text-center text-slate-400">
                    <svg class="w-16 h-16 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <p class="font-bold text-slate-700">Tidak ada cucian yang siap diantar</p>
                    <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                        Syarat pengantaran: Pesanan harus berstatus <strong>Selesai</strong> dalam proses produksi, memiliki <strong>alamat pengantaran lengkap</strong>, dan belum dijadwalkan di kloter aktif lainnya.
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50/50 border-b border-slate-200 text-slate-500 text-xs font-medium">
                            <tr>
                                <th class="py-3 px-4 w-12 text-center">Pilih</th>
                                <th class="py-3 px-4">Nota & Tanggal</th>
                                <th class="py-3 px-4">Pelanggan & Kontak</th>
                                <th class="py-3 px-4">Alamat Pengantaran</th>
                                <th class="py-3 px-4">Layanan</th>
                                <th class="py-3 px-4 text-right">Status Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($readyTransaksi as $trx)
                                <tr class="hover:bg-sky-50/50 transition">
                                    <td class="py-3 px-4 text-center">
                                        <input type="checkbox" name="transaksi_ids[]" value="{{ $trx->id }}" class="item-checkbox rounded border-slate-300 text-sky-600 focus:ring-sky-500 w-4 h-4">
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-mono font-bold text-slate-900 text-xs">{{ $trx->no_nota }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $trx->tanggal_terima->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-slate-800 text-xs">{{ $trx->pelanggan->nama }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $trx->pelanggan->no_telepon }}</div>
                                    </td>
                                    <td class="py-3 px-4 max-w-xs">
                                        <p class="text-xs text-slate-700 font-medium line-clamp-2">{{ $trx->pelanggan->alamat }}</p>
                                    </td>
                                    <td class="py-3 px-4 text-xs">
                                        <span class="font-medium text-slate-800">{{ $trx->jenisLayanan->nama }}</span>
                                        @if($trx->tingkat_kecepatan === 'EXPRESS')
                                            <span class="ml-1 text-[10px] font-bold text-amber-600">⚡ EXPRESS</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        @if($trx->status_pembayaran === 'Lunas')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Lunas</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Sisa: Rp {{ number_format($trx->hitungSisaTagihan(), 0, ',', '.') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-xs text-slate-500" id="selectedCountText">0 pesanan dipilih</span>
                    <button type="submit" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                        Jadwalkan Kloter Pengantaran
                    </button>
                </div>
            @endif
        </div>
    </form>
</div>

<script>
function toggleSelectAll() {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    checkboxes.forEach(cb => cb.checked = !allChecked);
    updateSelectedCount();
}

function updateSelectedCount() {
    const count = document.querySelectorAll('.item-checkbox:checked').length;
    const txt = document.getElementById('selectedCountText');
    if (txt) {
        txt.textContent = `${count} pesanan dipilih`;
    }
}

document.querySelectorAll('.item-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});
</script>
@endsection
