<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes - CleanWash Laundry
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Role: Admin (Pemilik)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/users', function () {
        return 'Kelola Pengguna';
    })->name('users.index');

    Route::get('/layanan', function () {
        return 'Layanan & Tarif';
    })->name('layanan.index');

    Route::get('/vouchers', function () {
        return 'Kelola Voucher';
    })->name('vouchers.index');

    Route::get('/pelanggan', function () {
        return 'Data Pelanggan Admin';
    })->name('pelanggan.index');
});

// Role: Kasir & Admin
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:Kasir,Admin'])->group(function () {
    Route::get('/transaksi', function () {
        return view('kasir.transaksi.index');
    })->name('transaksi.index');

    Route::get('/transaksi/create', function () {
        return view('kasir.transaksi.index');
    })->name('transaksi.create');

    Route::get('/pelanggan', function () {
        return 'Data Pelanggan Kasir';
    })->name('pelanggan.index');
});

// Role: Produksi & Admin
Route::prefix('produksi')->name('produksi.')->middleware(['auth', 'role:Produksi,Admin'])->group(function () {
    Route::get('/antrean', function () {
        return view('produksi.antrean');
    })->name('antrean');
});

// Role: Pengantar & Admin
Route::prefix('pengantar')->name('pengantar.')->middleware(['auth', 'role:Pengantar,Admin'])->group(function () {
    Route::get('/tugas', function () {
        return view('pengantar.tugas.index');
    })->name('tugas.index');

    Route::get('/tugas/create', function () {
        return view('pengantar.tugas.index');
    })->name('tugas.create');
});

// Role: Pelanggan
Route::prefix('pelanggan')->name('pelanggan.')->middleware(['auth', 'role:Pelanggan'])->group(function () {
    Route::get('/dashboard', function () {
        return view('pelanggan.dashboard');
    })->name('dashboard');

    Route::get('/pesanan', function () {
        return view('pelanggan.dashboard');
    })->name('pesanan');

    Route::get('/vouchers', function () {
        return view('pelanggan.dashboard');
    })->name('vouchers');
});
