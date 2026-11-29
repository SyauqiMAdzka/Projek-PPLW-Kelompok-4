<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\ReservasiRuanganController;

// Halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});


// Route untuk pengunjung yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// Route untuk semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Khusus Admin
Route::middleware('role:Admin')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/kategori-barang', [KategoriBarangController::class, 'index'])
    ->name('kategori.index');

    Route::get('/kategori-barang/create', [KategoriBarangController::class, 'create'])
        ->name('kategori.create');

    Route::post('/kategori-barang', [KategoriBarangController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori-barang/{id}/edit', [KategoriBarangController::class, 'edit'])
        ->name('kategori.edit');

    Route::put('/kategori-barang/{id}', [KategoriBarangController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori-barang/{id}', [KategoriBarangController::class, 'destroy'])
        ->name('kategori.destroy');

    Route::get('/barang/create', [BarangController::class, 'create'])
        ->name('barang.create');

    Route::post('/barang', [BarangController::class, 'store'])
        ->name('barang.store');

    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])
        ->name('barang.edit');

    Route::put('/barang/{id}', [BarangController::class, 'update'])
        ->name('barang.update');

    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');

    Route::get('/ruangan', [RuanganController::class, 'index'])
        ->name('ruangan.index');

    Route::get('/ruangan/create', [RuanganController::class, 'create'])
        ->name('ruangan.create');

    Route::post('/ruangan', [RuanganController::class, 'store'])
        ->name('ruangan.store');

    Route::get('/ruangan/{id}/edit', [RuanganController::class, 'edit'])
        ->name('ruangan.edit');

    Route::put('/ruangan/{id}', [RuanganController::class, 'update'])
        ->name('ruangan.update');

    Route::delete('/ruangan/{id}', [RuanganController::class, 'destroy'])
    ->name('ruangan.destroy');

    Route::middleware('role:Admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/reservasi', [ReservasiRuanganController::class, 'adminIndex'])
        ->name('reservasi.index');

    Route::get('/reservasi/{id}', [ReservasiRuanganController::class, 'adminShow'])
        ->name('reservasi.show');

    Route::post('/reservasi/{id}/keputusan', [ReservasiRuanganController::class, 'keputusan'])
        ->name('reservasi.keputusan');

});
});

// Dashboard Staff
Route::middleware('role:Staff')->prefix('staff')->group(function () {

    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('staff.dashboard');

    Route::middleware('role:Staff')->prefix('staff')->name('staff.')->group(function () {

    Route::get('/reservasi', [ReservasiRuanganController::class, 'index'])
        ->name('reservasi.index');

    Route::get('/reservasi/create', [ReservasiRuanganController::class, 'create'])
        ->name('reservasi.create');

    Route::post('/reservasi', [ReservasiRuanganController::class, 'store'])
        ->name('reservasi.store');

});

});

});
