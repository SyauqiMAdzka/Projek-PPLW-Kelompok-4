<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ReservasiRuanganController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('guest.dashboard'));

Route::get('/test-frontend', fn () => '<h1>Frontend berhasil!</h1>')
    ->name('frontend.preview');
Route::view('/verification', 'auth.verification')->name('verification');
Route::view('/test', 'auth.verification')->name('test');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
    Route::post('/login/proses', [AuthController::class, 'processLogin'])
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
    Route::post('/register/proses', [AuthController::class, 'processRegister'])
        ->name('register.proses');
});

Route::prefix('guest')->group(function () {
    Route::get('/dashboard', [GuestController::class, 'dashboard'])
        ->name('guest.dashboard');
    Route::get('/barang', [GuestController::class, 'barang'])
        ->name('guest.barang');
    Route::get('/ruangan', [GuestController::class, 'ruangan'])
        ->name('guest.ruangan');
});

Route::middleware(['auth', 'role:Admin'])
    ->get('/preview/admin', [DashboardController::class, 'adminIndex'])
    ->name('preview.admin');

Route::middleware(['auth', 'role:Staff'])
    ->get('/preview/staff', [DashboardController::class, 'staffIndex'])
    ->name('preview.staff');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:Admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        Route::resource('barang', BarangController::class);
        Route::resource('kategori-barang', KategoriBarangController::class)
            ->names('kategori');
        Route::resource('ruangan', RuanganController::class);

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
        Route::get('/laporan/inventaris', [LaporanController::class, 'inventaris'])
            ->name('admin.laporan.inventaris');

        Route::get('/pengajuan', [PeminjamanController::class, 'adminIndex'])
            ->name('admin.pengajuan.index');
        Route::post('/pengajuan/{peminjaman}/approve', [PeminjamanController::class, 'approve'])
            ->name('admin.pengajuan.approve');
        Route::post('/pengajuan/{peminjaman}/reject', [PeminjamanController::class, 'reject'])
            ->name('admin.pengajuan.reject');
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

        Route::get('/pengajuan', [PeminjamanController::class, 'index'])
            ->name('staff.pengajuan.index');
        Route::post('/pengajuan', [PeminjamanController::class, 'store'])
            ->name('staff.pengajuan.store');
    });
});
