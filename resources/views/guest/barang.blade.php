
@extends('layout')

@section('title', 'Inventaris Barang')
@section('role-label', 'Guest')
@section('page-heading', 'Inventaris Barang')
@section('page-subtitle', 'Informasi daftar barang dan ketersediaan inventaris')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Inventaris</h4>
            <p class="text-muted small mb-0">
                Informasi barang inventaris yang tersedia dalam sistem.
            </p>
        </div>

        <a href="{{ route('guest.dashboard') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Information --}}
    <div class="alert alert-info border-0 d-flex gap-2 align-items-center mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <span class="small">
            Halaman ini hanya menyediakan akses untuk melihat informasi inventaris.
        </span>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                    <i class="bi bi-box-seam fs-5"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-0">Data Barang</h6>
                    <small class="text-muted">
                        Daftar barang inventaris
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th class="text-center">Stok Tersedia</th>
                            <th>Kondisi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($barang as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $barang->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $item->kode_barang }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->nama_barang }}
                                </td>

                                <td>
                                    {{ $item->kategori->nama_kategori ?? '-' }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                        {{ $item->stok_tersedia }}
                                    </span>
                                </td>

                                <td>
                                    @php
                                        $kondisi = strtolower($item->kondisi ?? '');
                                    @endphp

                                    @if($kondisi === 'baik')
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            {{ $item->kondisi }}
                                        </span>
                                    @elseif($kondisi === 'rusak ringan')
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            {{ $item->kondisi }}
                                        </span>
                                    @elseif($kondisi === 'rusak berat')
                                        <span class="badge bg-danger bg-opacity-10 text-danger">
                                            {{ $item->kondisi }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                            {{ $item->kondisi ?? '-' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="fw-semibold mt-2 mb-1">
                                        Belum Ada Data Barang
                                    </p>
                                    <small class="text-muted">
                                        Data inventaris belum tersedia.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Pagination --}}
        @if($barang->hasPages())
            <div class="card-footer bg-white border-0 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $barang->firstItem() }}–{{ $barang->lastItem() }}
                        dari {{ $barang->total() }} barang
                    </small>

                    {{ $barang->links() }}
                </div>
            </div>
        @endif

    </div>

</div>

@endsection
