
@extends('layout')

@section('title', 'Data Inventaris Barang')

@section('role-label', 'Administrator')

@section('page-heading', 'Data Inventaris Barang')

@section('page-subtitle', 'Kelola dan pantau seluruh data inventaris barang.')

@section('info-title', 'Manajemen Inventaris')

@section('info-description', 'Pengelolaan data barang dan informasi stok inventaris.')

@section('sidebar-menu')
    <p class="menu-label">MENU UTAMA</p>

    <a href="{{ route('admin.dashboard') }}"
       class="menu-item">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <p class="menu-label">MANAJEMEN DATA</p>

    <a href="{{ route('barang.index') }}"
       class="menu-item active">
        <i class="bi bi-box-seam"></i>
        <span>Inventaris Barang</span>
    </a>

    <a href="{{ route('kategori.index') }}"
       class="menu-item">
        <i class="bi bi-tags"></i>
        <span>Kategori</span>
    </a>

    <a href="{{ route('ruangan.index') }}"
       class="menu-item">
        <i class="bi bi-door-open"></i>
        <span>Ruangan</span>
    </a>

    <p class="menu-label">TRANSAKSI</p>

    <a href="{{ route('admin.peminjaman.index') }}"
       class="menu-item">
        <i class="bi bi-arrow-left-right"></i>
        <span>Peminjaman</span>
    </a>

    <a href="{{ route('admin.reservasi.index') }}"
       class="menu-item">
        <i class="bi bi-calendar-check"></i>
        <span>Reservasi</span>
    </a>
@endsection

@section('content')

<div class="inventory-page">
    {{-- TOOLBAR --}}
    <div class="inventory-toolbar">
        <div>
            <h5>Daftar Barang</h5>
            <p>Informasi lengkap barang yang tercatat dalam sistem.</p>
        </div>

        <a href="{{ route('barang.create') }}" class="inventory-add-button">
            <i class="bi bi-plus-lg"></i>
            Tambah Barang
        </a>
    </div>

    {{-- TABLE --}}
    <div class="inventory-table-card">

        <div class="inventory-table-header">
            <div>
                <i class="bi bi-box-seam"></i>
                <strong>Data Inventaris</strong>
            </div>

            <span>{{ $barang->count() }} data ditampilkan</span>
        </div>

        <form method="GET" action="{{ route('barang.index') }}" class="row g-2 p-3">
            <div class="col-md-8">
                <label for="q" class="visually-hidden">Cari barang</label>
                <input id="q" type="search" name="q" value="{{ $search }}"
                    class="form-control" placeholder="Cari kode, nama, atau kategori barang">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                @if($search !== '')
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
            @error('q')
                <div class="col-12 text-danger">{{ $message }}</div>
            @enderror
        </form>

        <div class="table-responsive">
            <table class="table inventory-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok Total</th>
                        <th>Stok Tersedia</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($barang as $b)
                        <tr>
                            <td>{{ $barang->firstItem() + $loop->index }}</td>

                            <td>
                                <span class="inventory-code">
                                    {{ $b->kode_barang }}
                                </span>
                            </td>

                            <td>
                                <strong class="inventory-name">
                                    {{ $b->nama_barang }}
                                </strong>
                            </td>

                            <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>

                            <td>{{ $b->stok_total }}</td>

                            <td>
                                <strong>{{ $b->stok_tersedia }}</strong>
                            </td>

                            <td>
                                <span class="inventory-condition">
                                    {{ $b->kondisi }}
                                </span>
                            </td>

                            <td>
                                <div class="inventory-actions">

                                    <a href="{{ route('barang.show', $b->id) }}"
                                       class="inventory-edit-button"
                                       title="Detail barang">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('barang.edit', $b->id) }}"
                                       class="inventory-edit-button"
                                       title="Edit barang">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('barang.destroy', $b->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inventory-delete-button"
                                                title="Hapus barang">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="inventory-empty">
                                    <i class="bi bi-inbox"></i>
                                    <strong>Belum ada data barang</strong>
                                    <span>Data inventaris yang ditambahkan akan muncul di sini.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

{{ $barang->links() }}

@endsection
