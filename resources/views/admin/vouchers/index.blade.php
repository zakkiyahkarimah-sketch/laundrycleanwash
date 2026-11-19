@extends('layouts.admin')

@section('title', 'Kelola Voucher')
@section('page_title', 'Manajemen Voucher Promosi & Diskon')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center space-x-3">
            <form method="GET" action="{{ route('admin.vouchers.index') }}" class="flex items-center space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode voucher..."
                       class="px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 w-48">
                <select name="status" onchange="this.form.submit()" class="px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="AKTIF" {{ request('status') === 'AKTIF' ? 'selected' : '' }}>AKTIF</option>
                    <option value="SUDAH_DIGUNAKAN" {{ request('status') === 'SUDAH_DIGUNAKAN' ? 'selected' : '' }}>SUDAH DIGUNAKAN</option>
                </select>
                <button type="submit" class="px-3 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg transition">Cari</button>
            </form>
        </div>

        <button type="button" onclick="document.getElementById('modalTambahVoucher').classList.remove('hidden')"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buat Voucher Baru
        </button>
    </div>

    <!-- Voucher Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3 text-left">Kode Voucher</th>
                    <th class="px-6 py-3 text-left">Nilai Potongan</th>
                    <th class="px-6 py-3 text-left">Masa Berlaku</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
                @forelse($vouchers as $v)
                    @php
                        $isExpired = \Carbon\Carbon::parse($v->masa_berlaku)->endOfDay()->isPast();
                    @endphp
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-mono font-bold text-slate-900">
                            {{ $v->nomor_voucher }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-emerald-600">
                            Rp {{ number_format($v->nilai_potongan, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="{{ $isExpired ? 'text-rose-600 font-medium' : 'text-slate-600' }}">
                                {{ $v->masa_berlaku->format('d M Y') }}
                            </span>
                            @if($isExpired)
                                <span class="ml-2 text-[10px] font-semibold bg-rose-100 text-rose-700 px-1.5 py-0.5 rounded">Kedaluwarsa</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($v->status_penggunaan === 'AKTIF')
                                @if(!$isExpired)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Aktif (Siap Pakai)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                        Aktif (Kedaluwarsa)
                                    </span>
                                @endif
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">
                                    Sudah Digunakan
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button type="button"
                                    onclick="openEditVoucherModal({{ $v->id }}, '{{ $v->nomor_voucher }}', {{ $v->nilai_potongan }}, '{{ $v->masa_berlaku->format('Y-m-d') }}', '{{ $v->status_penggunaan }}')"
                                    class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">Ubah</button>
                            <form action="{{ route('admin.vouchers.destroy', $v) }}" method="POST" class="inline" onsubmit="return confirm('Hapus voucher ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                            Belum ada voucher yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($vouchers->hasPages())
            <div class="px-6 py-3 border-t border-slate-200 bg-slate-50">
                {{ $vouchers->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Voucher -->
<div id="modalTambahVoucher" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Buat Voucher Promo Baru</h3>
        <form action="{{ route('admin.vouchers.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Kode Voucher (Unik)</label>
                <input type="text" name="nomor_voucher" required placeholder="Contoh: HEMAT10K" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm uppercase font-mono focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nilai Potongan (Rp)</label>
                <input type="number" name="nilai_potongan" required min="1000" step="500" placeholder="10000" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Masa Berlaku Sampai</label>
                <input type="date" name="masa_berlaku" required value="{{ date('Y-m-d', strtotime('+1 month')) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalTambahVoucher').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Voucher</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Voucher -->
<div id="modalEditVoucher" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Ubah Data Voucher</h3>
        <form id="formEditVoucher" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Kode Voucher</label>
                <input type="text" name="nomor_voucher" id="edit_nomor_voucher" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm uppercase font-mono focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nilai Potongan (Rp)</label>
                <input type="number" name="nilai_potongan" id="edit_nilai_potongan" required min="1000" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Masa Berlaku Sampai</label>
                <input type="date" name="masa_berlaku" id="edit_masa_berlaku" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Status Penggunaan</label>
                <select name="status_penggunaan" id="edit_status_penggunaan" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                    <option value="AKTIF">AKTIF</option>
                    <option value="SUDAH_DIGUNAKAN">SUDAH_DIGUNAKAN</option>
                </select>
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalEditVoucher').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditVoucherModal(id, nomor, nilai, exp, status) {
        document.getElementById('formEditVoucher').action = '/admin/vouchers/' + id;
        document.getElementById('edit_nomor_voucher').value = nomor;
        document.getElementById('edit_nilai_potongan').value = nilai;
        document.getElementById('edit_masa_berlaku').value = exp;
        document.getElementById('edit_status_penggunaan').value = status;
        document.getElementById('modalEditVoucher').classList.remove('hidden');
    }
</script>
@endsection
