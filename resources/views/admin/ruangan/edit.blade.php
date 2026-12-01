
@extends('layout')

@section('title', 'Edit Ruangan')

@section('role-label', 'Administrator')
@section('page-heading', 'Edit Ruangan')
@section('page-subtitle', 'Perbarui informasi ruangan yang tersimpan.')
@section('info-title', 'Edit Data Ruangan')
@section('info-description', 'Pastikan informasi ruangan yang diperbarui sudah sesuai.')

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
<div class="inventory-form-page">

    <div class="inventory-form-heading">
        <div class="inventory-form-icon">
            <i class="bi bi-pencil-square"></i>
        </div>
        <div>
            <h5>Informasi Ruangan</h5>
            <p>Perbarui informasi ruangan sesuai kebutuhan.</p>
        </div>
    </div>

    <div class="inventory-form-card">
        <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="inventory-form-section">
                <h6>Identitas Ruangan</h6>
                <p>Perbarui kode dan nama ruangan.</p>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="inventory-label">
                            Kode Ruangan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="kode_ruangan"
                               class="form-control inventory-input @error('kode_ruangan') is-invalid @enderror"
                               value="{{ old('kode_ruangan', $ruangan->kode_ruangan) }}"
                               required>
                        @error('kode_ruangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="inventory-label">
                            Nama Ruangan <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="nama_ruangan"
                               class="form-control inventory-input @error('nama_ruangan') is-invalid @enderror"
                               value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}"
                               required>
                        @error('nama_ruangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="inventory-label">
                        Lokasi <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="lokasi"
                           class="form-control inventory-input @error('lokasi') is-invalid @enderror"
                           value="{{ old('lokasi', $ruangan->lokasi) }}"
                           required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="inventory-form-section">
                <h6>Kapasitas dan Fasilitas</h6>
                <p>Perbarui kapasitas serta fasilitas yang tersedia.</p>

                <div class="mb-4">
                    <label class="inventory-label">
                        Kapasitas (orang) <span class="text-danger">*</span>
                    </label>
                    <input type="number"
                           name="kapasitas"
                           class="form-control inventory-input @error('kapasitas') is-invalid @enderror"
                           value="{{ old('kapasitas', $ruangan->kapasitas) }}"
                           min="1"
                           required>
                    @error('kapasitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="inventory-label">Fasilitas</label>
                    <textarea name="fasilitas"
                              class="form-control inventory-input @error('fasilitas') is-invalid @enderror"
                              rows="4"
                              placeholder="Masukkan fasilitas yang tersedia">{{ old('fasilitas', $ruangan->fasilitas) }}</textarea>
                    @error('fasilitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="inventory-form-section">
                <h6>Status Ruangan</h6>
                <p>Perbarui status ketersediaan ruangan.</p>

                <div class="mb-3">
                    <label class="inventory-label">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status"
                            class="form-select inventory-input @error('status') is-invalid @enderror"
                            required>
                        <option value="Aktif"
                            {{ old('status', $ruangan->status) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Tidak Aktif"
                            {{ old('status', $ruangan->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="inventory-form-footer">
                <a href="{{ route('ruangan.index') }}" class="inventory-cancel-button">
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
