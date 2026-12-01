
@extends('layout')

@section('title', 'Tambah Barang')
@section('role-label', 'Administrator')
@section('page-heading', 'Tambah Barang')
@section('page-subtitle', 'Tambahkan data barang baru ke dalam inventaris.')
@section('info-title', 'Tambah Inventaris')
@section('info-description', 'Lengkapi informasi barang yang akan dicatat.')

@section('sidebar-menu')
    <p class="menu-label">MENU UTAMA</p>
    <a href="{{ route('admin.dashboard') }}" class="menu-item">
        <i class="bi bi-grid"></i><span>Dashboard</span>
    </a>

    <p class="menu-label">MANAJEMEN DATA</p>
    <a href="{{ route('barang.index') }}" class="menu-item active">
        <i class="bi bi-box-seam"></i><span>Inventaris Barang</span>
    </a>
    <a href="{{ route('kategori.index') }}" class="menu-item">
        <i class="bi bi-tags"></i><span>Kategori</span>
    </a>
    <a href="{{ route('ruangan.index') }}" class="menu-item">
        <i class="bi bi-door-open"></i><span>Ruangan</span>
    </a>

    <p class="menu-label">TRANSAKSI</p>
    <a href="{{ route('admin.peminjaman.index') }}" class="menu-item">
        <i class="bi bi-arrow-left-right"></i><span>Peminjaman</span>
    </a>
    <a href="{{ route('admin.reservasi.index') }}" class="menu-item">
        <i class="bi bi-calendar-check"></i><span>Reservasi</span>
    </a>
@endsection

@section('content')

<div class="inventory-form-page">

    <div class="inventory-form-heading">
        <div class="inventory-form-icon">
            <i class="bi bi-box-seam"></i>
        </div>
        <div>
            <h5>Informasi Barang</h5>
            <p>Isi seluruh informasi sesuai data barang yang akan ditambahkan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="inventory-form-card">

        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div class="inventory-form-section">
                <h6>Identitas Barang</h6>
                <p>Masukkan kategori dan identitas barang.</p>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="inventory-label">Kategori Barang <span>*</span></label>
                        <select name="kategori_id" class="form-select inventory-input" required>
                            <option value="">Pilih kategori</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="inventory-label">Kode Barang <span>*</span></label>
                        <input type="text"
                               name="kode_barang"
                               class="form-control inventory-input"
                               value="{{ old('kode_barang') }}"
                               placeholder="Contoh: BRG-001"
                               required>
                        @error('kode_barang')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="inventory-label">Nama Barang <span>*</span></label>
                        <input type="text"
                               name="nama_barang"
                               class="form-control inventory-input"
                               value="{{ old('nama_barang') }}"
                               placeholder="Masukkan nama barang"
                               required>
                        @error('nama_barang')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="inventory-form-section">
                <h6>Informasi Stok dan Kondisi</h6>
                <p>Lengkapi jumlah stok dan kondisi barang.</p>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="inventory-label">Stok Total <span>*</span></label>
                        <input type="number"
                               name="stok_total"
                               class="form-control inventory-input"
                               value="{{ old('stok_total', 0) }}"
                               min="0"
                               required>
                        @error('stok_total')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="inventory-label">Kondisi <span>*</span></label>
                        <select name="kondisi" class="form-select inventory-input" required>
                            <option value="">Pilih kondisi</option>
                            @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisi)
                                <option value="{{ $kondisi }}"
                                    {{ old('kondisi') == $kondisi ? 'selected' : '' }}>
                                    {{ $kondisi }}
                                </option>
                            @endforeach
                        </select>
                        @error('kondisi')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="inventory-form-footer">
                <span><i class="bi bi-info-circle"></i> Tanda (*) wajib diisi.</span>

                <div>
                    <a href="{{ route('barang.index') }}" class="inventory-cancel-button">
                        Batal
                    </a>
                    <button type="submit" class="inventory-save-button">
                        <i class="bi bi-check-lg"></i> Simpan Barang
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

@endsection
