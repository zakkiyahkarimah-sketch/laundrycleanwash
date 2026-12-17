<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanWash EXPRESS - Fast and Clean Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-bg {
            background-image: linear-gradient(to right, rgba(15, 23, 42, 0.85) 0%, rgba(30, 58, 138, 0.70) 50%, rgba(15, 23, 42, 0.85) 100%),
                              url('https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=2000&q=80');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased font-sans">

    <!-- 1. TOP HEADER BAR -->
    <div class="border-b border-slate-100 bg-white text-xs text-slate-500 py-2.5 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-2">
            <div class="text-[11px] font-semibold text-slate-500">
                Layanan Pelanggan CleanWash EXPRESS
            </div>

            <!-- Contacts Right -->
            <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-6 text-[11px] font-medium">
                <span class="flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Sen - Sab 08:00 - 21:00
                </span>
                <span class="flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    info@cleanwash.express
                </span>
                <span class="flex items-center font-bold text-slate-700">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    (031) 555-CLEAN
                </span>
            </div>
        </div>
    </div>

    <!-- 2. MAIN NAVBAR (Seperti pada Gambar: EXPRESS Fast and Clean + Menu + Get Started Pill) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md shadow-xs border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex flex-col">
                <span class="text-2xl font-black tracking-wider text-slate-950 leading-none">EXPRESS</span>
                <span class="text-[8px] font-bold text-slate-400 tracking-[0.25em] uppercase mt-0.5">FAST AND CLEAN</span>
            </a>

            <!-- Nav Links Center -->
            <nav class="hidden md:flex items-center space-x-8 text-xs font-bold tracking-wider uppercase text-slate-600">
                <a href="#home" class="text-sky-600 hover:text-sky-700 transition">HOME</a>
                <a href="#process" class="hover:text-sky-600 transition">PROCESS</a>
                <a href="#about" class="hover:text-sky-600 transition">ABOUT US</a>
                <a href="#services" class="hover:text-sky-600 transition">SERVICES</a>
                <a href="#lacak" class="text-indigo-600 font-extrabold hover:text-indigo-800 transition flex items-center">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                    LACAK NOTA
                </a>
                <a href="#contact" class="hover:text-sky-600 transition">CONTACT</a>
            </nav>

            <!-- CTA Button Right (Pelanggan) -->
            <div class="flex items-center">
                <a href="#pesan" class="px-6 py-2.5 rounded-full bg-sky-500 hover:bg-sky-600 text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-sky-500/25 transition">
                    PESAN LAYANAN
                </a>
            </div>
        </div>
    </header>

    <!-- 3. HERO SECTION (Persis Desain Gambar: Timeless care for [every thread!] + 5 Floating Cards) -->
    <section id="home" class="relative hero-bg text-white pt-24 pb-36 px-4 sm:px-8 overflow-hidden">
        <div class="max-w-7xl mx-auto text-center relative z-10">
            <!-- Big Hero Title with Pill Highlight -->
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-tight max-w-4xl mx-auto drop-shadow-md">
                Timeless care for<br>
                <span class="border-2 border-white/90 rounded-full px-6 py-1 inline-block mt-2 font-bold backdrop-blur-xs">every thread!</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-200 mt-6 max-w-2xl mx-auto font-normal leading-relaxed drop-shadow">
                Pencucian profesional berstandar modern dengan perawatan presisi untuk setiap helai kain Anda. Bersih higienis, lembut tahan lama, dan wangi segar sepanjang hari.
            </p>

            <!-- Buttons -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="#pesan" class="px-8 py-3 rounded-full bg-white hover:bg-slate-100 text-sky-700 font-extrabold text-xs uppercase tracking-wider shadow-lg transition">
                    PESAN SEKARANG (PELANGGAN)
                </a>
                <a href="#lacak" class="px-8 py-3 rounded-full bg-sky-500/30 hover:bg-sky-500/40 text-white border border-white/30 font-extrabold text-xs uppercase tracking-wider backdrop-blur-sm transition">
                    LACAK STATUS NOTA
                </a>
            </div>
        </div>
    </section>

    <!-- 4. FLOATING 5 CARDS ROW (Overlapping Hero, Persis Gambar) -->
    <div class="max-w-6xl mx-auto px-4 -mt-20 relative z-20">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
            <!-- Card 1: Advanced Fresh -->
            <div class="bg-white rounded-2xl p-5 shadow-xl border border-slate-100 text-center flex flex-col items-center justify-center hover:-translate-y-1 transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
                <h4 class="font-bold text-slate-800 text-xs sm:text-sm">Advanced Fresh</h4>
                <p class="text-[10px] text-slate-400 mt-1">Deterjen wangi higienis</p>
            </div>

            <!-- Card 2: Professional Touch -->
            <div class="bg-white rounded-2xl p-5 shadow-xl border border-slate-100 text-center flex flex-col items-center justify-center hover:-translate-y-1 transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h4 class="font-bold text-slate-800 text-xs sm:text-sm">Professional Touch</h4>
                <p class="text-[10px] text-slate-400 mt-1">Ditangani staf terlatih</p>
            </div>

            <!-- Card 3: Customized Options -->
            <div class="bg-white rounded-2xl p-5 shadow-xl border border-slate-100 text-center flex flex-col items-center justify-center hover:-translate-y-1 transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>
                </div>
                <h4 class="font-bold text-slate-800 text-xs sm:text-sm">Customized Options</h4>
                <p class="text-[10px] text-slate-400 mt-1">Reguler & Express kilat</p>
            </div>

            <!-- Card 4: Superior Clean -->
            <div class="bg-white rounded-2xl p-5 shadow-xl border border-slate-100 text-center flex flex-col items-center justify-center hover:-translate-y-1 transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/></svg>
                </div>
                <h4 class="font-bold text-slate-800 text-xs sm:text-sm">Superior Clean</h4>
                <p class="text-[10px] text-slate-400 mt-1">Bebas kuman & tungau</p>
            </div>

            <!-- Card 5: Exceptional Quality -->
            <div class="bg-white rounded-2xl p-5 shadow-xl border border-slate-100 text-center flex flex-col items-center justify-center hover:-translate-y-1 transition duration-200">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                </div>
                <h4 class="font-bold text-slate-800 text-xs sm:text-sm">Exceptional Quality</h4>
                <p class="text-[10px] text-slate-400 mt-1">Setrika uap rapi wangi</p>
            </div>
        </div>
    </div>

    <!-- 5. PROCESS SECTION (Persis Gambar: SUSTAINABLE LAUNDRY SOLUTIONS / Process Made Simple + 3 Cards) -->
    <section id="process" class="py-24 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">
                SUSTAINABLE LAUNDRY SOLUTIONS
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 tracking-tight">
                Process Made Simple
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-3">
                Layanan laundry profesional kami dirancang untuk kepraktisan Anda dengan 3 tahapan alur mutu terpercaya.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 01: Collect Garments -->
            <div class="group flex flex-col">
                <div class="relative rounded-3xl overflow-hidden shadow-lg h-72 bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=800&q=80"
                         alt="Collect Garments"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <!-- Number Badge Bottom Right -->
                    <div class="absolute bottom-4 right-4 w-12 h-12 rounded-2xl bg-white shadow-md text-sky-600 font-extrabold text-sm flex items-center justify-center">
                        01
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mt-5">Collect Garments</h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Serahkan pakaian di kasir outlet atau request penjemputan oleh kurir kami. Setiap pakaian diinspeksi awal dan dicatat dalam sistem nota digital.
                </p>
            </div>

            <!-- Card 02: Expert Cleaning -->
            <div class="group flex flex-col">
                <div class="relative rounded-3xl overflow-hidden shadow-lg h-72 bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1545173168-9f1947eebb7f?auto=format&fit=crop&w=800&q=80"
                         alt="Expert Cleaning"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <!-- Number Badge Bottom Right -->
                    <div class="absolute bottom-4 right-4 w-12 h-12 rounded-2xl bg-white shadow-md text-sky-600 font-extrabold text-sm flex items-center justify-center">
                        02
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mt-5">Expert Cleaning</h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Pencucian terpisah dengan deterjen anti-bakteri, pengeringan suhu optimal anti-kusut, serta penyetrikaan uap presisi oleh staf produksi berpengalaman.
                </p>
            </div>

            <!-- Card 03: Deliver Freshness -->
            <div class="group flex flex-col">
                <div class="relative rounded-3xl overflow-hidden shadow-lg h-72 bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=800&q=80"
                         alt="Deliver Freshness"
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <!-- Number Badge Bottom Right -->
                    <div class="absolute bottom-4 right-4 w-12 h-12 rounded-2xl bg-white shadow-md text-sky-600 font-extrabold text-sm flex items-center justify-center">
                        03
                    </div>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mt-5">Deliver Freshness</h3>
                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                    Pakaian bersih, wangi aromaterapi, dan rapi dipacking higienis. Siap diambil di outlet atau diantar langsung oleh armada kurir kami ke rumah Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- 6. FITUR LACAK STATUS PESANAN (PUBLIC ORDER TRACKING TANPA PERLU LOGIN) -->
    <section id="lacak" class="py-16 bg-slate-50 border-y border-slate-200 px-4 sm:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-8">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800 mb-2">
                    Lacak Cucian Mandiri
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Cek Status Pesanan Cucian Anda
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Cukup masukkan nomor nota transaksi Anda (contoh: <code class="font-mono text-sky-600 font-bold">CW-20261119-001</code>) untuk melihat progres pencucian langsung.
                </p>
            </div>

            <!-- Search Form -->
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-md border border-slate-200">
                <form action="{{ route('lacak') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <div class="relative flex-1">
                        <svg class="w-5 h-5 absolute left-3.5 top-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" name="nota" value="{{ request('nota') }}" required placeholder="Masukkan Nomor Nota (misal: CW-20261119-001)"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 text-sm font-mono font-bold uppercase focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                    <button type="submit" class="px-8 py-3 bg-sky-500 hover:bg-sky-600 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-sky-500/20 transition">
                        Lacak Sekarang
                    </button>
                </form>

                @if($searchPerformed)
                    @if($trackedTransaksi)
                        <!-- Hasil Pelacakan Pesanan -->
                        <div class="mt-8 pt-6 border-t border-slate-100 space-y-6">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-sky-50/60 p-4 rounded-xl border border-sky-100">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span class="font-mono font-black text-slate-900 text-base">{{ $trackedTransaksi->no_nota }}</span>
                                        @if($trackedTransaksi->tingkat_kecepatan === 'EXPRESS')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">⚡ EXPRESS</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Pelanggan: <strong class="text-slate-800">{{ $trackedTransaksi->pelanggan->nama }}</strong> • Layanan: <strong class="text-slate-800">{{ $trackedTransaksi->jenisLayanan->nama }}</strong>
                                    </p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                        @if($trackedTransaksi->status_transaksi === 'Selesai') bg-emerald-100 text-emerald-800
                                        @elseif($trackedTransaksi->status_transaksi === 'Sudah Diambil') bg-slate-100 text-slate-800
                                        @elseif($trackedTransaksi->status_transaksi === 'Dibatalkan') bg-rose-100 text-rose-800
                                        @else bg-sky-100 text-sky-800 animate-pulse
                                        @endif">
                                        Status: {{ $trackedTransaksi->status_transaksi }}
                                    </span>
                                </div>
                            </div>

                            <!-- Stepper Tahapan Live -->
                            @php
                                $allTahap = $trackedTransaksi->jenisLayanan->tahapLayanan()->orderBy('urutan')->get();
                                $currentTahap = $trackedTransaksi->currentTahap();
                            @endphp
                            <div class="space-y-2">
                                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Progres Tahapan Cucian</h4>
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <div class="px-3 py-1 rounded-lg {{ $trackedTransaksi->status_transaksi !== 'Diterima' ? 'bg-emerald-100 text-emerald-800 font-medium' : 'bg-blue-600 text-white font-bold' }}">
                                        1. Diterima Outlet
                                    </div>
                                    @foreach($allTahap as $st)
                                        <span class="text-slate-300">&rarr;</span>
                                        @php
                                            $isPassed = false;
                                            $isCurrent = false;
                                            if (in_array($trackedTransaksi->status_transaksi, ['Selesai', 'Sudah Diambil'])) {
                                                $isPassed = true;
                                            } elseif ($currentTahap && $currentTahap->id === $st->id) {
                                                $isCurrent = true;
                                            } elseif ($currentTahap && $currentTahap->urutan > $st->urutan) {
                                                $isPassed = true;
                                            }
                                        @endphp
                                        <div class="px-3 py-1 rounded-lg {{ $isPassed ? 'bg-emerald-100 text-emerald-800 font-medium' : ($isCurrent ? 'bg-sky-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400') }}">
                                            {{ $st->nama_tahap }}
                                        </div>
                                    @endforeach
                                    <span class="text-slate-300">&rarr;</span>
                                    <div class="px-3 py-1 rounded-lg {{ in_array($trackedTransaksi->status_transaksi, ['Selesai', 'Sudah Diambil']) ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-400' }}">
                                        Selesai Siap Ambil / Kirim
                                    </div>
                                </div>
                            </div>

                            <!-- Status Pengantaran jika ada -->
                            @if($trackedTransaksi->itemPengantaran)
                                <div class="p-3 bg-sky-50 rounded-xl border border-sky-200 text-xs flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                                        <span>Pengantaran: <strong>{{ $trackedTransaksi->itemPengantaran->status }}</strong></span>
                                    </div>
                                    <span class="text-slate-500">{{ $trackedTransaksi->pelanggan->alamat }}</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="mt-6 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 text-center">
                            Nomor nota <strong>"{{ request('nota') }}"</strong> tidak ditemukan. Pastikan nomor nota yang Anda masukkan benar sesuai struk transaksi.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </section>

    <!-- 7. SERVICES & PRICING SECTION -->
    <section id="services" class="py-24 px-4 sm:px-8 max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-slate-400">
                PILIHAN PAKET LAUNDRY
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 tracking-tight">
                Layanan & Tarif Terjangkau
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-3">
                Pilihan layanan lengkap kiloan dan satuan dengan penanganan profesional terstandarisasi.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $srv)
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm hover:shadow-md hover:border-sky-300 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 uppercase">
                                {{ $srv->metode_hitung === 'BERAT' ? 'Kiloan' : 'Satuan' }}
                            </span>
                            <span class="text-xs text-slate-400 font-semibold">{{ $srv->satuan }}</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $srv->nama }}</h3>
                        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                            {{ $srv->deskripsi ?: 'Perawatan pencucian bersih menyeluruh dengan aroma wangi segar tahan lama.' }}
                        </p>

                        <!-- Tarif Reguler vs Express -->
                        <div class="mt-6 pt-4 border-t border-slate-100 space-y-2">
                            @foreach($srv->tarifLayanan as $trf)
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-slate-700">
                                        {{ $trf->tingkat_kecepatan === 'EXPRESS' ? '⚡ Express' : 'Standar Reguler' }}
                                    </span>
                                    <span class="font-extrabold text-slate-900">
                                        Rp {{ number_format($trf->harga, 0, ',', '.') }} / {{ $srv->satuan }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <a href="#pesan"
                           onclick="pilihLayananPelanggan({{ $srv->id }})"
                           class="block w-full py-2.5 text-center rounded-xl bg-slate-50 hover:bg-sky-50 text-slate-700 hover:text-sky-700 font-bold text-xs transition">
                            Pesan Layanan &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 7B. FORM PEMESANAN MANDIRI PELANGGAN (Hanya Pilih Layanan, Nama, Nomor Handphone) -->
    <section id="pesan" class="py-16 bg-sky-50/70 border-t border-sky-100 px-4 sm:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800 mb-2">
                    Khusus Pelanggan (Tanpa Login)
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Pesan Layanan Laundry
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Cukup pilih layanan, masukkan nama lengkap, nomor handphone, dan alamat Anda.
                </p>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-md border border-slate-200">
                @if(session('success'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                        @foreach($errors->all() as $err)
                            <p>{{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('pesan') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="jenis_layanan_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Pilih Layanan
                        </label>
                        <select id="jenis_layanan_id" name="jenis_layanan_id" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm bg-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <option value="">-- Pilih Layanan Laundry --</option>
                            @foreach($services as $srv)
                                @php
                                    $tarifReg = $srv->tarifLayanan->firstWhere('tingkat_kecepatan', 'REGULER') ?? $srv->tarifLayanan->first();
                                @endphp
                                <option value="{{ $srv->id }}" {{ old('jenis_layanan_id') == $srv->id ? 'selected' : '' }}>
                                    {{ $srv->nama }}@if($tarifReg) — Rp {{ number_format($tarifReg->harga, 0, ',', '.') }}/{{ $srv->satuan }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="nama_pelanggan" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input id="nama_pelanggan" type="text" name="nama" value="{{ old('nama') }}" required
                               placeholder="Masukkan nama Anda"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="no_telepon_pelanggan" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nomor Handphone (WhatsApp)
                        </label>
                        <input id="no_telepon_pelanggan" type="tel" name="no_telepon" value="{{ old('no_telepon') }}" required
                               placeholder="Contoh: 081234567890"
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="alamat_pelanggan" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Alamat Lengkap
                        </label>
                        <textarea id="alamat_pelanggan" name="alamat" rows="2" required
                                  placeholder="Masukkan alamat lengkap untuk penjemputan / pengantaran"
                                  class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none">{{ old('alamat') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 bg-sky-500 hover:bg-sky-600 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-sky-500/20 transition">
                        Kirim Pesanan Sekarang
                    </button>
                </form>
            </div>
        </div>
    </section>

    <script>
        function pilihLayananPelanggan(id) {
            const select = document.getElementById('jenis_layanan_id');
            if (select) {
                select.value = id;
            }
        }
    </script>

    <!-- 8. ABOUT US & FEATURES SUMMARY -->
    <section id="about" class="py-20 bg-slate-900 text-white px-4 sm:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-sky-400">TENTANG KAMI</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-2 leading-tight">
                    Komitmen Kebersihan Higienis Tanpa Kompromi
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-4 leading-relaxed">
                    CleanWash EXPRESS hadir memberikan solusi laundry terpercaya dengan mesin cuci komersial berteknologi tinggi, deterjen ramah lingkungan yang aman untuk kulit sensitif, dan sistem tracking operasional transparan.
                </p>

                <div class="grid grid-cols-2 gap-6 mt-8">
                    <div>
                        <p class="text-3xl font-black text-sky-400">100%</p>
                        <p class="text-xs font-semibold text-slate-200 mt-1">Pemisahan Pakaian</p>
                        <p class="text-[11px] text-slate-400">Satu mesin satu pelanggan</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-sky-400">⚡ 24 Jam</p>
                        <p class="text-xs font-semibold text-slate-200 mt-1">Layanan Express</p>
                        <p class="text-[11px] text-slate-400">Cucian selesai tepat waktu</p>
                    </div>
                </div>
            </div>

            <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?auto=format&fit=crop&w=1000&q=80"
                     alt="Laundromat Machines"
                     class="w-full h-80 sm:h-96 object-cover">
            </div>
        </div>
    </section>

    <!-- 9. CONTACT & FOOTER -->
    <footer id="contact" class="bg-slate-950 text-slate-400 text-xs pt-16 pb-12 px-4 sm:px-8 border-t border-slate-900">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <!-- Brand -->
            <div class="space-y-3">
                <div class="flex flex-col">
                    <span class="text-2xl font-black tracking-wider text-white leading-none">EXPRESS</span>
                    <span class="text-[8px] font-bold text-sky-400 tracking-[0.25em] uppercase mt-0.5">FAST AND CLEAN</span>
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">
                    Layanan laundry kiloan & satuan modern dengan sistem operasional terintegrasi dan transparan.
                </p>
            </div>

            <!-- Quick Links -->
            <div class="space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Menu Cepat</h4>
                <ul class="space-y-1.5 text-[11px]">
                    <li><a href="#home" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="#process" class="hover:text-white transition">Alur Proses</a></li>
                    <li><a href="#services" class="hover:text-white transition">Layanan & Tarif</a></li>
                    <li><a href="#lacak" class="hover:text-white transition">Lacak Pesanan</a></li>
                </ul>
            </div>

            <!-- Jam Operasional -->
            <div class="space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Jam Operasional</h4>
                <p class="text-[11px]">Senin - Sabtu: 08:00 - 21:00 WIB</p>
                <p class="text-[11px]">Minggu: 09:00 - 18:00 WIB</p>
                <p class="text-[11px] text-sky-400">Buka setiap hari untuk kebutuhan Anda</p>
            </div>

            <!-- Hubungi Kami -->
            <div class="space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-white">Hubungi Kami</h4>
                <p class="text-[11px]">Telepon / WA: (031) 555-CLEAN</p>
                <p class="text-[11px]">Email: info@cleanwash.express</p>
                <a href="#pesan" class="inline-block mt-2 px-5 py-2 rounded-xl bg-sky-500 hover:bg-sky-600 text-white font-bold text-xs uppercase tracking-wider transition">
                    Pesan Sekarang &rarr;
                </a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto pt-6 border-t border-slate-900 text-center text-[11px] text-slate-600">
            &copy; {{ date('Y') }} CleanWash EXPRESS. Timeless care for every thread. All rights reserved.
        </div>
    </footer>

</body>
</html>
