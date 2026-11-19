@extends('layouts.kasir')

@section('title', 'Revisi Nota ' . $transaksi->no_nota)
@section('page_title', 'Form Revisi Berat & Layanan - ' . $transaksi->no_nota)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg">
        <h4 class="font-bold text-amber-900 text-sm">Ketentuan Revisi Transaksi</h4>
        <p class="text-xs text-amber-800 mt-1">Revisi akan menghitung ulang total biaya secara otomatis berdasarkan tarif tersimpan atau tarif layanan baru, mencatat selisih biaya ke riwayat perubahan, serta menampilkan kelebihan bayar jika total baru lebih kecil dari DP/pembayaran yang telah disetor.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="flex justify-between items-center pb-4 border-b border-slate-100 mb-6">
            <div>
                <span class="text-xs text-slate-400">Nomor Nota</span>
                <p class="text-lg font-mono font-bold text-slate-900">{{ $transaksi->no_nota }}</p>
            </div>
            <div class="text-right">
                <span class="text-xs text-slate-400">Total Biaya Saat Ini</span>
                <p class="text-lg font-bold text-slate-900">Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</p>
                <span class="text-xs text-slate-500">Sudah Dibayar: Rp {{ number_format($transaksi->totalDibayar(), 0, ',', '.') }}</span>
            </div>
        </div>

        <form action="{{ route('kasir.transaksi.revisi.simpan', $transaksi) }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-2">Pilih Jenis Perubahan</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="border border-slate-300 rounded-lg p-3 flex items-center cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="jenis_perubahan" value="BERAT" checked onchange="toggleRevisiType()" class="text-emerald-600 focus:ring-emerald-500">
                        <span class="ml-2 text-sm font-semibold text-slate-800">Revisi Berat Timbangan</span>
                    </label>
                    <label class="border border-slate-300 rounded-lg p-3 flex items-center cursor-pointer hover:bg-slate-50">
                        <input type="radio" name="jenis_perubahan" value="LAYANAN" onchange="toggleRevisiType()" class="text-emerald-600 focus:ring-emerald-500">
                        <span class="ml-2 text-sm font-semibold text-slate-800">Ganti Jenis Layanan / Kecepatan</span>
                    </label>
                </div>
            </div>

            <!-- Bagian Revisi Berat -->
            <div id="section_berat" class="space-y-4">
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-xs text-slate-600">
                    <p>Berat lama tercatat: <strong>{{ $transaksi->berat_aktual }} kg</strong></p>
                    <p>Tarif per kg tersimpan: <strong>Rp {{ number_format($transaksi->harga_satuan_tersimpan, 0, ',', '.') }}</strong></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Berat Baru Hasil Timbang Uang (Kg)</label>
                    <input type="number" step="0.1" min="0.1" name="berat_baru" value="{{ $transaksi->berat_aktual }}"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <!-- Bagian Revisi Layanan -->
            <div id="section_layanan" class="space-y-4 hidden">
                <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 text-xs text-slate-600">
                    <p>Layanan lama: <strong>{{ $transaksi->jenisLayanan->nama }} ({{ $transaksi->tingkat_kecepatan }})</strong></p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Pilih Layanan Pengganti</label>
                        <select name="jenis_layanan_id_baru" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                            @foreach($layanan as $l)
                                <option value="{{ $l->id }}" {{ $transaksi->jenis_layanan_id == $l->id ? 'selected' : '' }}>
                                    {{ $l->nama }} ({{ $l->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tingkat Kecepatan Baru</label>
                        <select name="tingkat_kecepatan_baru" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                            <option value="REGULER" {{ $transaksi->tingkat_kecepatan === 'REGULER' ? 'selected' : '' }}>REGULER</option>
                            <option value="EXPRESS" {{ $transaksi->tingkat_kecepatan === 'EXPRESS' ? 'selected' : '' }}>EXPRESS</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end space-x-3 border-t border-slate-100">
                <a href="{{ route('kasir.transaksi.show', $transaksi) }}"
                   class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</a>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-sm">
                    Simpan & Hitung Ulang Biaya
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleRevisiType() {
        const selected = document.querySelector('input[name="jenis_perubahan"]:checked').value;
        if (selected === 'BERAT') {
            document.getElementById('section_berat').classList.remove('hidden');
            document.getElementById('section_layanan').classList.add('hidden');
        } else {
            document.getElementById('section_berat').classList.add('hidden');
            document.getElementById('section_layanan').classList.remove('hidden');
        }
    }
</script>
@endsection
