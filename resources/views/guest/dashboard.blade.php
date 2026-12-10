
@extends('layout')

@section('title', 'Dashboard Guest')
@section('role-label', 'Guest')
@section('page-heading', 'Dashboard Guest')
@section('page-subtitle', 'Informasi inventaris barang dan fasilitas ruangan')

@section('content')
<h3>Mode Tamu</h3>
<p class="text-muted">
    Informasi inventaris dan ruangan dapat dilihat tanpa login. Halaman ini bersifat baca saja.
</p>

<div class="container-fluid px-0">

    {{-- Welcome Section --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                    <i class="bi bi-person-circle fs-2"></i>
                </div>

                <div>
                    <span class="text-muted small">Selamat datang</span>
                    <h4 class="fw-bold mb-1">
                        {{ auth()->user()->nama ?? 'Guest' }}
                    </h4>
                    <p class="text-muted mb-0">
                        Selamat datang di OffseT — Office Asset Tracker.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Information --}}
    <div class="alert alert-info border-0 d-flex gap-3 align-items-start mb-4">
        <i class="bi bi-info-circle-fill fs-5"></i>
        <div>
            <strong>Informasi Akses Guest</strong>
            <p class="mb-0 small">
                Anda dapat melihat informasi barang inventaris dan ruangan aktif.
                Fitur pengelolaan data dan transaksi tidak tersedia pada akun Guest.
            </p>
        </div>
    </div>

    {{-- Menu --}}
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Informasi Sistem</h5>
        <p class="text-muted small mb-0">
            Pilih informasi yang ingin Anda lihat.
        </p>
    </div>

    <div class="row g-3">

        {{-- Barang --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                            <i class="bi bi-box-seam fs-3"></i>
                        </div>

                        <span class="badge bg-light text-secondary">
                            Informasi
                        </span>
                    </div>

                    <h5 class="fw-bold">Inventaris Barang</h5>

                    <p class="text-muted small">
                        Lihat daftar barang inventaris, kategori, stok tersedia,
                        dan kondisi barang.
                    </p>

                    <a href="{{ route('guest.barang') }}"
                       class="btn btn-outline-primary w-100 mt-2">
                        Lihat Inventaris
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Ruangan --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                            <i class="bi bi-building fs-3"></i>
                        </div>

                        <span class="badge bg-light text-secondary">
                            Informasi
                        </span>
                    </div>

                    <h5 class="fw-bold">Informasi Ruangan</h5>

                    <p class="text-muted small">
                        Lihat daftar ruangan aktif beserta lokasi, kapasitas,
                        dan fasilitas yang tersedia.
                    </p>

                    <a href="{{ route('guest.ruangan') }}"
                       class="btn btn-outline-success w-100 mt-2">
                        Lihat Ruangan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                            <i class="bi bi-calendar3 fs-3"></i>
                        </div>
                        <span class="badge bg-light text-secondary">Ketersediaan</span>
                    </div>

                    <h5 class="fw-bold">Kalender Ruangan</h5>
                    <p class="text-muted small">
                        Lihat jadwal yang terpakai dan rentang waktu yang masih kosong tanpa melihat data pemesan.
                    </p>

                    <a href="{{ route('availability.ruangan') }}" class="btn btn-outline-success w-100 mt-2">
                        Lihat Ketersediaan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<div class="d-flex gap-2">
    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Login</a>
    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm">Registrasi</a>
</div>
@endsection
