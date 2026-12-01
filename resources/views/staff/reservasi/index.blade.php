
@extends('layout')

@section('title', 'Reservasi Saya')
@section('navbar-color', 'bg-success')

@section('content')

@php
    $totalReservasi = $reservasi->count();
    $menunggu = $reservasi->where('status', 'Menunggu')->count();
    $disetujui = $reservasi->where('status', 'Disetujui')->count();
    $ditolak = $reservasi->where('status', 'Ditolak')->count();
@endphp

<div class="reservation-history-page">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge text-bg-success mb-2">LAYANAN STAFF</span>
            <h3 class="fw-bold mb-1">Reservasi Ruangan Saya</h3>
            <p class="text-muted mb-0">
                Pantau seluruh pengajuan dan status reservasi ruanganmu.
            </p>
        </div>

        <a href="{{ route('staff.reservasi.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i>
            Buat Reservasi
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm reservation-stat-card">
                <div class="card-body">
                    <div class="reservation-stat-icon bg-light text-dark">
                        <i class="bi bi-calendar-week"></i>
                    </div>
                    <div class="text-muted small mt-3">Total Reservasi</div>
                    <h3 class="fw-bold mb-0">{{ $totalReservasi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm reservation-stat-card">
                <div class="card-body">
                    <div class="reservation-stat-icon bg-warning-subtle text-warning-emphasis">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div class="text-muted small mt-3">Menunggu</div>
                    <h3 class="fw-bold mb-0">{{ $menunggu }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm reservation-stat-card">
                <div class="card-body">
                    <div class="reservation-stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="text-muted small mt-3">Disetujui</div>
                    <h3 class="fw-bold mb-0">{{ $disetujui }}</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm reservation-stat-card">
                <div class="card-body">
                    <div class="reservation-stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div class="text-muted small mt-3">Ditolak</div>
                    <h3 class="fw-bold mb-0">{{ $ditolak }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Pengajuan Reservasi</h5>
                    <p class="text-muted small mb-0">
                        Riwayat reservasi ruangan yang telah kamu ajukan.
                    </p>
                </div>

                <span class="badge text-bg-light border text-dark">
                    {{ $totalReservasi }} Pengajuan
                </span>
            </div>
        </div>

        <div class="card-body px-4 pb-4">

            <div class="table-responsive">
                <table class="table table-hover align-middle reservation-history-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Ruangan</th>
                            <th>Tanggal</th>
                            <th>Waktu Penggunaan</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($reservasi as $r)

                            @php
                                $statusClass = match($r->status) {
                                    'Menunggu' => 'text-bg-warning',
                                    'Disetujui' => 'text-bg-success',
                                    'Ditolak' => 'text-bg-danger',
                                    'Selesai' => 'text-bg-primary',
                                    'Dibatalkan' => 'text-bg-secondary',
                                    default => 'text-bg-light text-dark',
                                };
                            @endphp

                            <tr>
                                <td class="text-muted">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $r->ruangan->nama_ruangan ?? 'Ruangan tidak tersedia' }}
                                    </div>
                                    <div class="text-muted small">
                                        <i class="bi bi-geo-alt me-1"></i>
                                        {{ $r->ruangan->lokasi ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-medium">
                                        {{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}
                                    </div>
                                </td>

                                <td>
                                    <div class="reservation-time">
                                        <i class="bi bi-clock me-1 text-success"></i>
                                        {{ substr($r->jam_mulai, 0, 5) }}
                                        -
                                        {{ substr($r->jam_selesai, 0, 5) }}
                                    </div>
                                </td>

                                <td>
                                    <div class="reservation-purpose">
                                        {{ $r->keperluan }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }} px-3 py-2">
                                        {{ $r->status }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="py-5">
                                    <div class="reservation-empty-state">
                                        <div class="reservation-empty-icon">
                                            <i class="bi bi-calendar-x"></i>
                                        </div>
                                        <h6 class="fw-bold mt-3">Belum Ada Reservasi</h6>
                                        <p class="text-muted small mb-3">
                                            Kamu belum pernah mengajukan reservasi ruangan.
                                        </p>
                                        <a href="{{ route('staff.reservasi.create') }}"
                                           class="btn btn-success btn-sm">
                                            <i class="bi bi-plus-lg me-1"></i>
                                            Buat Reservasi Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

@endsection
