<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ReservasiRuanganController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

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

    Route::middleware('role:Admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::get('/barang', [BarangController::class, 'index'])
            ->name('barang.index');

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

        Route::prefix('reservasi')->name('admin.reservasi.')->group(function () {
            Route::get('/', [ReservasiRuanganController::class, 'adminIndex'])
                ->name('index');

            Route::get('/{id}', [ReservasiRuanganController::class, 'adminShow'])
                ->name('show');

            Route::post('/{id}/keputusan', [ReservasiRuanganController::class, 'keputusan'])
                ->name('keputusan');
        });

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

        Route::prefix('reservasi')->name('staff.reservasi.')->group(function () {
            Route::get('/', [ReservasiRuanganController::class, 'index'])
                ->name('index');

            Route::get('/create', [ReservasiRuanganController::class, 'create'])
                ->name('create');

            Route::post('/', [ReservasiRuanganController::class, 'store'])
                ->name('store');
        });
    });
});
