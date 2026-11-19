@extends('layouts.pengantar')

@section('title', 'Proses Kloter Pengantaran #' . $pengantaran->id)
@section('page_title', 'Proses Kloter Pengantaran #' . $pengantaran->id)

@section('content')
<div class="space-y-6">
    <!-- Header Back & Kloter Info -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('pengantar.tugas.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-sky-600 transition mb-1">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Kloter
            </a>
            <h3 class="text-base font-bold text-slate-800">Kloter Pengantaran #{{ $pengantaran->id }}</h3>
            <p class="text-xs text-slate-500">{{ $pengantaran->keterangan ?: 'Pengantaran pakaian bersih' }} • Kurir: <strong class="text-slate-700">{{ $pengantaran->petugas->nama }}</strong></p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3 py-1.5 rounded-lg bg-sky-50 text-sky-800 text-xs font-bold border border-sky-200">
                Waktu: {{ $pengantaran->tanggal->format('d/m/Y H:i') }}
            </span>
            <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">
                {{ $pengantaran->items->count() }} Pesanan
            </span>
        </div>
    </div>

    <!-- Items Grid / Cards -->
    <div class="space-y-4">
        @foreach($pengantaran->items as $item)
            @php
                $trx = $item->transaksi;
                $pelanggan = $trx->pelanggan;
                $sisaTagihan = $trx->hitungSisaTagihan();
            @endphp
            <div class="bg-white rounded-xl border {{ $item->status === 'Gagal' ? 'border-red-300 ring-2 ring-red-50' : ($item->status === 'Diterima' ? 'border-emerald-200 bg-emerald-50/20' : 'border-slate-200') }} shadow-sm p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 border-b border-slate-100 pb-3">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="font-mono font-bold text-sm text-slate-900">{{ $trx->no_nota }}</span>
                            @if($trx->tingkat_kecepatan === 'EXPRESS')
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">⚡ EXPRESS</span>
                            @endif
                            <span class="px-2 py-0.5 rounded text-xs font-bold
                                @if($item->status === 'Menunggu') bg-slate-100 text-slate-700
                                @elseif($item->status === 'Diambil') bg-amber-100 text-amber-800
                                @elseif($item->status === 'Dalam Perjalanan') bg-sky-100 text-sky-800 animate-pulse
                                @elseif($item->status === 'Diterima') bg-emerald-100 text-emerald-800
                                @elseif($item->status === 'Gagal') bg-red-100 text-red-800
                                @endif">
                                {{ $item->status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1">
                            Layanan: <strong class="text-slate-700">{{ $trx->jenisLayanan->nama }}</strong> •
                            {{ $trx->jenisLayanan->metode_hitung === 'BERAT' ? $trx->berat_aktual . ' kg' : $trx->jumlah_pakaian . ' pcs' }}
                        </div>
                    </div>

                    <!-- Payment Status Badge -->
                    <div class="text-right">
                        @if($trx->status_pembayaran === 'Lunas')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                Lunas (Tidak Ada Tagihan)
                            </span>
                        @else
                            <div class="text-right">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900">
                                    Tagihan Sisa: Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                                </span>
                                @if($pelanggan->berhak_bayar_setelah_ambil)
                                    <span class="block text-[10px] text-indigo-700 font-semibold mt-0.5">★ Berhak Bayar Nanti</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Customer Details & Address -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="space-y-1">
                        <p class="text-slate-400 font-semibold uppercase text-[10px]">Penerima & Kontak</p>
                        <p class="font-bold text-slate-800 text-sm">{{ $pelanggan->nama }}</p>
                        <p class="text-slate-600 flex items-center">
                            <svg class="w-3.5 h-3.5 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $pelanggan->no_telepon }}
                        </p>
                    </div>

                    <div class="space-y-1">
                        <p class="text-slate-400 font-semibold uppercase text-[10px]">Alamat Lengkap</p>
                        <p class="font-medium text-slate-800 bg-slate-50 p-2 rounded-lg border border-slate-200">
                            {{ $pelanggan->alamat }}
                        </p>
                    </div>
                </div>

                <!-- Failure Warning (Rule 10: 3 strikes) -->
                @if($item->status === 'Gagal' || $item->jumlah_gagal > 0)
                    <div class="p-3 rounded-lg text-xs {{ $item->isMaxFailed() ? 'bg-red-50 text-red-900 border border-red-300' : 'bg-amber-50 text-amber-900 border border-amber-200' }}">
                        <div class="flex items-start">
                            <svg class="w-4 h-4 mr-2 flex-shrink-0 mt-0.5 {{ $item->isMaxFailed() ? 'text-red-600' : 'text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <div>
                                <p class="font-bold">
                                    Riwayat Gagal Antar: {{ $item->jumlah_gagal }} kali
                                    @if($item->alasan_gagal)
                                        - Alasan: {{ $item->alasan_gagal }}
                                    @endif
                                </p>
                                @if($item->jadwal_ulang)
                                    <p class="mt-0.5">Dijadwalkan ulang pada: <strong class="font-semibold">{{ $item->jadwal_ulang->format('d/m/Y H:i') }}</strong></p>
                                @endif
                                @if($item->isMaxFailed())
                                    <p class="mt-1 font-bold text-red-700 uppercase tracking-wide">
                                        ⚠️ Peringatan: Pengantaran telah gagal 3 kali. Disarankan pelanggan mengambil sendiri pakaian di outlet CleanWash.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                @if($item->status === 'Diterima')
                    <div class="p-2.5 rounded-lg bg-emerald-50 text-emerald-800 text-xs font-medium flex items-center border border-emerald-200">
                        <svg class="w-4 h-4 text-emerald-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Pakaian telah diterima oleh pelanggan pada {{ $item->waktu_diterima?->format('d/m/Y H:i') ?: '-' }}.</span>
                    </div>
                @endif

                <!-- Action Toolbar for Courier -->
                <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                    @if($item->status === 'Menunggu')
                        <form action="{{ route('pengantar.tugas.item.status', $item) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="Diambil">
                            <button type="submit" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                1. Ambil dari Outlet (Diambil) &rarr;
                            </button>
                        </form>
                    @elseif($item->status === 'Diambil')
                        <form action="{{ route('pengantar.tugas.item.status', $item) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="Dalam Perjalanan">
                            <button type="submit" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                2. Mulai Antar (Dalam Perjalanan) &rarr;
                            </button>
                        </form>
                    @elseif($item->status === 'Dalam Perjalanan')
                        <button type="button" onclick="openGagalModal({{ $item->id }}, '{{ $trx->no_nota }}', '{{ $pelanggan->nama }}')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-bold rounded-lg transition">
                            Tandai Gagal Antar ✕
                        </button>
                        <button type="button" onclick="openDiterimaModal({{ $item->id }}, '{{ $trx->no_nota }}', '{{ $pelanggan->nama }}', {{ $sisaTagihan }}, {{ $pelanggan->berhak_bayar_setelah_ambil ? 'true' : 'false' }})" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                            Pakaian Diterima Pelanggan ✓
                        </button>
                    @elseif($item->status === 'Gagal')
                        <button type="button" onclick="openJadwalModal({{ $item->id }}, '{{ $trx->no_nota }}', {{ $item->jumlah_gagal }})" class="px-3 py-1.5 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                            Jadwalkan Ulang Pengantaran ↻
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal Diterima Pelanggan -->
<div id="modalDiterima" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-base font-bold text-emerald-800 flex items-center">
            <svg class="w-5 h-5 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Konfirmasi Serah Terima Pakaian
        </h3>
        <p class="text-xs text-slate-500 mt-1">Nota: <span id="diterimaNota" class="font-mono font-bold text-slate-800"></span> (<span id="diterimaPelanggan"></span>)</p>

        <form id="formDiterima" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="status" value="Diterima">

            <div id="pembayaranSection" class="p-3 bg-amber-50 rounded-lg border border-amber-200 space-y-2">
                <div class="flex justify-between text-xs font-bold text-amber-900">
                    <span>Sisa Tagihan Pesanan:</span>
                    <span id="sisaTagihanText">Rp 0</span>
                </div>
                <div id="hakBayarNotice" class="text-[11px] text-indigo-700 font-semibold hidden">
                    ★ Pelanggan memiliki izin bayar setelah ambil. Tagihan dapat dijadikan status Tertunda jika belum bayar.
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal Diterima Kurir (Rp)</label>
                    <input type="number" name="bayar_di_tempat" id="inputBayarTempat" min="0" placeholder="0" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="w-full px-3 py-1.5 border border-slate-300 rounded-lg text-xs">
                        <option value="TUNAI">TUNAI (Cash)</option>
                        <option value="TRANSFER">TRANSFER BANK</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" onclick="closeDiterimaModal()" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm">Konfirmasi Diterima</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Gagal Antar -->
<div id="modalGagal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-base font-bold text-red-700 flex items-center">
            <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            Catat Pengantaran Gagal
        </h3>
        <p class="text-xs text-slate-500 mt-1">Nota: <span id="gagalNota" class="font-mono font-bold text-slate-800"></span></p>

        <form id="formGagal" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="status" value="Gagal">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Gagal Pengantaran (Wajib)</label>
                <textarea name="alasan_gagal" required rows="3" placeholder="Contoh: Penerima tidak ada di tempat / Rumah kosong / Nomor tidak dapat dihubungi..." class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-red-500"></textarea>
            </div>
            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" onclick="closeGagalModal()" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg shadow-sm">Simpan Catatan Gagal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Jadwal Ulang -->
<div id="modalJadwal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-base font-bold text-sky-800 flex items-center">
            <svg class="w-5 h-5 mr-1.5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Jadwalkan Ulang Pengantaran
        </h3>
        <p class="text-xs text-slate-500 mt-1">Nota: <span id="jadwalNota" class="font-mono font-bold text-slate-800"></span></p>

        <form id="formJadwal" method="POST" action="" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal & Waktu Baru</label>
                <input type="datetime-local" name="jadwal_ulang" required value="{{ now()->addDay()->format('Y-m-d\TH:i') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-sky-500">
            </div>
            <div id="warningJadwal" class="hidden p-2.5 rounded bg-red-50 text-red-800 text-xs font-medium border border-red-200">
                Peringatan: Pesanan ini telah gagal 3 kali. Jika tetap dijadwalkan dan gagal kembali, disarankan mengarahkan pelanggan untuk mengambil sendiri di outlet.
            </div>
            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" onclick="closeJadwalModal()" class="px-4 py-2 border border-slate-300 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-100">Batal</button>
                <button type="submit" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold rounded-lg shadow-sm">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<script>
function openDiterimaModal(itemId, noNota, nama, sisa, berhakBayarNanti) {
    document.getElementById('diterimaNota').textContent = noNota;
    document.getElementById('diterimaPelanggan').textContent = nama;
    document.getElementById('formDiterima').action = `/pengantar/tugas/item/${itemId}/status`;

    const sisaText = document.getElementById('sisaTagihanText');
    const inputBayar = document.getElementById('inputBayarTempat');
    const hakNotice = document.getElementById('hakBayarNotice');

    sisaText.textContent = `Rp ${new Intl.NumberFormat('id-ID').format(sisa)}`;
    inputBayar.value = sisa > 0 ? sisa : 0;

    if (berhakBayarNanti) {
        hakNotice.classList.remove('hidden');
    } else {
        hakNotice.classList.add('hidden');
    }

    document.getElementById('modalDiterima').classList.remove('hidden');
}

function closeDiterimaModal() {
    document.getElementById('modalDiterima').classList.add('hidden');
}

function openGagalModal(itemId, noNota, nama) {
    document.getElementById('gagalNota').textContent = `${noNota} (${nama})`;
    document.getElementById('formGagal').action = `/pengantar/tugas/item/${itemId}/status`;
    document.getElementById('modalGagal').classList.remove('hidden');
}

function closeGagalModal() {
    document.getElementById('modalGagal').classList.add('hidden');
}

function openJadwalModal(itemId, noNota, jumlahGagal) {
    document.getElementById('jadwalNota').textContent = noNota;
    document.getElementById('formJadwal').action = `/pengantar/tugas/item/${itemId}/jadwal-ulang`;

    const warn = document.getElementById('warningJadwal');
    if (jumlahGagal >= 3) {
        warn.classList.remove('hidden');
    } else {
        warn.classList.add('hidden');
    }

    document.getElementById('modalJadwal').classList.remove('hidden');
}

function closeJadwalModal() {
    document.getElementById('modalJadwal').classList.add('hidden');
}
</script>
@endsection
