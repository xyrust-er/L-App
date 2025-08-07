<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\DayaController; 
use App\Http\Controllers\Pelanggan\PelangganDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// root
Route::get('/', function () {
    return redirect()->route('login');
});

// role login
Route::get('/dashboard', function () {
    /** @var \App\Models\User $user */
    $user = auth()->user();

    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('pelanggan.dashboard');
    
})->middleware(['auth', 'verified'])->name('dashboard');


// Grup untuk Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('tagihan', TagihanController::class);
    Route::post('tagihan/{tagihan}/konfirmasi', [TagihanController::class, 'konfirmasiPembayaran'])->name('tagihan.konfirmasi');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // RUTE UNTUK MANAJEMEN DAYA & TARIF
    Route::resource('daya', DayaController::class);
});

// Grup untuk Pelanggan
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');
});

// Memuat rute otentikasi default dari Breeze
require __DIR__.'/auth.php';
