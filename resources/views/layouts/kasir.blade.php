<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kasir') - CleanWash Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif-title { font-family: 'Playfair Display', serif; }
        .bg-cozy-linen { background-color: #F5F0E8; }
        .bg-card-cozy { background-color: #FDFCFA; }
        .border-cozy { border-color: #E8E1D5; }
        .shadow-cozy { box-shadow: 0 4px 20px -2px rgba(45, 35, 20, 0.05); }
    </style>
</head>
<body class="bg-cozy-linen text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR KASIR (Bento Cozy Style - Deep Emerald & Sage Green) -->
    <aside class="w-64 bg-[#113322] text-slate-200 flex flex-col flex-shrink-0 z-20 shadow-2xl no-print border-r border-[#1D4A33]/50">
        <!-- Top Board Badge (Mirip Wooden Board di Gambar Referensi) -->
        <div class="p-4 pt-5">
            <div class="relative bg-gradient-to-b from-[#1E4A33] to-[#113322] border-2 border-[#2D6647]/60 rounded-2xl p-3 text-center shadow-md">
                <!-- Rivet / Nail Dots -->
                <div class="absolute top-1.5 left-2 w-1.5 h-1.5 rounded-full bg-[#A7F3D0]/50 border border-black/30"></div>
                <div class="absolute top-1.5 right-2 w-1.5 h-1.5 rounded-full bg-[#A7F3D0]/50 border border-black/30"></div>
                <div class="absolute bottom-1.5 left-2 w-1.5 h-1.5 rounded-full bg-[#A7F3D0]/50 border border-black/30"></div>
                <div class="absolute bottom-1.5 right-2 w-1.5 h-1.5 rounded-full bg-[#A7F3D0]/50 border border-black/30"></div>

                <span class="text-[9px] uppercase tracking-widest text-emerald-300 font-bold block mb-0.5">Welcome to</span>
                <h1 class="text-lg font-black tracking-wide text-white leading-tight font-serif-title">CleanWash</h1>
                <span class="text-[10px] px-2 py-0.5 bg-emerald-500/20 text-emerald-300 rounded-full font-semibold border border-emerald-400/20 inline-block mt-1">
                    Front Desk & Kasir
                </span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-3 py-2 space-y-1.5 overflow-y-auto text-xs">
            <div class="px-3 pt-1 pb-1 text-[10px] font-extrabold text-emerald-300 uppercase tracking-widest">Layanan Kasir</div>

            <!-- Buat Transaksi Baru -->
            <a href="{{ route('kasir.transaksi.create') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('kasir.transaksi.create') ? 'bg-[#FDFCFA] text-[#113322] font-bold shadow-md' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('kasir.transaksi.create') ? 'text-emerald-600' : 'text-emerald-300' }}">➕</span>
                <span>Transaksi Baru</span>
            </a>

            <!-- Daftar Transaksi -->
            <a href="{{ route('kasir.transaksi.index') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('kasir.transaksi.index') || request()->routeIs('kasir.transaksi.show') ? 'bg-[#FDFCFA] text-[#113322] font-bold shadow-md' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('kasir.transaksi.index') ? 'text-emerald-600' : 'text-emerald-300' }}">📋</span>
                <span>Daftar Transaksi</span>
            </a>

            <!-- Data Pelanggan -->
            <a href="{{ route('kasir.pelanggan.index') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('kasir.pelanggan.*') ? 'bg-[#FDFCFA] text-[#113322] font-bold shadow-md' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('kasir.pelanggan.*') ? 'text-emerald-600' : 'text-emerald-300' }}">👥</span>
                <span>Data Pelanggan</span>
            </a>
        </nav>

        <!-- Bottom Widget: Mascot & Tips Hari Ini -->
        <div class="p-3.5 pt-1">
            <div class="bg-[#194730]/80 border border-[#2D6647]/50 rounded-2xl p-3 text-[11px] text-emerald-100 relative shadow-sm">
                <div class="flex items-center space-x-2 mb-1.5">
                    <span class="w-6 h-6 rounded-full bg-emerald-500/30 flex items-center justify-center text-xs">💡</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-300">Tips Kasir</span>
                </div>
                <p class="text-[10px] text-emerald-200 leading-relaxed">
                    Pastikan berat dan jumlah pakaian dicatat bersama pelanggan sebelum cetak nota!
                </p>
            </div>

            <!-- Profile & Logout Bar -->
            <div class="mt-2.5 pt-2.5 border-t border-emerald-800/60 flex items-center justify-between">
                <div class="flex items-center space-x-2 overflow-hidden">
                    <div class="w-7 h-7 rounded-full bg-emerald-600 flex items-center justify-center font-bold text-white text-xs shadow-sm">
                        {{ substr(Auth::user()->nama ?? 'K', 0, 1) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate leading-none">{{ Auth::user()->nama ?? 'Kasir' }}</p>
                        <span class="text-[9px] text-emerald-300">Staf Kasir</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="p-1.5 rounded-xl text-emerald-300 hover:text-rose-400 hover:bg-white/10 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col h-full overflow-hidden bg-cozy-linen">

        <!-- SCENIC PANORAMIC HEADER KASIR (Deep Emerald Gradient) -->
        <header class="bg-gradient-to-r from-[#113322] via-[#1A4530] to-[#255C41] text-white px-8 py-5 border-b border-[#E8E1D5] shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 no-print relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

            <div class="relative z-10 flex items-center space-x-4">
                <span class="w-10 h-10 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-xl shadow-inner">
                    ✨
                </span>
                <div>
                    <div class="flex items-center space-x-2 mb-0.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-300">
                            @yield('page_title', 'Layanan Kasir & Pembayaran')
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black font-serif-title text-white tracking-wide leading-tight">
                        Selamat Bertugas, {{ Auth::user()->nama ?? 'Kasir' }}!
                    </h2>
                    <p class="text-xs text-emerald-200 mt-0.5">
                        Penerimaan cucian baru, pembayaran kas, dan serah pakaian bersih 🧺
                    </p>
                </div>
            </div>

            <!-- Right Info Pills -->
            <div class="relative z-10 flex flex-wrap items-center gap-2 text-xs font-semibold">
                <div class="flex items-center px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-slate-200">
                    <span class="mr-1.5">📅</span>
                    <span>{{ now()->translatedFormat('d M Y') }}</span>
                </div>
                <div class="flex items-center px-3.5 py-1.5 rounded-full bg-emerald-400/20 backdrop-blur-md border border-emerald-300/30 text-emerald-200">
                    <span class="mr-1.5">☀️</span>
                    <span>Front Desk Kasir</span>
                </div>
                <div class="flex items-center px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-slate-200">
                    <span class="mr-1.5">🕒</span>
                    <span>{{ now()->format('H:i') }} WIB</span>
                </div>
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-emerald-400 to-teal-300 p-0.5 shadow-md">
                    <div class="w-full h-full rounded-full bg-[#113322] flex items-center justify-center text-xs font-bold text-white">
                        💵
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Body Content -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-2">
                        <span class="text-base">✅</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center justify-between shadow-sm">
                    <div class="flex items-center space-x-2">
                        <span class="text-base">⚠️</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
