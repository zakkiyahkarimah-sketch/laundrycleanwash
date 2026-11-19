<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - CleanWash Laundry</title>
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

    <!-- SIDEBAR ADMIN (Bento Cozy Style - Deep Indigo & Slate) -->
    <aside class="w-64 bg-[#1E2538] text-slate-200 flex flex-col flex-shrink-0 z-20 shadow-2xl no-print border-r border-[#2D3748]/50">
        <!-- Top Board Badge (Mirip Wooden Board di Gambar Referensi) -->
        <div class="p-4 pt-5">
            <div class="relative bg-gradient-to-b from-[#2E374D] to-[#1E2538] border-2 border-[#4A5568]/60 rounded-2xl p-3 text-center shadow-md">
                <!-- Rivet / Nail Dots -->
                <div class="absolute top-1.5 left-2 w-1.5 h-1.5 rounded-full bg-[#CBD5E1]/50 border border-black/30"></div>
                <div class="absolute top-1.5 right-2 w-1.5 h-1.5 rounded-full bg-[#CBD5E1]/50 border border-black/30"></div>
                <div class="absolute bottom-1.5 left-2 w-1.5 h-1.5 rounded-full bg-[#CBD5E1]/50 border border-black/30"></div>
                <div class="absolute bottom-1.5 right-2 w-1.5 h-1.5 rounded-full bg-[#CBD5E1]/50 border border-black/30"></div>

                <span class="text-[9px] uppercase tracking-widest text-indigo-300 font-bold block mb-0.5">Welcome to</span>
                <h1 class="text-lg font-black tracking-wide text-white leading-tight font-serif-title">CleanWash</h1>
                <span class="text-[10px] px-2 py-0.5 bg-indigo-500/20 text-indigo-300 rounded-full font-semibold border border-indigo-400/20 inline-block mt-1">
                    Executive Owner
                </span>
            </div>
        </div>

        <!-- Navigation Menu (Pill buttons seperti di gambar) -->
        <nav class="flex-1 px-3 py-2 space-y-1.5 overflow-y-auto text-xs">
            <div class="px-3 pt-1 pb-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Menu Utama</div>

            <!-- Ringkasan Usaha -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#FDFCFA] text-[#1E2538] font-bold shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-600' : 'text-slate-400' }}">🏡</span>
                <span>Ringkasan Usaha</span>
            </a>

            <!-- Kelola Pengguna -->
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('admin.users.*') ? 'bg-[#FDFCFA] text-[#1E2538] font-bold shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('admin.users.*') ? 'text-indigo-600' : 'text-slate-400' }}">👥</span>
                <span>Kelola Pengguna</span>
            </a>

            <!-- Layanan, Tarif & Tahap -->
            <a href="{{ route('admin.layanan.index') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('admin.layanan.*') ? 'bg-[#FDFCFA] text-[#1E2538] font-bold shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('admin.layanan.*') ? 'text-indigo-600' : 'text-slate-400' }}">🧺</span>
                <span>Layanan & Tarif</span>
            </a>

            <!-- Kelola Voucher -->
            <a href="{{ route('admin.vouchers.index') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('admin.vouchers.*') ? 'bg-[#FDFCFA] text-[#1E2538] font-bold shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('admin.vouchers.*') ? 'text-indigo-600' : 'text-slate-400' }}">🎟️</span>
                <span>Kelola Voucher</span>
            </a>

            <!-- Data Pelanggan -->
            <a href="{{ route('admin.pelanggan.index') }}"
               class="flex items-center px-4 py-2.5 rounded-full transition {{ request()->routeIs('admin.pelanggan.*') ? 'bg-[#FDFCFA] text-[#1E2538] font-bold shadow-md' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="text-base mr-3 {{ request()->routeIs('admin.pelanggan.*') ? 'text-indigo-600' : 'text-slate-400' }}">📋</span>
                <span>Data Pelanggan</span>
            </a>

            <div class="px-3 pt-3 pb-1 text-[10px] font-extrabold text-slate-400 uppercase tracking-widest">Akses Operasional</div>

            <a href="{{ route('kasir.transaksi.index') }}"
               class="flex items-center px-4 py-2 rounded-full text-slate-300 hover:bg-white/10 hover:text-white transition">
                <span class="text-base mr-3 text-emerald-400">💵</span>
                <span>Kasir & Transaksi</span>
            </a>

            <a href="{{ route('produksi.antrean') }}"
               class="flex items-center px-4 py-2 rounded-full text-slate-300 hover:bg-white/10 hover:text-white transition">
                <span class="text-base mr-3 text-amber-400">⚙️</span>
                <span>Antrean Produksi</span>
            </a>

            <a href="{{ route('pengantar.tugas.index') }}"
               class="flex items-center px-4 py-2 rounded-full text-slate-300 hover:bg-white/10 hover:text-white transition">
                <span class="text-base mr-3 text-sky-400">🚚</span>
                <span>Pengantaran Kurir</span>
            </a>
        </nav>

        <!-- Bottom Widget: Mascot & Tips Hari Ini (Mirip Mascot Tom Nook & "Dagens tips" di Gambar) -->
        <div class="p-3.5 pt-1">
            <div class="bg-[#2A344A]/80 border border-[#4A5568]/50 rounded-2xl p-3 text-[11px] text-slate-300 relative shadow-sm">
                <div class="flex items-center space-x-2 mb-1.5">
                    <span class="w-6 h-6 rounded-full bg-indigo-500/30 flex items-center justify-center text-xs">💡</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-300">Tips Pemilik</span>
                </div>
                <p class="text-[10px] text-slate-300 leading-relaxed">
                    Periksa piutang tertunda tiap sore untuk menjaga kelancaran arus kas laundry!
                </p>
            </div>

            <!-- Profile & Logout Bar -->
            <div class="mt-2.5 pt-2.5 border-t border-slate-700/60 flex items-center justify-between">
                <div class="flex items-center space-x-2 overflow-hidden">
                    <div class="w-7 h-7 rounded-full bg-indigo-600 flex items-center justify-center font-bold text-white text-xs shadow-sm">
                        {{ substr(Auth::user()->nama ?? 'A', 0, 1) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-white truncate leading-none">{{ Auth::user()->nama ?? 'Admin' }}</p>
                        <span class="text-[9px] text-indigo-400">Administrator</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar" class="p-1.5 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-white/10 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col h-full overflow-hidden bg-cozy-linen">

        <!-- SCENIC PANORAMIC HEADER (Sesuai Gambar Referensi: Welcome Banner + Date, Shift, Time & Avatar) -->
        <header class="bg-gradient-to-r from-[#1E2538] via-[#2A344A] to-[#3B4252] text-white px-8 py-5 border-b border-[#E8E1D5] shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4 no-print relative overflow-hidden">
            <!-- Subtle Scenic Overlay Pattern -->
            <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

            <div class="relative z-10 flex items-center space-x-4">
                <span class="w-10 h-10 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-xl shadow-inner">
                    ✨
                </span>
                <div>
                    <div class="flex items-center space-x-2 mb-0.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-indigo-300">
                            @yield('page_title', 'Ringkasan Usaha')
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black font-serif-title text-white tracking-wide leading-tight">
                        Selamat Datang Kembali, {{ Auth::user()->nama ?? 'Pemilik' }}!
                    </h2>
                    <p class="text-xs text-indigo-200 mt-0.5">
                        Berikut adalah ringkasan operasional CleanWash hari ini 🧺
                    </p>
                </div>
            </div>

            <!-- Right Info Pills: Date, Shift, Clock & Avatar Circle (Persis Gambar) -->
            <div class="relative z-10 flex flex-wrap items-center gap-2 text-xs font-semibold">
                <div class="flex items-center px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-slate-200">
                    <span class="mr-1.5">📅</span>
                    <span>{{ now()->translatedFormat('d M Y') }}</span>
                </div>
                <div class="flex items-center px-3.5 py-1.5 rounded-full bg-emerald-500/20 backdrop-blur-md border border-emerald-400/30 text-emerald-300">
                    <span class="mr-1.5">☀️</span>
                    <span>Shift Aktif</span>
                </div>
                <div class="flex items-center px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-slate-200">
                    <span class="mr-1.5">🕒</span>
                    <span>{{ now()->format('H:i') }} WIB</span>
                </div>
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-indigo-500 to-sky-400 p-0.5 shadow-md">
                    <div class="w-full h-full rounded-full bg-[#1E2538] flex items-center justify-center text-xs font-bold text-white">
                        👤
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Body Content -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6">
            <!-- Flash Message Alerts -->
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
