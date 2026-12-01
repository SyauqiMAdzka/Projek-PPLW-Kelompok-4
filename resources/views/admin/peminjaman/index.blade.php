
@extends('layout')

@section('title', 'Persetujuan Peminjaman')

@section('role-label', 'Administrator')
@section('page-heading', 'Persetujuan Peminjaman')
@section('page-subtitle', 'Pantau seluruh pengajuan peminjaman barang dari Staff.')
@section('info-title', 'Manajemen Peminjaman')
@section('info-description', 'Admin dapat memeriksa detail pengajuan dan memantau status persetujuan peminjaman.')

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('barang.index') }}" class="menu-item">
        <i class="bi bi-box-seam"></i>
        <span>Data Barang</span>
    </a>

    <a href="{{ route('kategori.index') }}" class="menu-item">
        <i class="bi bi-tags"></i>
        <span>Kategori Barang</span>
    </a>

    <a href="{{ route('ruangan.index') }}" class="menu-item">
        <i class="bi bi-door-open"></i>
        <span>Data Ruangan</span>
    </a>

    <a href="{{ route('admin.peminjaman.index') }}" class="menu-item active">
        <i class="bi bi-arrow-left-right"></i>
        <span>Peminjaman</span>
    </a>

    <a href="{{ route('admin.reservasi.index') }}" class="menu-item">
        <i class="bi bi-calendar-check"></i>
        <span>Reservasi</span>
    </a>
@endsection

@section('content')
<div class="loan-page">

    @if(session('success'))
        <div class="alert alert-success loan-alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger loan-alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="loan-toolbar">
        <div>
            <h5>Daftar Pengajuan</h5>
            <p>
                Menampilkan {{ $peminjaman->count() }} pengajuan pada halaman ini
            </p>
        </div>
    </div>

    <div class="loan-table-card">
        <div class="loan-table-header">
            <div>
                <h6>Riwayat Pengajuan Peminjaman</h6>
                <p>Periksa pengajuan dan status peminjaman barang</p>
            </div>

            <i class="bi bi-clipboard-check loan-header-icon"></i>
        </div>

        <div class="table-responsive">
            <table class="table loan-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Staff</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Periode Peminjaman</th>
                        <th>Status</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjaman as $item)
                        <tr>
                            <td>
                                <span class="loan-id">#{{ $item->id }}</span>
                            </td>

                            <td>
                                <div class="loan-user">
                                    <span class="loan-user-icon">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <span>{{ $item->user->nama }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="loan-date">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $item->tanggal_pengajuan }}
                                </span>
                            </td>

                            <td>
                                <div class="loan-period">
                                    <span>{{ $item->tanggal_pinjam }}</span>
                                    <i class="bi bi-arrow-right"></i>
                                    <span>{{ $item->tanggal_kembali }}</span>
                                </div>
                            </td>

                            <td>
                                @if($item->status === 'Menunggu')
                                    <span class="loan-status loan-status-pending">
                                        <i class="bi bi-clock"></i>
                                        Menunggu
                                    </span>
                                @elseif($item->status === 'Disetujui')
                                    <span class="loan-status loan-status-approved">
                                        <i class="bi bi-check-circle"></i>
                                        Disetujui
                                    </span>
                                @elseif($item->status === 'Ditolak')
                                    <span class="loan-status loan-status-rejected">
                                        <i class="bi bi-x-circle"></i>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="loan-status loan-status-other">
                                        {{ $item->status }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.peminjaman.show', $item) }}"
                                   class="loan-detail-button">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="loan-empty">
                                    <i class="bi bi-inbox"></i>
                                    <h6>Belum Ada Pengajuan</h6>
                                    <p>Belum terdapat pengajuan peminjaman barang.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="loan-pagination">
        {{ $peminjaman->links() }}
    </div>

</div>
@endsection
