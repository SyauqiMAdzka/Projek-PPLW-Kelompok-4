
@extends('layout')

@section('title', 'Edit Kategori Barang')

@section('role-label', 'Administrator')
@section('page-heading', 'Edit Kategori')
@section('page-subtitle', 'Perbarui informasi kategori barang inventaris.')
@section('info-title', 'Edit Kategori Barang')
@section('info-description', 'Pastikan informasi kategori yang diperbarui sudah sesuai.')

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
<div class="inventory-form-page">

    <div class="inventory-form-heading">
        <div class="inventory-form-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <h5>Informasi Kategori</h5>
            <p>Ubah informasi kategori sesuai kebutuhan.</p>
        </div>
    </div>

    <div class="inventory-form-card">
        <form action="{{ route('kategori.update', $kategori->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="inventory-form-section">
                <h6>Detail Kategori</h6>
                <p>Perbarui nama dan deskripsi kategori.</p>

                <div class="mb-4">
                    <label class="inventory-label">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama_kategori"
                           class="form-control inventory-input @error('nama_kategori') is-invalid @enderror"
                           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                           required>

                    @error('nama_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="inventory-label">Deskripsi</label>

                    <textarea name="deskripsi"
                              class="form-control inventory-input @error('deskripsi') is-invalid @enderror"
                              rows="4"
                              placeholder="Masukkan deskripsi kategori (opsional)">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="inventory-form-footer">
                <a href="{{ route('kategori.index') }}" class="inventory-cancel-button">
                    Batal
                </a>

                <button type="submit" class="inventory-save-button">
                    <i class="bi bi-check-lg"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
