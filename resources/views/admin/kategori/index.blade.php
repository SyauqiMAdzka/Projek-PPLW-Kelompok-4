
@extends('layout')

@section('title', 'Data Kategori Barang')

@section('role-label', 'Administrator')
@section('page-heading', 'Kategori Barang')
@section('page-subtitle', 'Kelola daftar kategori untuk mengelompokkan barang inventaris.')
@section('info-title', 'Manajemen Kategori')
@section('info-description', 'Halaman untuk melihat, menambahkan, mengubah, dan menghapus kategori barang.')

@section('sidebar-menu')
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('barang.index') }}" class="menu-item">
        <i class="bi bi-box-seam"></i>
        <span>Data Barang</span>
    </a>

    <a href="{{ route('kategori.index') }}" class="menu-item active">
        <i class="bi bi-tags"></i>
        <span>Kategori Barang</span>
    </a>

    <a href="{{ route('ruangan.index') }}" class="menu-item">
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
<div class="category-page">

    <div class="category-toolbar">
        <div>
            <h5 class="category-toolbar-title">Daftar Kategori</h5>
            <p class="category-toolbar-description">
                Total {{ $kategori->total() }} kategori terdaftar
            </p>
        </div>

        <a href="{{ route('kategori.create') }}" class="category-add-button">
            <i class="bi bi-plus-lg"></i>
            Tambah Kategori
        </a>
    </div>

    <form method="GET" action="{{ route('kategori.index') }}" class="row g-2 mb-3">
        <div class="col-md-8">
            <label for="q" class="visually-hidden">Cari kategori</label>
            <input id="q" type="search" name="q" value="{{ $search }}"
                class="form-control" placeholder="Cari nama atau deskripsi kategori">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-outline-primary">Cari</button>
            @if($search !== '')
                <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
        @error('q')
            <div class="col-12 text-danger">{{ $message }}</div>
        @enderror
    </form>

    <div class="category-table-card">
        <div class="category-table-header">
            <div>
                <h6>Data Kategori Barang</h6>
                <p>Informasi kategori yang tersedia dalam sistem</p>
            </div>
            <i class="bi bi-tags category-header-icon"></i>
        </div>

        <div class="table-responsive">
            <table class="table category-table">
                <thead>
                    <tr>
                        <th width="70">No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kategori as $k)
                        <tr>
                            <td class="category-number">{{ $kategori->firstItem() + $loop->index }}</td>

                            <td>
                                <div class="category-name">
                                    <span class="category-name-icon">
                                        <i class="bi bi-tag"></i>
                                    </span>
                                    {{ $k->nama_kategori }}
                                </div>
                            </td>

                            <td class="category-description">
                                {{ $k->deskripsi ?? '-' }}
                            </td>

                            <td>
                                <div class="category-actions">
                                   <a href="{{ route('kategori.show', $k->id) }}"
                                      class="category-edit-button"
                                      title="Detail kategori">
                                       <i class="bi bi-eye"></i>
                                       Detail
                                   </a>
                                    <a href="{{ route('kategori.edit', $k->id) }}"
                                       class="category-edit-button"
                                       title="Edit kategori">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('kategori.destroy', $k->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="category-delete-button"
                                                title="Hapus kategori">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="category-empty">
                                    <i class="bi bi-tags"></i>
                                    <h6>Belum Ada Kategori</h6>
                                    <p>Tambahkan kategori barang untuk mulai mengelompokkan inventaris.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{ $kategori->links() }}
@endsection
