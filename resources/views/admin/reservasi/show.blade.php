
@extends('layout')

@section('title', 'Detail Reservasi')

@section('role-label', 'Administrator')
@section('page-heading', 'Detail Reservasi')
@section('page-subtitle', 'Periksa informasi pengajuan dan tentukan keputusan reservasi.')
@section('info-title', 'Detail Pengajuan Reservasi')
@section('info-description', 'Informasi lengkap pengajuan reservasi ruangan oleh staff.')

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

<div class="reservation-detail-page">

    {{-- Tombol Kembali --}}
    <a href="{{ route('admin.reservasi.index') }}"
        class="reservation-back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Daftar Reservasi
    </a>

    {{-- Notifikasi --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Reservasi --}}
    <div class="reservation-detail-card">

        <div class="reservation-detail-header">
            <div>
                <span class="reservation-detail-eyebrow">INFORMASI PENGAJUAN</span>
                <h5>Detail Pengajuan Reservasi</h5>
                <p>Informasi staff dan jadwal penggunaan ruangan.</p>
            </div>

            <div class="reservation-detail-icon">
                <i class="bi bi-calendar2-check"></i>
            </div>
        </div>

        <div class="reservation-information-grid">

            <div class="reservation-information-item">
                <span class="reservation-information-label">
                    <i class="bi bi-person"></i>
                    Nama Staff
                </span>
                <strong>{{ $reservasi->user->nama ?? '-' }}</strong>
            </div>

            <div class="reservation-information-item">
                <span class="reservation-information-label">
                    <i class="bi bi-door-open"></i>
                    Nama Ruangan
                </span>
                <strong>{{ $reservasi->ruangan->nama_ruangan ?? '-' }}</strong>
            </div>

            <div class="reservation-information-item">
                <span class="reservation-information-label">
                    <i class="bi bi-geo-alt"></i>
                    Lokasi Ruangan
                </span>
                <strong>{{ $reservasi->ruangan->lokasi ?? '-' }}</strong>
            </div>

            <div class="reservation-information-item">
                <span class="reservation-information-label">
                    <i class="bi bi-calendar3"></i>
                    Tanggal Reservasi
                </span>
                <strong>{{ $reservasi->tanggal }}</strong>
            </div>

            <div class="reservation-information-item">
                <span class="reservation-information-label">
                    <i class="bi bi-clock"></i>
                    Waktu Penggunaan
                </span>
                <strong>
                    {{ substr($reservasi->jam_mulai, 0, 5) }}
                    -
                    {{ substr($reservasi->jam_selesai, 0, 5) }}
                </strong>
            </div>

            <div class="reservation-information-item">
                <span class="reservation-information-label">
                    <i class="bi bi-info-circle"></i>
                    Status Pengajuan
                </span>

                <div>
                    @if($reservasi->status == 'Menunggu')
                        <span class="reservation-status status-waiting">
                            <i class="bi bi-clock"></i>
                            Menunggu
                        </span>
                    @elseif($reservasi->status == 'Disetujui')
                        <span class="reservation-status status-approved">
                            <i class="bi bi-check-circle"></i>
                            Disetujui
                        </span>
                    @elseif($reservasi->status == 'Ditolak')
                        <span class="reservation-status status-rejected">
                            <i class="bi bi-x-circle"></i>
                            Ditolak
                        </span>
                    @elseif($reservasi->status == 'Selesai')
                        <span class="reservation-status status-completed">
                            <i class="bi bi-check2-all"></i>
                            Selesai
                        </span>
                    @else
                        <span class="reservation-status status-other">
                            {{ $reservasi->status }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="reservation-information-item reservation-information-full">
                <span class="reservation-information-label">
                    <i class="bi bi-card-text"></i>
                    Keperluan Reservasi
                </span>
                <p>{{ $reservasi->keperluan }}</p>
            </div>

        </div>
    </div>

    {{-- Keputusan Admin --}}
    @if($reservasi->status == 'Menunggu')

        <div class="reservation-decision-card">

            <div class="reservation-decision-header">
                <div class="reservation-decision-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>

                <div>
                    <h5>Keputusan Admin</h5>
                    <p>Tentukan apakah pengajuan reservasi dapat disetujui atau ditolak.</p>
                </div>
            </div>

            <form method="POST"
                action="{{ route('admin.reservasi.keputusan', $reservasi->id) }}">

                @csrf

                <div class="mb-4">
                    <label class="reservation-form-label">
                        Catatan Admin
                    </label>

                    <textarea name="catatan"
                        class="reservation-form-textarea"
                        rows="4"
                        placeholder="Tuliskan catatan atau alasan keputusan...">{{ old('catatan') }}</textarea>

                    <small class="reservation-form-hint">
                        Tambahkan catatan untuk memberikan informasi kepada staff.
                    </small>
                </div>

                <div class="reservation-decision-actions">

                    <button type="submit"
                        name="keputusan"
                        value="Disetujui"
                        class="reservation-approve-button"
                        onclick="return confirm('Setujui pengajuan reservasi ini?')">

                        <i class="bi bi-check-circle"></i>
                        Setujui Reservasi
                    </button>

                    <button type="submit"
                        name="keputusan"
                        value="Ditolak"
                        class="reservation-reject-button"
                        onclick="return confirm('Tolak pengajuan reservasi ini?')">

                        <i class="bi bi-x-circle"></i>
                        Tolak Reservasi
                    </button>

                </div>

            </form>
        </div>

    @else

        <div class="reservation-processed-notice">
            <div class="reservation-processed-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <div>
                <strong>Pengajuan Sudah Diproses</strong>
                <p>Pengajuan ini sudah memiliki keputusan dan tidak dapat diubah lagi.</p>
            </div>
        </div>

    @endif

</div>

@endsection
