
@extends('layout')

@section('title', 'Dashboard Staff')

@section('role-label', 'Staff')

@section('page-heading', 'Dashboard Staff')

@section('page-subtitle', 'Akses layanan peminjaman barang dan reservasi ruangan.')

@section('info-title', 'Panel Staff')

@section('info-description', 'Ajukan peminjaman barang dan penggunaan ruangan.')

@section('content')

    {{-- WELCOME --}}
    <div class="welcome-card welcome-staff mb-4">
        <div>
            <span class="welcome-label">STAFF PANEL</span>

            <h4>
                Selamat datang, {{ Auth::user()->nama }}!
            </h4>

            <p>
                Gunakan layanan sistem untuk mengajukan peminjaman barang
                dan reservasi ruangan sesuai kebutuhan.
            </p>
        </div>

        <div class="welcome-icon">
            <i class="bi bi-person-workspace"></i>
        </div>
    </div>


    {{-- LAYANAN STAFF --}}
    <div class="section-heading">
        <h5>Layanan Staff</h5>
        <p>Pilih layanan yang ingin kamu gunakan.</p>
    </div>

    <div class="row g-3">

        {{-- PEMINJAMAN BARANG --}}
        <div class="col-md-6">
            <div class="dashboard-card h-100">

                <div class="dashboard-card-icon green">
                    <i class="bi bi-box-seam"></i>
                </div>

                <h6>Peminjaman Barang</h6>

                <p>
                    Ajukan peminjaman barang yang dibutuhkan
                    untuk menunjang aktivitas.
                </p>

                <a href="{{ route('staff.peminjaman.create') }}"
                   class="dashboard-link">
                    Ajukan Peminjaman
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>
        </div>


        {{-- RESERVASI RUANGAN --}}
        <div class="col-md-6">
            <div class="dashboard-card h-100">

                <div class="dashboard-card-icon blue">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <h6>Reservasi Ruangan</h6>

                <p>
                    Lihat layanan reservasi dan ajukan penggunaan
                    ruangan sesuai kebutuhan.
                </p>

                <a href="{{ route('staff.reservasi.index') }}"
                   class="dashboard-link">
                    Buka Reservasi
                    <i class="bi bi-arrow-right"></i>
                </a>

            </div>
        </div>

    </div>

@endsection
