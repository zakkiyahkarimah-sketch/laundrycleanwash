<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - CleanWash Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-600 text-white shadow-xl shadow-indigo-500/30 font-extrabold text-2xl mb-3">
                CW
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Sistem Informasi CleanWash</h1>
            <p class="text-sm text-slate-400 mt-1">Manajemen Laundry Profesional & Terintegrasi</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 border border-slate-100">
            <h2 class="text-xl font-bold text-slate-800 mb-6">Masuk ke Akun Anda</h2>

            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 p-3 rounded-r-lg">
                    <p class="text-xs text-emerald-800 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-3 rounded-r-lg">
                    <p class="text-xs text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 p-3 rounded-r-lg">
                    @foreach($errors->all() as $error)
                        <p class="text-xs text-red-700 font-medium">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="username" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition"
                           placeholder="Masukkan username">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider">Password</label>
                    </div>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm transition"
                           placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500">
                        <span class="ml-2 text-xs text-slate-600">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md shadow-indigo-500/20 text-sm transition focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Quick Demo Login Helpers -->
            <div class="mt-8 pt-6 border-t border-slate-100">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider text-center mb-3">Akun Demo (Klik untuk Isi Cepat):</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <button type="button" onclick="fillForm('admin', 'admin123')"
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-indigo-50 hover:text-indigo-700 border border-slate-200 rounded text-left transition">
                        <span class="font-bold block">Admin (Pemilik)</span>
                        <span class="text-slate-500 text-[10px]">admin / admin123</span>
                    </button>
                    <button type="button" onclick="fillForm('kasir', 'kasir123')"
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200 rounded text-left transition">
                        <span class="font-bold block text-emerald-800">Kasir</span>
                        <span class="text-slate-500 text-[10px]">kasir / kasir123</span>
                    </button>
                    <button type="button" onclick="fillForm('produksi', 'produksi123')"
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-amber-50 hover:text-amber-700 border border-slate-200 rounded text-left transition">
                        <span class="font-bold block text-amber-800">Produksi</span>
                        <span class="text-slate-500 text-[10px]">produksi / produksi123</span>
                    </button>
                    <button type="button" onclick="fillForm('pengantar', 'pengantar123')"
                            class="px-2.5 py-1.5 bg-slate-100 hover:bg-sky-50 hover:text-sky-700 border border-slate-200 rounded text-left transition">
                        <span class="font-bold block text-sky-800">Pengantar</span>
                        <span class="text-slate-500 text-[10px]">pengantar / pengantar123</span>
                    </button>
                    <button type="button" onclick="fillForm('siti', 'siti123')"
                            class="col-span-2 px-2.5 py-1.5 bg-slate-100 hover:bg-purple-50 hover:text-purple-700 border border-slate-200 rounded text-left transition">
                        <span class="font-bold block text-purple-800">Pelanggan (Siti Rahma)</span>
                        <span class="text-slate-500 text-[10px]">siti / siti123</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillForm(u, p) {
            document.getElementById('username').value = u;
            document.getElementById('password').value = p;
        }
    </script>
</body>
</html>
