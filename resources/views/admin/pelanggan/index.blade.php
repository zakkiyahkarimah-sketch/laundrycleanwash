@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page_title', 'Manajemen Data Pelanggan')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.pelanggan.index') }}" class="flex items-center space-x-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, no. HP, alamat..."
                   class="px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 w-64">
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg transition">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.pelanggan.index') }}" class="px-3 py-2 text-slate-500 hover:text-slate-700 text-sm">Reset</a>
            @endif
        </form>

        <button type="button" onclick="document.getElementById('modalTambahPelanggan').classList.remove('hidden')"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Pelanggan Baru
        </button>
    </div>

    <!-- Pelanggan Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-slate-600 font-semibold text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3 text-left">Nama Pelanggan</th>
                    <th class="px-6 py-3 text-left">No. Telepon</th>
                    <th class="px-6 py-3 text-left">Alamat</th>
                    <th class="px-6 py-3 text-center">Hak Bayar Pasca-Ambil</th>
                    <th class="px-6 py-3 text-center">Total Transaksi</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
                @forelse($pelanggan as $p)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 font-semibold text-slate-900">
                            {{ $p->nama }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs">
                            {{ $p->no_telepon }}
                        </td>
                        <td class="px-6 py-4 max-w-xs truncate" title="{{ $p->alamat }}">
                            {{ $p->alamat }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($p->berhak_bayar_setelah_ambil)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Diizinkan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                    Wajib Lunas
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center font-medium">
                            {{ $p->transaksi_count ?? 0 }} nota
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <button type="button"
                                    onclick="openEditModal({{ $p->id }}, '{{ addslashes($p->nama) }}', '{{ $p->no_telepon }}', '{{ addslashes($p->alamat) }}', {{ $p->berhak_bayar_setelah_ambil ? 'true' : 'false' }})"
                                    class="text-indigo-600 hover:text-indigo-900 font-medium text-xs">Ubah</button>
                            <form action="{{ route('admin.pelanggan.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                            Belum ada data pelanggan yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($pelanggan->hasPages())
            <div class="px-6 py-3 border-t border-slate-200 bg-slate-50">
                {{ $pelanggan->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Pelanggan -->
<div id="modalTambahPelanggan" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Tambah Data Pelanggan Baru</h3>
        <form action="{{ route('admin.pelanggan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nomor Telepon / WhatsApp</label>
                <input type="text" name="no_telepon" required placeholder="081234567890" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Alamat Lengkap (Wajib untuk antar-jemput)</label>
                <textarea name="alamat" rows="3" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="berhak_bayar_setelah_ambil" id="tambah_berhak" value="1" class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                <label for="tambah_berhak" class="ml-2 text-xs font-medium text-slate-700">
                    Beri Hak Bayar Setelah Ambil (Pakaian boleh diserahkan dengan status Tertunda)
                </label>
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalTambahPelanggan').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Pelanggan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div id="modalEditPelanggan" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Ubah Data Pelanggan</h3>
        <form id="formEditPelanggan" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nama Lengkap</label>
                <input type="text" name="nama" id="edit_nama" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nomor Telepon</label>
                <input type="text" name="no_telepon" id="edit_no_telepon" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Alamat</label>
                <textarea name="alamat" id="edit_alamat" rows="3" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="berhak_bayar_setelah_ambil" id="edit_berhak" value="1" class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                <label for="edit_berhak" class="ml-2 text-xs font-medium text-slate-700">
                    Beri Hak Bayar Setelah Ambil (Pakaian boleh diserahkan dengan status Tertunda)
                </label>
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalEditPelanggan').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, nama, telp, alamat, berhak) {
        document.getElementById('formEditPelanggan').action = '/admin/pelanggan/' + id;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_no_telepon').value = telp;
        document.getElementById('edit_alamat').value = alamat;
        document.getElementById('edit_berhak').checked = berhak;
        document.getElementById('modalEditPelanggan').classList.remove('hidden');
    }
</script>
@endsection
