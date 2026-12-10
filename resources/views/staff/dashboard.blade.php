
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
        <div class="col-md-4">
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
        <div class="col-md-4">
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

        {{-- KETERSEDIAAN RUANGAN --}}
        <div class="col-md-4">
            <div class="dashboard-card h-100">
                <div class="dashboard-card-icon green">
                    <i class="bi bi-calendar3"></i>
                </div>

                <h6>Ketersediaan Ruangan</h6>
                <p>
                    Periksa tanggal dan rentang waktu yang kosong sebelum mengajukan reservasi.
                </p>

                <a href="{{ route('availability.ruangan') }}" class="dashboard-link">
                    Buka Kalender Ketersediaan
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mt-4" id="loanQrCard">
        <div class="card-body d-flex flex-column flex-md-row align-items-center gap-4 p-4">
            <div class="text-center">
                <canvas
                    id="loanRequestQr"
                    data-qr-value="{{ rtrim((string) config('app.url'), '/') . route('staff.peminjaman.create', [], false) }}"
                    width="220"
                    height="220"
                    role="img"
                    aria-label="QR untuk membuka formulir pengajuan peminjaman">
                </canvas>
                <p id="loanQrStatus" class="small text-muted mb-0" aria-live="polite">
                    Menyiapkan QR pengajuan...
                </p>
            </div>
            <div class="flex-grow-1">
                <span class="badge text-bg-success mb-2">AKSES CEPAT</span>
                <h5 class="fw-bold">Buka Formulir dengan QR</h5>
                <p class="text-muted mb-2">
                    Pindai QR ini dengan kamera HP untuk membuka formulir pengajuan peminjaman. Jika belum login, masuk terlebih dahulu sebagai Staff.
                </p>
                <p class="small text-muted mb-0">
                    QR berisi tautan OffseT yang dapat dibuka dari perangkat lain jika HP terhubung ke internet. Setelah login, nama dan email otomatis mengikuti akun Staff yang sedang digunakan.
                </p>
                <button type="button" class="btn btn-outline-success btn-sm mt-3" id="printLoanQr">
                    <i class="bi bi-printer me-1"></i> Cetak QR
                </button>
            </div>
        </div>
    </div>

@endsection
