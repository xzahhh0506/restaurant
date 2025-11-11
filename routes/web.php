<?php

use Illuminate\Support\Facades\Route;

// Import semua controller
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;

// Menampilkan form login di halaman utama
Route::get('/', function () {
    return view('auth.login');
})->name('login.view'); // Opsional: beri nama jika perlu


// Route untuk dashboard utama setelah login berhasil
Route::middleware(['auth', 'verified'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Administrator
    Route::middleware('role:administrator')->group(function () {
        Route::resource('menus', MenuController::class);
        Route::get('/meja', [MejaController::class, 'index'])->name('meja.index');
        Route::resource('pelanggan', PelangganController::class);
    });

    // Waiter
    Route::middleware('role:waiter')->prefix('pesanan')->name('pesanan.')->group(function () {
    Route::get('/pilih-meja', [PesananController::class, 'pilihMeja'])->name('pilihMeja');
    Route::get('/menu', [PesananController::class, 'showMenu'])->name('menu');
    Route::get('/create', [PesananController::class, 'create'])->name('create');
    Route::post('/', [PesananController::class, 'store'])->name('store');
    Route::get('/', [PesananController::class, 'index'])->name('index');
    });
    
    // Kasir
    Route::middleware('role:kasir')->group(function () {
        Route::resource('transaksi', TransaksiController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('/transaksi/{transaksi}/cetak', [TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');
    });

    // Laporan (Waiter, Kasir, Owner)
    Route::middleware('role:waiter,kasir,owner')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/generate', [LaporanController::class, 'generate'])->name('laporan.generate');
        Route::get('/laporan/cetak-semua', [LaporanController::class, 'cetakSemua'])->name('laporan.cetak.semua');
    });

});

require __DIR__.'/auth.php';