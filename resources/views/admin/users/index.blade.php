@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Akun & Hak Akses Pengguna')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-slate-800">Manajemen Pengguna Sistem CleanWash</h3>
            <p class="text-xs text-slate-500">Kelola akun staf operasional dan akun pelanggan untuk 5 peran sistem.</p>
        </div>
        <button type="button" onclick="openTambahUserModal()" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            + Tambah Pengguna Baru
        </button>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-1 w-full">
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau username pengguna..." class="w-full pl-10 pr-4 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="w-full sm:w-auto flex items-center gap-2">
                <select name="role" class="w-full sm:w-auto px-3 py-2 text-sm border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-500 text-xs">
                    <option value="">-- Semua Role --</option>
                    <option value="Admin" {{ request('role') === 'Admin' ? 'selected' : '' }}>Admin (Pemilik)</option>
                    <option value="Kasir" {{ request('role') === 'Kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="Produksi" {{ request('role') === 'Produksi' ? 'selected' : '' }}>Produksi</option>
                    <option value="Pengantar" {{ request('role') === 'Pengantar' ? 'selected' : '' }}>Pengantar</option>
                    <option value="Pelanggan" {{ request('role') === 'Pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                </select>

                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium text-xs rounded-lg transition shadow-sm">
                    Filter
                </button>
                @if(request('q') || request('role'))
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-slate-600 hover:text-slate-800 text-xs font-medium">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Users -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-medium text-xs">
                    <tr>
                        <th class="py-3 px-4">Nama & Username</th>
                        <th class="py-3 px-4">Role Akses</th>
                        <th class="py-3 px-4">Relasi Pelanggan</th>
                        <th class="py-3 px-4">Tanggal Dibuat</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900 text-xs">{{ $u->nama }}</div>
                                <div class="font-mono text-[11px] text-slate-500 mt-0.5">{{ '@' . $u->username }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                    @if($u->role === 'Admin') bg-indigo-100 text-indigo-800
                                    @elseif($u->role === 'Kasir') bg-emerald-100 text-emerald-800
                                    @elseif($u->role === 'Produksi') bg-amber-100 text-amber-800
                                    @elseif($u->role === 'Pengantar') bg-sky-100 text-sky-800
                                    @elseif($u->role === 'Pelanggan') bg-purple-100 text-purple-800
                                    @endif">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                @if($u->pelanggan)
                                    <div class="font-semibold text-slate-800">{{ $u->pelanggan->nama }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $u->pelanggan->no_telepon }}</div>
                                @else
                                    <span class="text-slate-400 italic">- Non Pelanggan -</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500">
                                {{ $u->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1">
                                <button type="button" onclick="openEditUserModal({{ $u->id }}, '{{ $u->nama }}', '{{ $u->username }}', '{{ $u->role }}', '{{ $u->pelanggan_id }}')"
                                        class="px-2.5 py-1 text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition">
                                    Edit
                                </button>
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus akun {{ $u->username }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-200">
            {{ $users->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div id="modalTambahUser" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-base font-bold text-slate-800">Tambah Akun Pengguna Baru</h3>
        <form action="{{ route('admin.users.store') }}" method="POST" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username (Login)</label>
                <input type="text" name="username" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-mono focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required minlength="6" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Role / Peran</label>
                <select name="role" id="selectRoleTambah" onchange="togglePelangganSelect('Tambah')" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="Admin">Admin (Pemilik)</option>
                    <option value="Kasir">Kasir</option>
                    <option value="Produksi">Produksi</option>
                    <option value="Pengantar">Pengantar</option>
                    <option value="Pelanggan">Pelanggan</option>
                </select>
            </div>
            <div id="pelangganFieldTambah" class="hidden">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tautkan ke Pelanggan</label>
                <select name="pelanggan_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelangganList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->no_telepon }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-3">
                <button type="button" onclick="closeTambahUserModal()" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit User -->
<div id="modalEditUser" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-base font-bold text-slate-800">Edit Akun Pengguna</h3>
        <form id="formEditUser" method="POST" action="" class="mt-4 space-y-3">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" id="editNama" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username (Login)</label>
                <input type="text" name="username" id="editUsername" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs font-mono focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" minlength="6" placeholder="Biarkan kosong..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Role / Peran</label>
                <select name="role" id="editRole" onchange="togglePelangganSelect('Edit')" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-indigo-500">
                    <option value="Admin">Admin (Pemilik)</option>
                    <option value="Kasir">Kasir</option>
                    <option value="Produksi">Produksi</option>
                    <option value="Pengantar">Pengantar</option>
                    <option value="Pelanggan">Pelanggan</option>
                </select>
            </div>
            <div id="pelangganFieldEdit" class="hidden">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tautkan ke Pelanggan</label>
                <select name="pelanggan_id" id="editPelangganId" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelangganList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->no_telepon }})</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-3">
                <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePelangganSelect(type) {
    const role = document.getElementById(type === 'Tambah' ? 'selectRoleTambah' : 'editRole').value;
    const field = document.getElementById(type === 'Tambah' ? 'pelangganFieldTambah' : 'pelangganFieldEdit');
    if (role === 'Pelanggan') {
        field.classList.remove('hidden');
    } else {
        field.classList.add('hidden');
    }
}

function openTambahUserModal() {
    document.getElementById('modalTambahUser').classList.remove('hidden');
}

function closeTambahUserModal() {
    document.getElementById('modalTambahUser').classList.add('hidden');
}

function openEditUserModal(id, nama, username, role, pelangganId) {
    document.getElementById('formEditUser').action = `/admin/users/${id}`;
    document.getElementById('editNama').value = nama;
    document.getElementById('editUsername').value = username;
    document.getElementById('editRole').value = role;
    document.getElementById('editPelangganId').value = pelangganId || '';
    togglePelangganSelect('Edit');
    document.getElementById('modalEditUser').classList.remove('hidden');
}

function closeEditUserModal() {
    document.getElementById('modalEditUser').classList.add('hidden');
}
</script>
@endsection
