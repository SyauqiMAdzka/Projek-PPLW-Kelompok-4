<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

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

        Route::get('/peminjaman', [PeminjamanController::class, 'adminIndex'])
            ->name('admin.peminjaman.index');

        Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'adminShow'])
            ->name('admin.peminjaman.show');

        Route::post('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])
            ->name('admin.peminjaman.approve');

        Route::post('/peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])
            ->name('admin.peminjaman.reject');

        Route::post('/peminjaman/{peminjaman}/serah-terima', [PeminjamanController::class, 'serahTerima'])
            ->name('admin.peminjaman.serah-terima');

        Route::post('/peminjaman/{peminjaman}/pengembalian', [PeminjamanController::class, 'pengembalian'])
            ->name('admin.peminjaman.pengembalian');

    });

    // Dashboard Staff
    Route::middleware('role:Staff')->prefix('staff')->group(function () {

        Route::get('/dashboard', function () {
            return view('staff.dashboard');
        })->name('staff.dashboard');

        Route::get('/peminjaman', [PeminjamanController::class, 'index'])
            ->name('staff.peminjaman.index');

        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
            ->name('staff.peminjaman.create');

        Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'staffShow'])
            ->name('staff.peminjaman.show');

        Route::post('/peminjaman', [PeminjamanController::class, 'store'])
            ->name('staff.peminjaman.store');

    });

});
