<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriBarangController;

// Halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

// Route untuk semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:Guest')->prefix('guest')->group(function () {
        Route::get('/dashboard', [GuestController::class, 'dashboard'])
            ->name('guest.dashboard');

        Route::get('/barang', [GuestController::class, 'barang'])
            ->name('guest.barang');

        Route::get('/ruangan', [GuestController::class, 'ruangan'])
            ->name('guest.ruangan');
    });

    // Khusus Admin
   // Dashboard Admin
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


});

    // Dashboard Staff
    Route::middleware('role:Staff')->prefix('staff')->group(function () {

        Route::get('/dashboard', function () {
            return view('staff.dashboard');
        })->name('staff.dashboard');

});

});
