<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Produksi') - CleanWash Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased flex h-screen overflow-hidden">
    <!-- Sidebar Produksi -->
    <aside class="w-64 bg-amber-950 text-amber-100 flex flex-col flex-shrink-0 z-20 shadow-xl no-print">
        <div class="h-16 flex items-center justify-between px-6 bg-amber-900 border-b border-amber-800">
            <div class="flex items-center space-x-3">
                <span class="w-9 h-9 rounded-lg bg-amber-500 flex items-center justify-center font-bold text-white shadow-md shadow-amber-500/30">CW</span>
                <div>
                    <h1 class="font-bold text-white tracking-wide leading-tight">CleanWash</h1>
                    <span class="text-xs text-amber-300 font-medium">Divisi Produksi</span>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto text-sm">
            <div class="px-3 py-2 text-xs font-semibold text-amber-400 uppercase tracking-wider">Antrean Cucian</div>
            <a href="{{ route('produksi.antrean') }}" class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('produksi.antrean') ? 'bg-amber-600 text-white font-medium shadow-sm' : 'hover:bg-amber-900 text-amber-200' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Tahapan Produksi
            </a>
        </nav>

        <div class="p-4 border-t border-amber-900 bg-amber-900/60 flex items-center justify-between">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="w-8 h-8 rounded-full bg-amber-600 flex items-center justify-center font-bold text-white text-xs">
                    {{ substr(Auth::user()->nama ?? 'P', 0, 1) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->nama ?? 'Produksi' }}</p>
                    <p class="text-xs text-amber-300 truncate">Petugas Produksi</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar" class="p-1.5 rounded-lg text-amber-300 hover:text-red-300 hover:bg-amber-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="h-16 bg-white border-b border-amber-100 px-6 flex items-center justify-between no-print shadow-sm">
            <div class="flex items-center space-x-3">
                <h2 class="text-lg font-bold text-slate-800">@yield('page_title', 'Produksi')</h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 border border-amber-200">
                    Mode Produksi
                </span>
            </div>
            <div class="flex items-center space-x-4 text-sm text-slate-600">
                <span class="hidden sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm flex items-start">
                    <svg class="w-5 h-5 text-emerald-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <p class="text-sm text-emerald-800 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm flex items-start">
                    <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
