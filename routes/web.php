<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\Kasir\PelangganController as KasirPelangganController;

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
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Kelola Akun Pengguna
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['create', 'show', 'edit']);

    // Master Data Pelanggan
    Route::resource('pelanggan', AdminPelangganController::class)->except(['create', 'show', 'edit']);

    // Master Data Layanan, Tarif & Tahap
    Route::resource('layanan', AdminLayananController::class)->except(['create', 'show', 'edit']);
    Route::post('layanan/{layanan}/tarif', [AdminLayananController::class, 'storeTarif'])->name('layanan.tarif.store');
    Route::delete('tarif/{tarif}', [AdminLayananController::class, 'destroyTarif'])->name('tarif.destroy');
    Route::post('layanan/{layanan}/tahap', [AdminLayananController::class, 'storeTahap'])->name('layanan.tahap.store');
    Route::delete('tahap/{tahap}', [AdminLayananController::class, 'destroyTahap'])->name('tahap.destroy');

    // Master Data Voucher
    Route::resource('vouchers', AdminVoucherController::class)->except(['create', 'show', 'edit']);
});

// Role: Kasir & Admin
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:Kasir,Admin'])->group(function () {
    // Transaksi Kasir
    Route::get('/transaksi', [\App\Http\Controllers\Kasir\TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [\App\Http\Controllers\Kasir\TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [\App\Http\Controllers\Kasir\TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}', [\App\Http\Controllers\Kasir\TransaksiController::class, 'show'])->name('transaksi.show');
    Route::get('/transaksi/{transaksi}/nota', [\App\Http\Controllers\Kasir\TransaksiController::class, 'printNota'])->name('transaksi.nota');
    Route::post('/transaksi/{transaksi}/batal', [\App\Http\Controllers\Kasir\TransaksiController::class, 'batalkan'])->name('transaksi.batal');
    Route::get('/transaksi/{transaksi}/revisi', [\App\Http\Controllers\Kasir\TransaksiController::class, 'formRevisi'])->name('transaksi.revisi');
    Route::post('/transaksi/{transaksi}/revisi', [\App\Http\Controllers\Kasir\TransaksiController::class, 'simpanRevisi'])->name('transaksi.revisi.simpan');
    Route::post('/transaksi/{transaksi}/bayar', [\App\Http\Controllers\Kasir\PembayaranController::class, 'store'])->name('transaksi.bayar');
    Route::post('/transaksi/{transaksi}/serah', [\App\Http\Controllers\Kasir\TransaksiController::class, 'serahPakaian'])->name('transaksi.serah');
    Route::post('/transaksi/{transaksi}/laporan-kerusakan', [\App\Http\Controllers\Produksi\ProduksiController::class, 'storeKerusakan'])->name('transaksi.laporan-kerusakan');

    // Pelanggan di Kasir
    Route::get('/pelanggan', [KasirPelangganController::class, 'index'])->name('pelanggan.index');
    Route::post('/pelanggan', [KasirPelangganController::class, 'store'])->name('pelanggan.store');
    Route::put('/pelanggan/{pelanggan}', [KasirPelangganController::class, 'update'])->name('pelanggan.update');
    Route::get('/pelanggan/search-json', [KasirPelangganController::class, 'searchJson'])->name('pelanggan.search.json');
});

// Role: Produksi & Admin
Route::prefix('produksi')->name('produksi.')->middleware(['auth', 'role:Produksi,Admin'])->group(function () {
    Route::get('/antrean', [\App\Http\Controllers\Produksi\ProduksiController::class, 'index'])->name('antrean');
    Route::post('/transaksi/{transaksi}/maju-tahap', [\App\Http\Controllers\Produksi\ProduksiController::class, 'majuTahap'])->name('maju-tahap');
    Route::post('/transaksi/{transaksi}/berat-aktual', [\App\Http\Controllers\Produksi\ProduksiController::class, 'catatBeratAktual'])->name('berat-aktual');
    Route::post('/transaksi/{transaksi}/laporan-kerusakan', [\App\Http\Controllers\Produksi\ProduksiController::class, 'storeKerusakan'])->name('laporan-kerusakan');
});

// Role: Pengantar & Admin
Route::prefix('pengantar')->name('pengantar.')->middleware(['auth', 'role:Pengantar,Admin'])->group(function () {
    Route::get('/tugas', [\App\Http\Controllers\Pengantar\PengantaranController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/create', [\App\Http\Controllers\Pengantar\PengantaranController::class, 'create'])->name('tugas.create');
    Route::post('/tugas', [\App\Http\Controllers\Pengantar\PengantaranController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/{pengantaran}', [\App\Http\Controllers\Pengantar\PengantaranController::class, 'show'])->name('tugas.show');
    Route::post('/tugas/item/{item}/status', [\App\Http\Controllers\Pengantar\PengantaranController::class, 'updateStatusItem'])->name('tugas.item.status');
    Route::post('/tugas/item/{item}/jadwal-ulang', [\App\Http\Controllers\Pengantar\PengantaranController::class, 'jadwalkanUlang'])->name('tugas.item.jadwal-ulang');
});

// Role: Pelanggan
Route::prefix('pelanggan')->name('pelanggan.')->middleware(['auth', 'role:Pelanggan'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Pelanggan\PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan', [\App\Http\Controllers\Pelanggan\PortalController::class, 'pesanan'])->name('pesanan');
    Route::get('/pesanan/{transaksi}', [\App\Http\Controllers\Pelanggan\PortalController::class, 'detailPesanan'])->name('pesanan.show');
    Route::get('/vouchers', [\App\Http\Controllers\Pelanggan\PortalController::class, 'vouchers'])->name('vouchers');
});
