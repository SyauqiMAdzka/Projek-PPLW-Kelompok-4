
@extends('layout')

@section('title', 'Data Ruangan')

@section('role-label', 'Administrator')
@section('page-heading', 'Data Ruangan')
@section('page-subtitle', 'Kelola informasi dan ketersediaan ruangan.')
@section('info-title', 'Manajemen Ruangan')
@section('info-description', 'Halaman untuk melihat, menambahkan, mengubah, dan menghapus data ruangan.')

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

    <a href="{{ route('ruangan.index') }}" class="menu-item active">
        <i class="bi bi-door-open"></i>
        <span>Data Ruangan</span>
    </a>

    <a href="{{ route('admin.peminjaman.index') }}" class="menu-item">
        <i class="bi bi-arrow-left-right"></i>
        <span>Peminjaman</span>
    </a>

    <a href="{{ route('admin.reservasi.index') }}" class="menu-item">
        <i class="bi bi-calendar-check"></i>
        <span>Reservasi</span>
    </a>
@endsection

@section('content')
<div class="room-page">

    @if(session('success'))
        <div class="alert alert-success room-alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger room-alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="room-toolbar">
        <div>
            <h5 class="room-toolbar-title">Daftar Ruangan</h5>
            <p class="room-toolbar-description">
                Total {{ $ruangan->count() }} ruangan terdaftar
            </p>
        </div>

        <a href="{{ route('ruangan.create') }}" class="room-add-button">
            <i class="bi bi-plus-lg"></i>
            Tambah Ruangan
        </a>
    </div>

    <div class="room-table-card">
        <div class="room-table-header">
            <div>
                <h6>Informasi Ruangan</h6>
                <p>Daftar ruangan yang tersedia dalam sistem</p>
            </div>
            <i class="bi bi-buildings room-header-icon"></i>
        </div>

        <div class="table-responsive">
            <table class="table room-table">
                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>Kode Ruangan</th>
                        <th>Nama Ruangan</th>
                        <th>Lokasi</th>
                        <th>Kapasitas</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th width="155">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ruangan as $r)
                        <tr>
                            <td class="room-number">{{ $loop->iteration }}</td>

                            <td>
                                <span class="room-code">{{ $r->kode_ruangan }}</span>
                            </td>

                            <td>
                                <div class="room-name">
                                    <span class="room-name-icon">
                                        <i class="bi bi-door-open"></i>
                                    </span>
                                    {{ $r->nama_ruangan }}
                                </div>
                            </td>

                            <td>{{ $r->lokasi }}</td>

                            <td>
                                <span class="room-capacity">
                                    <i class="bi bi-people"></i>
                                    {{ $r->kapasitas }} orang
                                </span>
                            </td>

                            <td class="room-facility">
                                {{ $r->fasilitas ?? '-' }}
                            </td>

                            <td>
                                @if($r->status == 'Aktif')
                                    <span class="room-status room-status-active">
                                        <i class="bi bi-circle-fill"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="room-status room-status-inactive">
                                        <i class="bi bi-circle-fill"></i>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="room-actions">
                                    <a href="{{ route('ruangan.edit', $r->id) }}"
                                       class="room-edit-button"
                                       title="Edit ruangan">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('ruangan.destroy', $r->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="room-delete-button"
                                                title="Hapus ruangan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="room-empty">
                                    <i class="bi bi-buildings"></i>
                                    <h6>Belum Ada Data Ruangan</h6>
                                    <p>Tambahkan ruangan untuk mulai mengelola ketersediaan ruangan.</p>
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
