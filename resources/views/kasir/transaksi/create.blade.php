@extends('layouts.kasir')

@section('title', 'Transaksi Baru')
@section('page_title', 'Form Penerimaan Laundry & Transaksi Baru')

@section('content')
<form action="{{ route('kasir.transaksi.store') }}" method="POST" id="formTransaksi" class="space-y-6">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left & Middle: Form Inputs -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 1. Data Pelanggan -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider flex items-center">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mr-2">1</span>
                        Identitas Pelanggan
                    </h4>
                    <a href="{{ route('kasir.pelanggan.index') }}" target="_blank" class="text-xs text-emerald-600 hover:underline">+ Pelanggan Baru</a>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Pilih Pelanggan</label>
                    <select name="pelanggan_id" id="pelanggan_id" required class="w-full px-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Cari / Pilih Pelanggan --</option>
                        @foreach($pelanggan as $p)
                            <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->nama }} ({{ $p->no_telepon }}) - {{ Str::limit($p->alamat, 35) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- 2. Layanan & Kuantitas -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 flex items-center">
                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mr-2">2</span>
                    Paket Layanan & Penimbangan
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Jenis Layanan</label>
                        <select name="jenis_layanan_id" id="jenis_layanan_id" required onchange="updateLayananDetails()" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                            <option value="">-- Pilih Layanan --</option>
                            @foreach($layanan as $l)
                                @php
                                    $reg = $l->getTarif('REGULER');
                                    $exp = $l->getTarif('EXPRESS');
                                @endphp
                                <option value="{{ $l->id }}"
                                        data-metode="{{ $l->metode_hitung }}"
                                        data-satuan="{{ $l->satuan }}"
                                        data-reguler="{{ $reg ? $reg->harga : 0 }}"
                                        data-express="{{ $exp ? $exp->harga : 0 }}"
                                        {{ old('jenis_layanan_id') == $l->id ? 'selected' : '' }}>
                                    {{ $l->nama }} ({{ $l->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Kecepatan Pengerjaan</label>
                        <select name="tingkat_kecepatan" id="tingkat_kecepatan" onchange="calculateTotal()" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                            <option value="REGULER" {{ old('tingkat_kecepatan') == 'REGULER' ? 'selected' : '' }}>REGULER</option>
                            <option value="EXPRESS" {{ old('tingkat_kecepatan') == 'EXPRESS' ? 'selected' : '' }}>EXPRESS</option>
                        </select>
                    </div>

                    <!-- Input Berat (Jika Metode BERAT) -->
                    <div id="container_berat" class="block">
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Berat Cucian (Kg)</label>
                        <input type="number" step="0.1" name="berat_aktual" id="berat_aktual" min="0.1" value="{{ old('berat_aktual', '1.0') }}" oninput="calculateTotal()"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                        <span class="text-[11px] text-slate-400 mt-0.5 block">Minimal 0.1 kg</span>
                    </div>

                    <!-- Input Jumlah (Jika Metode JUMLAH) -->
                    <div id="container_jumlah" class="hidden">
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Jumlah Pakaian (Pcs)</label>
                        <input type="number" name="jumlah_pakaian" id="jumlah_pakaian" min="1" value="{{ old('jumlah_pakaian', '1') }}" oninput="calculateTotal()"
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">
                        <span class="text-[11px] text-slate-400 mt-0.5 block">Minimal 1 pcs</span>
                    </div>
                </div>
            </div>

            <!-- 3. Rincian Pakaian (Detail Pakaian) -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider flex items-center">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs mr-2">3</span>
                        Rincian Detail Pakaian (Minimal 1 Item)
                    </h4>
                    <button type="button" onclick="addItemRow()" class="text-xs bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-1.5 rounded-lg font-semibold transition">
                        + Tambah Baris Pakaian
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600 text-xs uppercase font-semibold">
                            <tr>
                                <th class="p-2 text-left">Nama Pakaian / Jenis</th>
                                <th class="p-2 text-center w-24">Jumlah</th>
                                <th class="p-2 text-left">Catatan Kondisi Awal (Noda, Kancing, dll.)</th>
                                <th class="p-2 text-center w-12">Hapus</th>
                            </tr>
                        </thead>
                        <tbody id="itemsContainer" class="divide-y divide-slate-100">
                            <tr class="item-row">
                                <td class="p-2">
                                    <input type="text" name="items[0][nama_pakaian]" required placeholder="Kemeja, Celana Jeans, Sprei..."
                                           class="w-full px-3 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500">
                                </td>
                                <td class="p-2">
                                    <input type="number" name="items[0][jumlah]" required min="1" value="1"
                                           class="w-full px-2 py-1.5 border border-slate-300 rounded-lg text-xs text-center focus:ring-2 focus:ring-emerald-500">
                                </td>
                                <td class="p-2">
                                    <input type="text" name="items[0][kondisi_awal]" placeholder="Bersih / Noda saus kerah / Kancing hilang 1"
                                           class="w-full px-3 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500">
                                </td>
                                <td class="p-2 text-center">
                                    <button type="button" onclick="removeItemRow(this)" class="text-slate-300 hover:text-rose-500 text-base font-bold">&times;</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- 4. Catatan Tambahan -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Catatan Khusus / Permintaan Pelanggan</label>
                <textarea name="catatan_khusus" rows="2" placeholder="Contoh: Pisahkan pakaian luntur, gunakan deterjen bayi, jemput jam 4 sore..."
                          class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-emerald-500">{{ old('catatan_khusus') }}</textarea>
            </div>
        </div>

        <!-- Right Side: Order Summary & Payment -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 sticky top-6">
                <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">
                    Kalkulasi & Uang Muka
                </h4>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Harga Satuan Tarif:</span>
                        <span id="label_harga_satuan" class="font-medium text-slate-800">Rp 0</span>
                    </div>

                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal Kotor:</span>
                        <span id="label_subtotal" class="font-medium text-slate-800">Rp 0</span>
                    </div>

                    <!-- Voucher Promo -->
                    <div class="pt-2 border-t border-slate-100">
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Voucher Diskon (Opsional)</label>
                        <div class="flex space-x-2">
                            <input type="text" name="kode_voucher" id="kode_voucher" placeholder="CLEAN2026"
                                   class="w-full px-3 py-1.5 border border-slate-300 rounded-lg text-xs uppercase font-mono focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="flex justify-between text-slate-600">
                        <span>Potongan Voucher:</span>
                        <span id="label_potongan" class="font-medium text-emerald-600">- Rp 0</span>
                    </div>

                    <div class="pt-3 border-t-2 border-slate-200 flex justify-between items-center text-base">
                        <span class="font-bold text-slate-900">Total Biaya:</span>
                        <span id="label_total" class="font-extrabold text-emerald-700 text-xl">Rp 0</span>
                    </div>

                    <!-- Input DP -->
                    <div class="pt-3 border-t border-slate-100">
                        <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Uang Muka / Bayar Sekarang (DP)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2 text-xs text-slate-400 font-bold">Rp</span>
                            <input type="number" name="uang_muka" id="uang_muka" min="0" step="1000" value="{{ old('uang_muka', '0') }}" oninput="calculateTotal()"
                                   class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-lg text-sm font-semibold focus:ring-2 focus:ring-emerald-500">
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">Isi sama dengan total biaya jika langsung lunas.</span>
                    </div>

                    <div class="flex justify-between text-slate-700 pt-2 border-t border-slate-100 text-sm">
                        <span class="font-semibold">Sisa Tagihan:</span>
                        <span id="label_sisa" class="font-bold text-rose-600 text-base">Rp 0</span>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 space-y-2">
                    <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shadow-md shadow-emerald-500/20 text-sm transition">
                        Simpan Transaksi & Terbitkan Nota
                    </button>
                    <a href="{{ route('kasir.transaksi.index') }}" class="block text-center py-2 text-xs font-semibold text-slate-500 hover:text-slate-800">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    let rowIndex = 1;

    function addItemRow() {
        const container = document.getElementById('itemsContainer');
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td class="p-2">
                <input type="text" name="items[${rowIndex}][nama_pakaian]" required placeholder="Nama pakaian / jenis..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500">
            </td>
            <td class="p-2">
                <input type="number" name="items[${rowIndex}][jumlah]" required min="1" value="1"
                       class="w-full px-2 py-1.5 border border-slate-300 rounded-lg text-xs text-center focus:ring-2 focus:ring-emerald-500">
            </td>
            <td class="p-2">
                <input type="text" name="items[${rowIndex}][kondisi_awal]" placeholder="Kondisi awal..."
                       class="w-full px-3 py-1.5 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500">
            </td>
            <td class="p-2 text-center">
                <button type="button" onclick="removeItemRow(this)" class="text-slate-300 hover:text-rose-500 text-base font-bold">&times;</button>
            </td>
        `;
        container.appendChild(tr);
        rowIndex++;
    }

    function removeItemRow(btn) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            btn.closest('tr').remove();
        } else {
            alert('Minimal satu pakaian wajib dicatat!');
        }
    }

    function updateLayananDetails() {
        const select = document.getElementById('jenis_layanan_id');
        const selected = select.options[select.selectedIndex];
        if (!selected || !selected.value) return;

        const metode = selected.getAttribute('data-metode');
        if (metode === 'BERAT') {
            document.getElementById('container_berat').classList.remove('hidden');
            document.getElementById('container_jumlah').classList.add('hidden');
        } else {
            document.getElementById('container_berat').classList.add('hidden');
            document.getElementById('container_jumlah').classList.remove('hidden');
        }

        calculateTotal();
    }

    function calculateTotal() {
        const select = document.getElementById('jenis_layanan_id');
        const selected = select.options[select.selectedIndex];
        if (!selected || !selected.value) return;

        const kecepatan = document.getElementById('tingkat_kecepatan').value;
        const hargaReg = parseInt(selected.getAttribute('data-reguler')) || 0;
        const hargaExp = parseInt(selected.getAttribute('data-express')) || 0;
        const hargaSatuan = kecepatan === 'EXPRESS' ? hargaExp : hargaReg;

        document.getElementById('label_harga_satuan').textContent = 'Rp ' + hargaSatuan.toLocaleString('id-ID');

        const metode = selected.getAttribute('data-metode');
        let kuantitas = 0;
        if (metode === 'BERAT') {
            kuantitas = parseFloat(document.getElementById('berat_aktual').value) || 0;
        } else {
            kuantitas = parseInt(document.getElementById('jumlah_pakaian').value) || 0;
        }

        const subtotal = Math.round(hargaSatuan * kuantitas);
        document.getElementById('label_subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

        // Total
        const total = subtotal; // Potongan voucher divalidasi di backend
        document.getElementById('label_total').textContent = 'Rp ' + total.toLocaleString('id-ID');

        const dp = parseInt(document.getElementById('uang_muka').value) || 0;
        const sisa = Math.max(0, total - dp);
        document.getElementById('label_sisa').textContent = 'Rp ' + sisa.toLocaleString('id-ID');
    }

    document.addEventListener('DOMContentLoaded', function() {
        updateLayananDetails();
    });
</script>
@endsection
