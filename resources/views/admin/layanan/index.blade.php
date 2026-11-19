@extends('layouts.admin')

@section('title', 'Layanan, Tarif & Tahap')
@section('page_title', 'Kelola Jenis Layanan, Tarif & Tahapan Produksi')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-800">Katalog Layanan Laundry</h3>
            <p class="text-sm text-slate-500">Atur metode perhitungan (kg/pcs), tarif kecepatan (Reguler/Express), dan tahapan pengerjaan di produksi.</p>
        </div>
        <button type="button" onclick="document.getElementById('modalTambahLayanan').classList.remove('hidden')"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Layanan Baru
        </button>
    </div>

    <!-- Services Cards / Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($layanan as $l)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center space-x-2">
                                <h4 class="text-lg font-bold text-slate-900">{{ $l->nama }}</h4>
                                <span class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $l->metode_hitung === 'BERAT' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                    Hitung: {{ $l->metode_hitung }} ({{ $l->satuan }})
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">{{ $l->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}</p>
                        </div>
                        <form action="{{ route('admin.layanan.destroy', $l) }}" method="POST" onsubmit="return confirm('Hapus jenis layanan ini?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus Layanan" class="text-rose-500 hover:text-rose-700 p-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>

                    <!-- Tarif Section -->
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold uppercase text-slate-500 tracking-wider">Tarif Kecepatan</span>
                            <button type="button" onclick="openTarifModal({{ $l->id }}, '{{ addslashes($l->nama) }}')" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">+ Tambah Tarif</button>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($l->tarifLayanan as $t)
                                <div class="p-2.5 rounded-lg border border-slate-100 bg-slate-50 flex items-center justify-between">
                                    <div>
                                        <span class="text-[10px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded {{ $t->tingkat_kecepatan === 'EXPRESS' ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-700' }}">
                                            {{ $t->tingkat_kecepatan }}
                                        </span>
                                        <p class="text-sm font-bold text-slate-800 mt-1">Rp {{ number_format($t->harga, 0, ',', '.') }} <span class="text-[10px] font-normal text-slate-500">/{{ $l->satuan }}</span></p>
                                    </div>
                                    <form action="{{ route('admin.tarif.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tarif ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-slate-400 hover:text-rose-600 text-xs">&times;</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tahapan Produksi Section -->
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-semibold uppercase text-slate-500 tracking-wider">Alur Tahapan Produksi</span>
                            <button type="button" onclick="openTahapModal({{ $l->id }}, '{{ addslashes($l->nama) }}')" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">+ Tambah Tahap</button>
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            @forelse($l->tahapLayanan as $thp)
                                <div class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-md bg-indigo-50 border border-indigo-200 text-xs font-medium text-indigo-800">
                                    <span class="w-4 h-4 rounded-full bg-indigo-600 text-white flex items-center justify-center text-[10px]">{{ $thp->urutan }}</span>
                                    <span>{{ $thp->nama_tahap }}</span>
                                    <form action="{{ route('admin.tahap.destroy', $thp) }}" method="POST" onsubmit="return confirm('Hapus tahap ini?')" class="inline ml-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-indigo-400 hover:text-rose-600 font-bold">&times;</button>
                                    </form>
                                </div>
                                @if(!$loop->last)
                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                @endif
                            @empty
                                <span class="text-xs text-slate-400 italic">Belum ada tahapan</span>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100 text-xs text-slate-500 flex justify-between items-center">
                    <span>Terpakai: <strong>{{ $l->transaksi_count }}</strong> transaksi</span>
                    <button type="button" onclick="openEditLayananModal({{ $l->id }}, '{{ addslashes($l->nama) }}', '{{ $l->metode_hitung }}', '{{ $l->satuan }}', '{{ addslashes($l->deskripsi ?? '') }}')" class="text-indigo-600 hover:text-indigo-800 font-semibold">Ubah Layanan</button>
                </div>
            </div>
        @empty
            <div class="col-span-2 bg-white p-12 text-center rounded-2xl border border-slate-200 text-slate-400">
                Belum ada jenis layanan yang ditambahkan.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah Layanan Baru -->
<div id="modalTambahLayanan" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Tambah Jenis Layanan Baru</h3>
        <form action="{{ route('admin.layanan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nama Layanan</label>
                <input type="text" name="nama" required placeholder="Contoh: Cuci Komplit, Bed Cover, Jas" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Metode Hitung</label>
                    <select name="metode_hitung" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                        <option value="BERAT">BERAT (Per Kilogram)</option>
                        <option value="JUMLAH">JUMLAH (Per Pcs/Satuan)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Satuan</label>
                    <input type="text" name="satuan" required placeholder="kg atau pcs" value="kg" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Deskripsi Layanan</label>
                <textarea name="deskripsi" rows="2" placeholder="Catatan perlakuan khusus, estimasi waktu, dll." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tarif Reguler (Rp)</label>
                    <input type="number" name="harga_reguler" required min="0" placeholder="7000" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Tarif Express (Rp)</label>
                    <input type="number" name="harga_express" required min="0" placeholder="12000" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalTambahLayanan').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Layanan -->
<div id="modalEditLayanan" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Ubah Jenis Layanan</h3>
        <form id="formEditLayanan" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nama Layanan</label>
                <input type="text" name="nama" id="edit_layanan_nama" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Metode Hitung</label>
                    <select name="metode_hitung" id="edit_layanan_metode" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                        <option value="BERAT">BERAT</option>
                        <option value="JUMLAH">JUMLAH</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Satuan</label>
                    <input type="text" name="satuan" id="edit_layanan_satuan" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="edit_layanan_deskripsi" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalEditLayanan').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Tarif -->
<div id="modalTambahTarif" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Tambah Tarif Baru</h3>
        <p id="tarif_layanan_title" class="text-xs text-slate-500 mb-4"></p>
        <form id="formTambahTarif" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Kecepatan</label>
                <select name="tingkat_kecepatan" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
                    <option value="REGULER">REGULER</option>
                    <option value="EXPRESS">EXPRESS</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Harga (Rp)</label>
                <input type="number" name="harga" required min="0" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Berlaku Mulai</label>
                <input type="date" name="berlaku_mulai" required value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalTambahTarif').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Tarif</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Tahap -->
<div id="modalTambahTahap" class="hidden fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-slate-900 mb-1">Tambah Tahap Produksi</h3>
        <p id="tahap_layanan_title" class="text-xs text-slate-500 mb-4"></p>
        <form id="formTambahTahap" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Nama Tahap</label>
                <input type="text" name="nama_tahap" required placeholder="Contoh: Spotting Noda, Packing" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Urutan Pengerjaan</label>
                <input type="number" name="urutan" required min="1" placeholder="4" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500">
            </div>
            <div class="pt-4 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalTambahTahap').classList.add('hidden')"
                        class="px-4 py-2 border border-slate-300 text-slate-600 rounded-lg text-sm font-semibold hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold">Simpan Tahap</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditLayananModal(id, nama, metode, satuan, deskripsi) {
        document.getElementById('formEditLayanan').action = '/admin/layanan/' + id;
        document.getElementById('edit_layanan_nama').value = nama;
        document.getElementById('edit_layanan_metode').value = metode;
        document.getElementById('edit_layanan_satuan').value = satuan;
        document.getElementById('edit_layanan_deskripsi').value = deskripsi;
        document.getElementById('modalEditLayanan').classList.remove('hidden');
    }
    function openTarifModal(id, nama) {
        document.getElementById('formTambahTarif').action = '/admin/layanan/' + id + '/tarif';
        document.getElementById('tarif_layanan_title').textContent = 'Untuk layanan: ' + nama;
        document.getElementById('modalTambahTarif').classList.remove('hidden');
    }
    function openTahapModal(id, nama) {
        document.getElementById('formTambahTahap').action = '/admin/layanan/' + id + '/tahap';
        document.getElementById('tahap_layanan_title').textContent = 'Untuk layanan: ' + nama;
        document.getElementById('modalTambahTahap').classList.remove('hidden');
    }
</script>
@endsection
