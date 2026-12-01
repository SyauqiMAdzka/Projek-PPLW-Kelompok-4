
@extends('layout')

@section('title', 'Dashboard Admin')

@section('role-label', 'Administrator')

@section('page-heading', 'Dashboard Admin')

@section('page-subtitle', 'Pantau dan kelola inventaris, peminjaman barang, serta reservasi ruangan.')

@section('info-title', 'Panel Administrator')

@section('info-description', 'Kelola data dan aktivitas sistem inventaris.')

@section('sidebar-menu')

    <p class="menu-label">MENU UTAMA</p>

    <a href="{{ route('admin.dashboard') }}"
       class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <p class="menu-label">MASTER DATA</p>

    <a href="{{ route('barang.index') }}"
       class="menu-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
        <i class="bi bi-box-seam"></i>
        <span>Data Barang</span>
    </a>

    <a href="{{ route('kategori.index') }}"
       class="menu-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i>
        <span>Kategori Barang</span>
    </a>

    <a href="{{ route('ruangan.index') }}"
       class="menu-item {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
        <i class="bi bi-door-open"></i>
        <span>Data Ruangan</span>
    </a>

    <p class="menu-label">TRANSAKSI</p>

    <a href="{{ route('admin.peminjaman.index') }}"
       class="menu-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
        <i class="bi bi-arrow-left-right"></i>
        <span>Peminjaman Barang</span>
    </a>

    <a href="{{ route('admin.reservasi.index') }}"
       class="menu-item {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i>
        <span>Reservasi Ruangan</span>
    </a>

@endsection



@section('content')

    {{-- WELCOME --}}
    <div class="welcome-card mb-4">
        <div>
            <span class="welcome-label">ADMINISTRATOR PANEL</span>
            <h4>Selamat datang, {{ Auth::user()->nama }}!</h4>
            <p>
                Pantau inventaris, peminjaman barang, dan reservasi ruangan
                melalui satu halaman.
            </p>
        </div>

        <div class="welcome-icon">
            <i class="bi bi-person-workspace"></i>
        </div>
    </div>


    {{-- STATISTIK --}}
    <div class="section-heading">
        <h5>Ringkasan Sistem</h5>
        <p>Gambaran umum aktivitas sistem inventaris.</p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon blue">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <span class="stat-label">Inventaris</span>
                </div>
                <h3>—</h3>
                <p>Total data barang</p>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon orange">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <span class="stat-label">Peminjaman</span>
                </div>
                <h3>—</h3>
                <p>Total pengajuan</p>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon green">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <span class="stat-label">Reservasi</span>
                </div>
                <h3>—</h3>
                <p>Total reservasi ruangan</p>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-card-top">
                    <div class="stat-icon purple">
                        <i class="bi bi-door-open"></i>
                    </div>
                    <span class="stat-label">Ruangan</span>
                </div>
                <h3>—</h3>
                <p>Total data ruangan</p>
            </div>
        </div>

    </div>


    {{-- GRAFIK DAN STATUS INVENTARIS --}}
    <div class="row g-3 mb-4">

        <div class="col-lg-8">
            <div class="content-card h-100">

                <div class="content-card-header">
                    <div>
                        <h6>Aktivitas Peminjaman</h6>
                        <p>Ringkasan aktivitas peminjaman barang.</p>
                    </div>

                    <span class="period-label">Statistik</span>
                </div>

                <div class="chart-placeholder">
                    <i class="bi bi-bar-chart-line"></i>
                    <h6>Grafik belum tersedia</h6>
                    <p>
                        Grafik akan ditampilkan setelah data aktivitas
                        peminjaman dihubungkan dengan backend.
                    </p>
                </div>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="content-card h-100">

                <div class="content-card-header">
                    <div>
                        <h6>Status Inventaris</h6>
                        <p>Ringkasan kondisi barang.</p>
                    </div>
                </div>

                <div class="inventory-placeholder">
                    <div class="inventory-empty-icon">
                        <i class="bi bi-pie-chart"></i>
                    </div>

                    <h6>Data belum tersedia</h6>
                    <p>
                        Ringkasan status inventaris akan muncul
                        setelah data tersedia.
                    </p>
                </div>

            </div>
        </div>

    </div>


    {{-- PENGAJUAN TERBARU --}}
    <div class="content-card mb-4">

        <div class="content-card-header">
            <div>
                <h6>Pengajuan Peminjaman Terbaru</h6>
                <p>Daftar pengajuan peminjaman barang.</p>
            </div>

            <a href="{{ route('admin.peminjaman.index') }}"
               class="view-all-link">
                Lihat semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Peminjam</th>
                        <th>Barang</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="4" class="empty-table">
                            <i class="bi bi-inbox"></i>
                            <p>Data pengajuan belum dihubungkan.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>


    {{-- RESERVASI TERBARU --}}
    <div class="content-card">

        <div class="content-card-header">
            <div>
                <h6>Reservasi Ruangan Terbaru</h6>
                <p>Daftar pengajuan reservasi ruangan.</p>
            </div>

            <a href="{{ route('admin.reservasi.index') }}"
               class="view-all-link">
                Lihat semua
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Pemohon</th>
                        <th>Ruangan</th>
                        <th>Tanggal Reservasi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="4" class="empty-table">
                            <i class="bi bi-inbox"></i>
                            <p>Data reservasi belum dihubungkan.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

@endsection
