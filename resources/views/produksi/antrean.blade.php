@extends('layouts.produksi')

@section('title', 'Antrean Produksi Cucian')
@section('page_title', 'Antrean & Tahapan Produksi')

@section('content')
<div class="space-y-6">
    <!-- Filter Status Cards (Bento Style) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <a href="{{ route('produksi.antrean') }}" class="p-3.5 bg-card-cozy rounded-2xl border {{ !request('status') ? 'border-amber-600 ring-2 ring-amber-500/20 shadow-md font-bold' : 'border-cozy hover:border-amber-400' }} shadow-cozy transition">
            <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-wider">Semua Aktif</p>
            <p class="text-xl font-black text-slate-800 font-serif-title mt-1">{{ $counts['total_aktif'] }}</p>
        </a>
        <a href="{{ route('produksi.antrean', ['status' => 'Diterima']) }}" class="p-3.5 bg-card-cozy rounded-2xl border {{ request('status') === 'Diterima' ? 'border-blue-500 ring-2 ring-blue-500/20 shadow-md font-bold' : 'border-cozy hover:border-blue-400' }} shadow-cozy transition">
            <p class="text-[10px] text-blue-600 font-extrabold uppercase tracking-wider">1. Diterima</p>
            <p class="text-xl font-black text-slate-800 font-serif-title mt-1">{{ $counts['diterima'] }}</p>
        </a>
        <a href="{{ route('produksi.antrean', ['status' => 'Dicuci']) }}" class="p-3.5 bg-card-cozy rounded-2xl border {{ request('status') === 'Dicuci' ? 'border-cyan-500 ring-2 ring-cyan-500/20 shadow-md font-bold' : 'border-cozy hover:border-cyan-400' }} shadow-cozy transition">
            <p class="text-[10px] text-cyan-600 font-extrabold uppercase tracking-wider">2. Dicuci</p>
            <p class="text-xl font-black text-slate-800 font-serif-title mt-1">{{ $counts['dicuci'] }}</p>
        </a>
        <a href="{{ route('produksi.antrean', ['status' => 'Dikeringkan']) }}" class="p-3.5 bg-card-cozy rounded-2xl border {{ request('status') === 'Dikeringkan' ? 'border-amber-500 ring-2 ring-amber-500/20 shadow-md font-bold' : 'border-cozy hover:border-amber-400' }} shadow-cozy transition">
            <p class="text-[10px] text-amber-600 font-extrabold uppercase tracking-wider">3. Keringkan</p>
            <p class="text-xl font-black text-slate-800 font-serif-title mt-1">{{ $counts['dikeringkan'] }}</p>
        </a>
        <a href="{{ route('produksi.antrean', ['status' => 'Disetrika']) }}" class="p-3.5 bg-card-cozy rounded-2xl border {{ request('status') === 'Disetrika' ? 'border-purple-500 ring-2 ring-purple-500/20 shadow-md font-bold' : 'border-cozy hover:border-purple-400' }} shadow-cozy transition">
            <p class="text-[10px] text-purple-600 font-extrabold uppercase tracking-wider">4. Setrika</p>
            <p class="text-xl font-black text-slate-800 font-serif-title mt-1">{{ $counts['disetrika'] }}</p>
        </a>
        <a href="{{ route('produksi.antrean', ['status' => 'Selesai']) }}" class="p-3.5 bg-card-cozy rounded-2xl border {{ request('status') === 'Selesai' ? 'border-emerald-500 ring-2 ring-emerald-500/20 shadow-md font-bold' : 'border-cozy hover:border-emerald-400' }} shadow-cozy transition">
            <p class="text-[10px] text-emerald-600 font-extrabold uppercase tracking-wider">5. Selesai</p>
            <p class="text-xl font-black text-slate-800 font-serif-title mt-1">{{ $counts['selesai'] }}</p>
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-card-cozy p-4 rounded-3xl shadow-cozy border border-cozy flex flex-col sm:flex-row items-center justify-between gap-3">
        <form action="{{ route('produksi.antrean') }}" method="GET" class="flex-1 w-full flex items-center gap-2">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="relative flex-1">
                <svg class="w-5 h-5 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor nota atau nama pelanggan..." class="w-full pl-10 pr-4 py-2 text-xs border border-cozy rounded-full bg-[#F8F5EE] focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>
            <button type="submit" class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-full transition shadow-sm">
                Cari Antrean 🍃
            </button>
            @if(request('q') || request('status'))
                <a href="{{ route('produksi.antrean') }}" class="px-3 py-2 text-slate-500 hover:text-slate-800 text-xs font-semibold">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Antrean List -->
    <div class="bg-card-cozy rounded-3xl shadow-cozy border border-cozy overflow-hidden">
        @if($transaksiList->isEmpty())
            <div class="p-12 text-center text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <p class="font-medium text-slate-600">Tidak ada cucian dalam antrean ini</p>
                <p class="text-sm text-slate-400 mt-1">Semua cucian sudah diproses atau sesuaikan filter pencarian.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-medium">
                        <tr>
                            <th class="py-3 px-4">Nota & Waktu</th>
                            <th class="py-3 px-4">Pelanggan</th>
                            <th class="py-3 px-4">Layanan & Muatan</th>
                            <th class="py-3 px-4">Alur Produksi</th>
                            <th class="py-3 px-4 text-center">Status Saat Ini</th>
                            <th class="py-3 px-4 text-right">Aksi Produksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($transaksiList as $t)
                            @php
                                $nextTahap = $t->nextTahap();
                                $allTahap = $t->jenisLayanan->tahapLayanan()->orderBy('urutan')->get();
                                $currentTahap = $t->currentTahap();
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 px-4">
                                    <div class="font-mono font-bold text-slate-900">{{ $t->no_nota }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $t->tanggal_terima->format('d/m/Y H:i') }}</div>
                                    @if($t->tingkat_kecepatan === 'EXPRESS')
                                        <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            ⚡ EXPRESS
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-800">{{ $t->pelanggan->nama }}</div>
                                    <div class="text-xs text-slate-500">{{ $t->pelanggan->no_telepon }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-medium text-slate-800">{{ $t->jenisLayanan->nama }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        @if($t->jenisLayanan->metode_hitung === 'BERAT')
                                            <span class="font-semibold text-slate-700">{{ $t->berat_aktual }} kg</span>
                                        @else
                                            <span class="font-semibold text-slate-700">{{ $t->jumlah_pakaian }} pcs</span>
                                        @endif
                                        <span>• {{ $t->detailPakaian->count() }} jenis pakaian</span>
                                    </div>
                                    @if($t->laporanKerusakan->count() > 0)
                                        <span class="inline-flex items-center mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-100 text-red-800">
                                            ⚠️ Ada Laporan Kerusakan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <!-- Visual Stepper -->
                                    <div class="flex items-center space-x-1.5">
                                        <div class="px-2 py-0.5 rounded text-xs {{ $t->status_transaksi !== 'Diterima' ? 'bg-emerald-100 text-emerald-800 font-medium' : 'bg-blue-600 text-white font-bold ring-2 ring-blue-400/30' }}">
                                            Terima
                                        </div>
                                        @foreach($allTahap as $st)
                                            <span class="text-slate-300 text-xs">→</span>
                                            @php
                                                $isPassed = false;
                                                $isCurrent = false;
                                                if ($t->status_transaksi === 'Selesai' || $t->status_transaksi === 'Sudah Diambil') {
                                                    $isPassed = true;
                                                } elseif ($currentTahap && $currentTahap->id === $st->id) {
                                                    $isCurrent = true;
                                                } elseif ($currentTahap && $currentTahap->urutan > $st->urutan) {
                                                    $isPassed = true;
                                                }
                                            @endphp
                                            <div class="px-2 py-0.5 rounded text-xs {{ $isPassed ? 'bg-emerald-100 text-emerald-800 font-medium' : ($isCurrent ? 'bg-amber-500 text-white font-bold ring-2 ring-amber-400/40 animate-pulse' : 'bg-slate-100 text-slate-400') }}">
                                                {{ $st->nama_tahap }}
                                            </div>
                                        @endforeach
                                        <span class="text-slate-300 text-xs">→</span>
                                        <div class="px-2 py-0.5 rounded text-xs {{ in_array($t->status_transaksi, ['Selesai', 'Sudah Diambil']) ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-400' }}">
                                            Selesai
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                        @if($t->status_transaksi === 'Diterima') bg-blue-100 text-blue-800
                                        @elseif($t->status_transaksi === 'Dicuci') bg-cyan-100 text-cyan-800
                                        @elseif($t->status_transaksi === 'Dikeringkan') bg-amber-100 text-amber-800
                                        @elseif($t->status_transaksi === 'Disetrika') bg-purple-100 text-purple-800
                                        @elseif($t->status_transaksi === 'Selesai') bg-emerald-100 text-emerald-800
                                        @else bg-slate-100 text-slate-800
                                        @endif">
                                        {{ $t->status_transaksi }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right space-y-1">
                                    @if(!in_array($t->status_transaksi, ['Selesai', 'Sudah Diambil', 'Dibatalkan']))
                                        <form action="{{ route('produksi.maju-tahap', $t) }}" method="POST" class="inline-block">
                                            @csrf
                                            @if($nextTahap)
                                                <input type="hidden" name="tahap_layanan_id" value="{{ $nextTahap->id }}">
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                                    <span>Maju: {{ $nextTahap->nama_tahap }}</span>
                                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                                </button>
                                            @else
                                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                                    <span>Tandai Selesai ✓</span>
                                                </button>
                                            @endif
                                        </form>
                                    @else
                                        <span class="text-xs text-emerald-600 font-semibold">Produksi Selesai</span>
                                    @endif

                                    <!-- Tombol Aksi Tambahan: Timbang & Kerusakan -->
                                    <div class="flex items-center justify-end space-x-1 mt-1">
                                        @if($t->jenisLayanan->metode_hitung === 'BERAT' && !in_array($t->status_transaksi, ['Sudah Diambil', 'Dibatalkan']))
                                            <button type="button" onclick="openBeratModal({{ $t->id }}, '{{ $t->no_nota }}', {{ $t->berat_aktual }})" class="p-1 rounded text-slate-500 hover:text-amber-600 hover:bg-amber-50" title="Catat Berat Aktual">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/></svg>
                                            </button>
                                        @endif
                                        <button type="button" onclick="openKerusakanModal({{ $t->id }}, '{{ $t->no_nota }}', {{ json_encode($t->detailPakaian) }})" class="p-1 rounded text-slate-500 hover:text-red-600 hover:bg-red-50" title="Lapor Kerusakan/Kehilangan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $transaksiList->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Catat Berat Aktual -->
<div id="modalBerat" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-base font-bold text-slate-800">Timbang & Catat Berat Aktual</h3>
        <p class="text-xs text-slate-500 mt-1">Nota: <span id="beratModalNota" class="font-mono font-bold text-slate-700"></span></p>

        <form id="formBerat" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Berat Aktual Baru (kg)</label>
                <div class="relative">
                    <input type="number" step="0.01" min="0.1" name="berat_aktual" id="inputBeratAktual" required class="w-full pl-3 pr-10 py-2 border border-slate-300 rounded-lg text-sm font-semibold focus:ring-2 focus:ring-amber-500">
                    <span class="absolute right-3 top-2 text-sm text-slate-400 font-medium">kg</span>
                </div>
                <p class="text-[11px] text-amber-700 mt-1">Perubahan berat akan menghitung ulang biaya transaksi secara otomatis.</p>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" onclick="closeBeratModal()" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg shadow-sm">Simpan Berat</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Lapor Kerusakan / Kehilangan -->
<div id="modalKerusakan" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-base font-bold text-red-700 flex items-center">
            <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Laporan Kerusakan / Kehilangan
        </h3>
        <p class="text-xs text-slate-500 mt-1">Nota: <span id="kerusakanModalNota" class="font-mono font-bold text-slate-700"></span></p>

        <form id="formKerusakan" method="POST" action="" class="mt-4 space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Item Pakaian (Opsional)</label>
                <select name="detail_pakaian_id" id="selectDetailPakaian" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500">
                    <option value="">-- Seluruh / Umum --</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kejadian</label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex items-center p-2 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 text-xs">
                        <input type="radio" name="jenis_kejadian" value="RUSAK" checked class="text-red-600 focus:ring-red-500 mr-2">
                        <span>Pakaian Rusak</span>
                    </label>
                    <label class="flex items-center p-2 border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50 text-xs">
                        <input type="radio" name="jenis_kejadian" value="HILANG" class="text-red-600 focus:ring-red-500 mr-2">
                        <span>Pakaian Hilang</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Kejadian</label>
                <textarea name="deskripsi" required rows="2" placeholder="Jelaskan kondisi kerusakan atau kronologi..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Kompensasi (Rp)</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-xs text-slate-400 font-bold">Rp</span>
                    <input type="number" min="0" step="1000" name="nilai_kompensasi" required placeholder="0" class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-lg text-sm font-semibold focus:ring-2 focus:ring-red-500">
                </div>
                <p class="text-[11px] text-red-600 mt-1">Nilai kompensasi akan memotong sisa tagihan pelanggan secara otomatis.</p>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" onclick="closeKerusakanModal()" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg shadow-sm">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openBeratModal(transaksiId, noNota, beratAktual) {
    document.getElementById('beratModalNota').textContent = noNota;
    document.getElementById('inputBeratAktual').value = beratAktual;
    document.getElementById('formBerat').action = `/produksi/transaksi/${transaksiId}/berat-aktual`;
    document.getElementById('modalBerat').classList.remove('hidden');
}

function closeBeratModal() {
    document.getElementById('modalBerat').classList.add('hidden');
}

function openKerusakanModal(transaksiId, noNota, detailItems) {
    document.getElementById('kerusakanModalNota').textContent = noNota;
    document.getElementById('formKerusakan').action = `/produksi/transaksi/${transaksiId}/laporan-kerusakan`;

    const select = document.getElementById('selectDetailPakaian');
    select.innerHTML = '<option value="">-- Seluruh / Umum --</option>';
    if (detailItems && detailItems.length > 0) {
        detailItems.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = `${item.nama_pakaian} (${item.jumlah} pcs)`;
            select.appendChild(opt);
        });
    }

    document.getElementById('modalKerusakan').classList.remove('hidden');
}

function closeKerusakanModal() {
    document.getElementById('modalKerusakan').classList.add('hidden');
}
</script>
@endsection
