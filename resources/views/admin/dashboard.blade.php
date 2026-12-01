
@extends('layout')

@section('title', 'Dashboard Admin')

@section('content')

<h3>Dashboard Admin</h3>

<p class="text-muted">
    Selamat datang, {{ Auth::user()->nama }}.
</p>

<div class="row mt-4">

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Data Barang</h5>
                <p>Kelola inventaris barang kantor.</p>

                <a href="{{ route('barang.index') }}"
                   class="btn btn-primary mb-2">
                    Data Barang
                </a>

                <a href="{{ route('kategori.index') }}"
                   class="btn btn-outline-primary mb-2">
                    Data Kategori Barang
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Data Ruangan</h5>
                <p>Kelola data ruangan kantor.</p>

                <a href="{{ route('ruangan.index') }}"
                    class="btn btn-primary">
                    Data Ruangan
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Persetujuan</h5>
                <a href="{{ route('admin.reservasi.index') }}"
                    class="btn btn-primary">
                    Kelola Reservasi Ruangan
                </a>
                <p>Periksa pengajuan peminjaman dan reservasi.</p>
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-primary btn-sm">
                    Persetujuan Peminjaman
                </a>
                <a href="{{ route('admin.laporan.inventaris') }}" class="btn btn-outline-primary btn-sm">
                    Laporan Inventaris
                </a>
            </div>
        </div>
    </div>


</div>

@endsection
