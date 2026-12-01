
@extends('layout')

@section('title', 'Data Reservasi Ruangan')

@section('role-label', 'Administrator')
@section('page-heading', 'Reservasi Ruangan')
@section('page-subtitle', 'Kelola dan pantau seluruh pengajuan reservasi ruangan.')
@section('info-title', 'Manajemen Reservasi')
@section('info-description', 'Pantau pengajuan reservasi ruangan yang dilakukan oleh staff.')

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('barang.index') }}" class="menu-item">
        <i class="bi bi-box-seam"></i>
        <span>Data Inventaris</span>
    </a>

    <a href="{{ route('kategori.index') }}" class="menu-item">
        <i class="bi bi-tags"></i>
        <span>Kategori Barang</span>
    </a>

    <a href="{{ route('ruangan.index') }}" class="menu-item">
        <i class="bi bi-door-open"></i>
        <span>Data Ruangan</span>
    </a>

    <a href="{{ route('admin.peminjaman.index') }}" class="menu-item">
        <i class="bi bi-clipboard-check"></i>
        <span>Peminjaman</span>
    </a>

    <a href="{{ route('admin.reservasi.index') }}" class="menu-item active">
        <i class="bi bi-calendar-check"></i>
        <span>Reservasi Ruangan</span>
    </a>
@endsection

@section('content')

<div class="reservation-page">

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="reservation-summary">
        <div>
            <span class="reservation-summary-label">Total Pengajuan</span>
            <h3>{{ $reservasi->count() }}</h3>
            <p>Data reservasi yang ditampilkan</p>
        </div>

        <div class="reservation-summary-icon">
            <i class="bi bi-calendar2-week"></i>
        </div>
    </div>

    {{-- Tabel Reservasi --}}
    <div class="reservation-table-card">

        <div class="reservation-table-header">
            <div>
                <h5>Daftar Pengajuan Reservasi</h5>
                <p>Informasi reservasi ruangan oleh staff</p>
            </div>

            <span class="reservation-total">
                {{ $reservasi->count() }} Pengajuan
            </span>
        </div>

        <div class="table-responsive">
            <table class="reservation-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Staff</th>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reservasi as $r)
                        <tr>
                            <td class="reservation-number">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <div class="reservation-staff">
                                    <div class="reservation-staff-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <span>{{ $r->user->nama ?? '-' }}</span>
                                </div>
                            </td>

                            <td>
                                <div class="reservation-room">
                                    <i class="bi bi-door-closed"></i>
                                    {{ $r->ruangan->nama_ruangan ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="reservation-date">
                                    {{ $r->tanggal }}
                                </div>
                            </td>

                            <td>
                                <span class="reservation-time">
                                    {{ substr($r->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($r->jam_selesai, 0, 5) }}
                                </span>
                            </td>

                            <td>
                                <div class="reservation-purpose">
                                    {{ $r->keperluan }}
                                </div>
                            </td>

                            <td>
                                @if($r->status == 'Menunggu')
                                    <span class="reservation-status status-waiting">
                                        <i class="bi bi-clock"></i>
                                        Menunggu
                                    </span>
                                @elseif($r->status == 'Disetujui')
                                    <span class="reservation-status status-approved">
                                        <i class="bi bi-check-circle"></i>
                                        Disetujui
                                    </span>
                                @elseif($r->status == 'Ditolak')
                                    <span class="reservation-status status-rejected">
                                        <i class="bi bi-x-circle"></i>
                                        Ditolak
                                    </span>
                                @elseif($r->status == 'Selesai')
                                    <span class="reservation-status status-completed">
                                        <i class="bi bi-check2-all"></i>
                                        Selesai
                                    </span>
                                @else
                                    <span class="reservation-status status-other">
                                        {{ $r->status }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.reservasi.show', $r->id) }}"
                                    class="reservation-detail-button">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="reservation-empty">
                                    <div class="reservation-empty-icon">
                                        <i class="bi bi-calendar-x"></i>
                                    </div>
                                    <h6>Belum Ada Pengajuan</h6>
                                    <p>Pengajuan reservasi ruangan akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
