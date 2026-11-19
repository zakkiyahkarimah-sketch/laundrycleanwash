@extends('layouts.admin')

@section('title', 'Ringkasan Usaha')

@section('content')
<div class="space-y-6">

    <!-- Header Section with Title for Test Assertions & Context -->
    <div class="bg-gradient-to-r from-[#2A344A] via-[#1E2538] to-[#111827] rounded-3xl p-6 text-white shadow-cozy border border-[#E8E1D5]/30 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 mb-1.5">
                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-indigo-500/30 text-indigo-200 border border-indigo-400/30">
                    EXECUTIVE OWNER DASHBOARD
                </span>
                <span class="text-xs text-indigo-300">•</span>
                <span class="text-xs text-indigo-300 font-medium">Bento Cozy Analytics</span>
            </div>
            <h3 class="text-2xl sm:text-3xl font-black font-serif-title tracking-wide text-white">
                Ringkasan Finansial dan Operasional Usaha
            </h3>
            <p class="text-slate-300 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
                Laporan uang masuk riil, piutang pelanggan, klaim kompensasi kerusakan, dan kontribusi omset per layanan laundry CleanWash.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
            <div class="px-4 py-2.5 rounded-2xl bg-white/10 backdrop-blur-md text-white text-xs font-bold border border-white/15">
                📅 {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </div>

    <!-- BENTO GRID (Sesuai Referensi Gambar Animal Crossing / Cozy Dashboard) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- CARD 1: ÖVERSIKT (Ringkasan Skor & Kalender Mini) -->
        <div class="bg-card-cozy border border-cozy rounded-3xl p-5 shadow-cozy flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-3 border-b border-cozy">
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-700 text-base">🍃</span>
                        <h4 class="font-serif-title font-bold text-slate-800 text-base">Översikt (Ringkasan)</h4>
                    </div>
                    <span class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider">Harian</span>
                </div>

                <!-- Rating / Skor Layanan -->
                <div class="mt-4 flex items-center justify-between bg-[#F8F5EE] p-3 rounded-2xl border border-[#E8E1D5]">
                    <div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Skor Efisiensi</span>
                        <div class="flex items-center space-x-1 mt-0.5">
                            <span class="text-amber-500 text-sm">★★★★☆</span>
                            <span class="text-xs font-black text-slate-800 ml-1">4.9</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total Nota</span>
                        <p class="text-sm font-black text-indigo-700 leading-none mt-1">
                            {{ array_sum($statusCounts) }} Nota
                        </p>
                    </div>
                </div>

                <!-- Mini Calendar (Persis Tampilan Kalender pada Gambar) -->
                <div class="mt-4 p-3 bg-white rounded-2xl border border-cozy">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-700 mb-2">
                        <span>&lsaquo;</span>
                        <span class="font-serif-title text-indigo-900">{{ now()->translatedFormat('F Y') }}</span>
                        <span>&rsaquo;</span>
                    </div>
                    <!-- Calendar Day Labels -->
                    <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-extrabold text-slate-400 mb-1">
                        <span>M</span><span>T</span><span>O</span><span>T</span><span>F</span><span>L</span><span>S</span>
                    </div>
                    <!-- Calendar Dates Mock/Dynamic -->
                    <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-medium text-slate-600">
                        <span class="text-slate-300">28</span><span class="text-slate-300">29</span><span class="text-slate-300">30</span>
                        <span>1</span><span>2</span><span>3</span><span>4</span>
                        <span>5</span><span>6</span><span>7</span><span>8</span><span>9</span><span>10</span><span>11</span>
                        <span>12</span><span>13</span><span>14</span><span>15</span><span>16</span><span>17</span><span>18</span>
                        <!-- Highlight Today -->
                        <span class="w-6 h-6 mx-auto rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-[10px] shadow-sm">
                            {{ now()->day }}
                        </span>
                        <span>20</span><span>21</span><span>22</span><span>23</span><span>24</span><span>25</span>
                        <span>26</span><span>27</span><span>28</span><span>29</span><span>30</span><span>31</span><span class="text-slate-300">1</span>
                    </div>
                </div>
            </div>

            <!-- Mini Footnote: Musik / Catatan Hari Ini -->
            <div class="mt-4 pt-3 border-t border-cozy flex items-center justify-between text-[11px] text-slate-500">
                <div class="flex items-center space-x-2">
                    <span class="text-base">🧺</span>
                    <span class="text-[10px] font-medium">Penutupan kas kasir pkl 21:00 WIB</span>
                </div>
                <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">Aktif</span>
            </div>
        </div>

        <!-- CARD 2: UPPGIFTER (Target & Tugas Operasional dengan Progress Bars) -->
        <div class="bg-card-cozy border border-cozy rounded-3xl p-5 shadow-cozy flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-3 border-b border-cozy">
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-700 text-base">🍃</span>
                        <h4 class="font-serif-title font-bold text-slate-800 text-base">Uppgifter (Target & Metrik)</h4>
                    </div>
                    <span class="text-[11px] text-indigo-600 hover:text-indigo-800 font-bold cursor-pointer">Lihat Detail</span>
                </div>

                <!-- List of Tasks with Progress Bars (Persis Gambar) -->
                <div class="mt-4 space-y-4">

                    <!-- Metrik 1: Uang Masuk (Kas Riil) -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700 flex items-center">
                                <span class="mr-1.5 text-emerald-600">💵</span> Uang Masuk (Kas Riil)
                            </span>
                            <span class="font-black text-emerald-700">Rp {{ number_format($totalUangMasuk, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-[#EAE4D8] h-2 rounded-full overflow-hidden">
                            <div class="bg-emerald-600 h-2 rounded-full transition-all duration-500" style="width: {{ $totalUangMasuk > 0 ? '75%' : '10%' }}"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400">
                            <span>Bulan ini: Rp {{ number_format($uangMasukBulanIni, 0, ',', '.') }}</span>
                            <span class="font-semibold text-emerald-600">Kas Terverifikasi</span>
                        </div>
                    </div>

                    <!-- Metrik 2: Piutang Usaha -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700 flex items-center">
                                <span class="mr-1.5 text-amber-500">⏳</span> Piutang Usaha
                            </span>
                            <span class="font-black {{ $totalPiutang > 0 ? 'text-amber-600' : 'text-slate-700' }}">
                                Rp {{ number_format($totalPiutang, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="w-full bg-[#EAE4D8] h-2 rounded-full overflow-hidden">
                            <div class="bg-amber-500 h-2 rounded-full transition-all duration-500" style="width: {{ $totalPiutang > 0 ? '45%' : '5%' }}"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400">
                            <span>Termasuk tagihan tertunda ambil</span>
                            <span class="font-semibold text-amber-600">Perlu Penagihan</span>
                        </div>
                    </div>

                    <!-- Metrik 3: Klaim Kerusakan / Hilang -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700 flex items-center">
                                <span class="mr-1.5 text-rose-500">⚠️</span> Klaim Kerusakan ({{ $totalInsiden }} Kasus)
                            </span>
                            <span class="font-black text-rose-600">Rp {{ number_format($totalKompensasi, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-[#EAE4D8] h-2 rounded-full overflow-hidden">
                            <div class="bg-rose-500 h-2 rounded-full transition-all duration-500" style="width: {{ $totalInsiden > 0 ? '30%' : '5%' }}"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400">
                            <span>Total kompensasi tagihan</span>
                            <span class="font-semibold text-rose-600">Diproses Produksi</span>
                        </div>
                    </div>

                    <!-- Metrik 4: Cucian Dalam Proses -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700 flex items-center">
                                <span class="mr-1.5 text-indigo-500">🔄</span> Cucian Dalam Proses
                            </span>
                            <span class="font-black text-indigo-700">
                                {{ $statusCounts['Diterima'] + $statusCounts['Dicuci'] + $statusCounts['Dikeringkan'] + $statusCounts['Disetrika'] }} Nota
                            </span>
                        </div>
                        <div class="w-full bg-[#EAE4D8] h-2 rounded-full overflow-hidden">
                            <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: 60%"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-slate-400">
                            <span>Siap Diambil/Antar: <strong class="text-emerald-700 font-bold">{{ $statusCounts['Selesai'] }} Nota</strong></span>
                            <span class="font-semibold text-indigo-600">Operasional Berjalan</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-cozy text-center">
                <span class="text-[11px] font-bold text-indigo-600 hover:underline cursor-pointer">Perbarui Sasaran Harian &rarr;</span>
            </div>
        </div>

        <!-- CARD 3: SENASTE BILDEN (Sorotan Fasilitas Operasional) -->
        <div class="bg-card-cozy border border-cozy rounded-3xl p-5 shadow-cozy flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-3 border-b border-cozy">
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-700 text-base">🍃</span>
                        <h4 class="font-serif-title font-bold text-slate-800 text-base">Senaste bilden (Sorotan)</h4>
                    </div>
                    <span class="text-[11px] text-slate-400 cursor-pointer">Galeri</span>
                </div>

                <!-- Showcase Frame (Persis Gambar Scenic Snapshot) -->
                <div class="mt-4 relative rounded-2xl overflow-hidden border border-cozy shadow-sm group">
                    <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=800&q=80"
                         alt="CleanWash Modern Laundromat"
                         class="w-full h-44 object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-3 left-3 right-3 text-white">
                        <span class="text-[9px] font-bold uppercase tracking-wider bg-emerald-500/80 px-2 py-0.5 rounded-full">
                            Higienis & Siap
                        </span>
                        <p class="text-xs font-bold mt-1 text-white leading-tight">
                            Mesin Cuci Komersial & Ruang Setrika
                        </p>
                    </div>
                </div>

                <div class="mt-3 text-[11px] text-slate-500 space-y-0.5">
                    <p class="font-semibold text-slate-700">Workshop Produksi Utama ✨</p>
                    <p class="text-[10px] text-slate-400">{{ now()->translatedFormat('d F Y') }} • Kondisi prima</p>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-cozy flex items-center justify-between text-[11px]">
                <span class="text-slate-500 text-[10px]">Pemisahan 1 Mesin 1 Pelanggan</span>
                <span class="text-emerald-700 font-bold text-[10px]">100% Higienis</span>
            </div>
        </div>

        <!-- CARD 4: SAMLINGAR (Koleksi Layanan & Kontribusi Omset) -->
        <div class="bg-card-cozy border border-cozy rounded-3xl p-5 shadow-cozy flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-3 border-b border-cozy">
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-700 text-base">🍃</span>
                        <h4 class="font-serif-title font-bold text-slate-800 text-base">Samlingar (Katalog Layanan)</h4>
                    </div>
                    <a href="{{ route('admin.layanan.index') }}" class="text-[11px] text-indigo-600 font-bold hover:underline">
                        Kelola
                    </a>
                </div>

                <!-- 5 Category Icons Row (Persis Gambar Ikan, Serangga, Kerang, Lukisan, DIY) -->
                <div class="mt-4 grid grid-cols-4 gap-2 text-center">
                    @forelse($layananStats->take(4) as $layanan)
                        <div class="p-2.5 rounded-2xl bg-[#F8F5EE] border border-[#E8E1D5] hover:bg-white transition shadow-sm">
                            <div class="text-xl mb-1">
                                @if(str_contains(strtolower($layanan['nama']), 'kilo'))
                                    👕
                                @elseif(str_contains(strtolower($layanan['nama']), 'bed'))
                                    🛏️
                                @elseif(str_contains(strtolower($layanan['nama']), 'setrika'))
                                    👔
                                @else
                                    ✨
                                @endif
                            </div>
                            <p class="text-[10px] font-bold text-slate-700 truncate">{{ $layanan['nama'] }}</p>
                            <span class="text-[9px] text-slate-500 font-semibold block mt-0.5">{{ $layanan['total_transaksi'] }} Nota</span>
                            <span class="text-[9px] font-black text-indigo-700 block mt-0.5">
                                Rp {{ number_format($layanan['total_nilai'] / 1000, 0) }}k
                            </span>
                        </div>
                    @empty
                        <div class="col-span-4 py-4 text-center text-xs text-slate-400">
                            Belum ada transaksi layanan
                        </div>
                    @endforelse
                </div>

                <!-- Active Goal / Target Card (Persis Gambar Mål: Fånga alla fiskar) -->
                <div class="mt-4 p-3 rounded-2xl bg-[#F8F5EE] border border-cozy">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-700 mb-1">
                        <span class="flex items-center">
                            <span class="mr-1.5 text-base">🎯</span>
                            Target Omset Bulanan
                        </span>
                        <span class="text-[10px] font-extrabold text-indigo-700">Rp 10.000.000</span>
                    </div>
                    <div class="w-full bg-[#EAE4D8] h-2 rounded-full overflow-hidden mt-1.5">
                        <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ min(100, max(15, ($totalUangMasuk / 10000000) * 100)) }}%"></div>
                    </div>
                    <span class="text-[10px] text-slate-400 block mt-1">Kemajuan tercapai sesuai target kuartal ini!</span>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-cozy text-center text-[11px]">
                <a href="{{ route('admin.layanan.index') }}" class="font-bold text-indigo-600 hover:underline">
                    Atur Tarif & Tahapan Layanan &rarr;
                </a>
            </div>
        </div>

        <!-- CARD 5: MIN Ö (Peta Pipa Alur Operasional Cucian) -->
        <div class="bg-card-cozy border border-cozy rounded-3xl p-5 shadow-cozy flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-3 border-b border-cozy">
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-700 text-base">🍃</span>
                        <h4 class="font-serif-title font-bold text-slate-800 text-base">Min ö (Pipa Alur Status)</h4>
                    </div>
                    <a href="{{ route('kasir.transaksi.index') }}" class="text-[11px] text-indigo-600 font-bold hover:underline">
                        Buka Nota
                    </a>
                </div>

                <!-- Pipeline Status Cards Visual (Mirip Peta Pulau di Gambar) -->
                <div class="mt-4 p-3 rounded-2xl bg-[#F8F5EE] border border-cozy space-y-2">
                    <div class="grid grid-cols-3 gap-2">
                        <div class="p-2 bg-white rounded-xl border border-cozy text-center">
                            <span class="text-[9px] font-extrabold text-blue-600 uppercase">1. Diterima</span>
                            <p class="text-sm font-black text-slate-800 mt-0.5">{{ $statusCounts['Diterima'] }}</p>
                        </div>
                        <div class="p-2 bg-white rounded-xl border border-cozy text-center">
                            <span class="text-[9px] font-extrabold text-cyan-600 uppercase">2. Dicuci</span>
                            <p class="text-sm font-black text-slate-800 mt-0.5">{{ $statusCounts['Dicuci'] }}</p>
                        </div>
                        <div class="p-2 bg-white rounded-xl border border-cozy text-center">
                            <span class="text-[9px] font-extrabold text-amber-600 uppercase">3. Dikeringkan</span>
                            <p class="text-sm font-black text-slate-800 mt-0.5">{{ $statusCounts['Dikeringkan'] }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="p-2 bg-white rounded-xl border border-cozy text-center">
                            <span class="text-[9px] font-extrabold text-purple-600 uppercase">4. Disetrika</span>
                            <p class="text-sm font-black text-slate-800 mt-0.5">{{ $statusCounts['Disetrika'] }}</p>
                        </div>
                        <div class="p-2 bg-white rounded-xl border border-cozy text-center">
                            <span class="text-[9px] font-extrabold text-emerald-600 uppercase">5. Selesai</span>
                            <p class="text-sm font-black text-emerald-700 mt-0.5">{{ $statusCounts['Selesai'] }}</p>
                        </div>
                        <div class="p-2 bg-white rounded-xl border border-cozy text-center">
                            <span class="text-[9px] font-extrabold text-slate-600 uppercase">6. Diambil</span>
                            <p class="text-sm font-black text-slate-700 mt-0.5">{{ $statusCounts['Sudah Diambil'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-3 flex items-center justify-between text-[11px] px-1 text-slate-500">
                    <span>Total Dibatalkan: <strong class="text-rose-600">{{ $statusCounts['Dibatalkan'] }}</strong></span>
                    <span class="text-emerald-700 font-semibold">Terkontrol</span>
                </div>
            </div>

            <!-- Pill Button (Persis Tombol Visa Karta di Gambar) -->
            <div class="mt-4 pt-3 border-t border-cozy text-center">
                <a href="{{ route('kasir.transaksi.index') }}"
                   class="inline-flex items-center justify-center px-6 py-2 rounded-full bg-[#3B4D3C] hover:bg-[#2F3E30] text-white text-xs font-bold transition shadow-sm">
                    Lihat Peta Antrean 🍃
                </a>
            </div>
        </div>

        <!-- CARD 6: INVÅNARE (Tim Staf Operasional CleanWash Bertugas) -->
        <div class="bg-card-cozy border border-cozy rounded-3xl p-5 shadow-cozy flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center justify-between pb-3 border-b border-cozy">
                    <div class="flex items-center space-x-2">
                        <span class="text-emerald-700 text-base">🍃</span>
                        <h4 class="font-serif-title font-bold text-slate-800 text-base">Invånare (Staf Bertugas)</h4>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-[11px] text-indigo-600 font-bold hover:underline">
                        Kelola
                    </a>
                </div>

                <!-- 4 Staff Circular Avatars (Persis Gambar Beau, Fauna, Merengue, Marshal) -->
                <div class="mt-4 grid grid-cols-4 gap-2 text-center">
                    <!-- 1. Admin -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-indigo-600 to-indigo-800 text-white flex items-center justify-center font-bold text-sm shadow-md border-2 border-white">
                            👑
                        </div>
                        <p class="text-[11px] font-bold text-slate-800 mt-1.5 leading-tight">Admin</p>
                        <span class="text-[9px] text-indigo-600 font-semibold">Pemilik</span>
                    </div>

                    <!-- 2. Kasir -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-emerald-600 to-emerald-800 text-white flex items-center justify-center font-bold text-sm shadow-md border-2 border-white">
                            💵
                        </div>
                        <p class="text-[11px] font-bold text-slate-800 mt-1.5 leading-tight">Ahmad</p>
                        <span class="text-[9px] text-emerald-600 font-semibold">Kasir</span>
                    </div>

                    <!-- 3. Produksi -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-amber-600 to-amber-800 text-white flex items-center justify-center font-bold text-sm shadow-md border-2 border-white">
                            ⚙️
                        </div>
                        <p class="text-[11px] font-bold text-slate-800 mt-1.5 leading-tight">Bambang</p>
                        <span class="text-[9px] text-amber-600 font-semibold">Produksi</span>
                    </div>

                    <!-- 4. Pengantar -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-sky-600 to-sky-800 text-white flex items-center justify-center font-bold text-sm shadow-md border-2 border-white">
                            🚚
                        </div>
                        <p class="text-[11px] font-bold text-slate-800 mt-1.5 leading-tight">Doni</p>
                        <span class="text-[9px] text-sky-600 font-semibold">Kurir</span>
                    </div>
                </div>

                <div class="mt-4 p-2.5 rounded-2xl bg-[#F8F5EE] border border-cozy text-[11px] text-slate-600 flex items-center justify-between">
                    <span>Status Tim: <strong>4 Staf Aktif</strong></span>
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                </div>
            </div>

            <!-- Pill Button: Kelola Akun Staf (Persis Tombol Bjud in fler invånare di Gambar) -->
            <div class="mt-4 pt-3 border-t border-cozy text-center">
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center justify-center w-full px-4 py-2 rounded-full bg-[#3B4D3C] hover:bg-[#2F3E30] text-white text-xs font-bold transition shadow-sm">
                    Buka Akun Pengguna 🍃
                </a>
            </div>
        </div>

    </div>

    <!-- BOTTOM WIDE CARD: ANTECKNINGAR (Catatan, Ide, & Voucher Memo) -->
    <div class="bg-card-cozy border border-cozy rounded-3xl p-6 shadow-cozy">
        <div class="flex items-center space-x-2 pb-3 border-b border-cozy mb-4">
            <span class="text-emerald-700 text-base">🍃</span>
            <h4 class="font-serif-title font-bold text-slate-800 text-base">Anteckningar (Catatan Operasional & Pengumuman)</h4>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Memo 1: Ide Operasional -->
            <div class="p-4 rounded-2xl bg-[#F8F5EE] border border-cozy">
                <h5 class="font-bold text-xs text-slate-800 flex items-center mb-1">
                    <span class="mr-1.5 text-base">💡</span> Catatan Arus Kas & Piutang
                </h5>
                <ul class="text-[11px] text-slate-600 space-y-1 list-disc list-inside">
                    <li>Total piutang teridentifikasi sebesar Rp {{ number_format($totalPiutang, 0, ',', '.') }}.</li>
                    <li>Utamakan penagihan pada pelanggan yang mengambil pakaian hari ini.</li>
                    <li>Rekonsiliasi uang kas fisik kasir pkl 21:00 WIB.</li>
                </ul>
            </div>

            <!-- Memo 2: Rencana Upgrade & Kapasitas -->
            <div class="p-4 rounded-2xl bg-[#F8F5EE] border border-cozy">
                <h5 class="font-bold text-xs text-slate-800 flex items-center mb-1">
                    <span class="mr-1.5 text-base">🧺</span> Kapasitas Mesin & Deterjen
                </h5>
                <p class="text-[11px] text-slate-600 leading-relaxed">
                    Stok deterjen cair ramah serat masih aman untuk 250 transaksi berikutnya. Jadwal perawatan berkala mesin pengering pada hari Minggu pagi.
                </p>
            </div>

            <!-- Memo 3: Promo & Voucher -->
            <div class="p-4 rounded-2xl bg-[#F8F5EE] border border-cozy">
                <h5 class="font-bold text-xs text-slate-800 flex items-center mb-1">
                    <span class="mr-1.5 text-base">🎟️</span> Voucher & Program Loyalitas
                </h5>
                <p class="text-[11px] text-slate-600 leading-relaxed">
                    Voucher diskon aktif dapat dikelola via menu <a href="{{ route('admin.vouchers.index') }}" class="text-indigo-600 font-bold underline">Kelola Voucher</a>. Pastikan kode promo tidak duplikat dan belum kedaluwarsa.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
