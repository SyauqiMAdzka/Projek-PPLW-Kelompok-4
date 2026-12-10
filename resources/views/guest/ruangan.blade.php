
@extends('layout')

@section('title', 'Informasi Ruangan')
@section('role-label', 'Guest')
@section('page-heading', 'Informasi Ruangan')
@section('page-subtitle', 'Informasi ruangan aktif dan fasilitas yang tersedia')

@section('content')

<div class="container-fluid px-0">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Ruangan</h4>
            <p class="text-muted small mb-0">
                Lihat informasi ruangan yang berstatus aktif.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('availability.ruangan') }}" class="btn btn-outline-success">
                <i class="bi bi-calendar3 me-1"></i>
                Lihat Ketersediaan
            </a>
            <a href="{{ route('guest.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    {{-- Information --}}
    <div class="alert alert-info border-0 d-flex gap-2 align-items-center mb-4">
        <i class="bi bi-info-circle-fill"></i>
        <span class="small">
            Halaman ini menyediakan informasi ruangan. Pengajuan reservasi
            hanya tersedia melalui akun yang memiliki hak akses terkait.
        </span>
    </div>

    {{-- Room Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-2">
                    <i class="bi bi-building fs-5"></i>
                </div>

                <div>
                    <h6 class="fw-bold mb-0">Data Ruangan Aktif</h6>
                    <small class="text-muted">
                        Daftar fasilitas ruangan yang terdaftar dalam sistem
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
                            <th>Kode Ruangan</th>
                            <th>Nama Ruangan</th>
                            <th>Lokasi</th>
                            <th class="text-center">Kapasitas</th>
                            <th>Fasilitas</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ruangan as $index => $item)
                            <tr>
                                <td class="ps-4 text-muted">
                                    {{ $ruangan->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $item->kode_ruangan }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->nama_ruangan }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-geo-alt text-muted"></i>
                                        {{ $item->lokasi }}
                                    </div>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $item->kapasitas }} orang
                                    </span>
                                </td>

                                <td>
                                    @if($item->fasilitas)
                                        <span class="text-muted">
                                            <i class="bi bi-check2-circle text-success me-1"></i>
                                            {{ $item->fasilitas }}
                                        </span>
                                    @else
                                        <span class="text-muted">Belum ada informasi</span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-building fs-1 text-muted"></i>
                                    <p class="fw-semibold mt-2 mb-1">
                                        Belum Ada Ruangan Aktif
                                    </p>
                                    <small class="text-muted">
                                        Informasi ruangan belum tersedia.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        {{-- Pagination --}}
        @if($ruangan->hasPages())
            <div class="card-footer bg-white border-0 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Menampilkan {{ $ruangan->firstItem() }}–{{ $ruangan->lastItem() }}
                        dari {{ $ruangan->total() }} ruangan
                    </small>

                    {{ $ruangan->links() }}
                </div>
            </div>
        @endif

    </div>

</div>

@endsection
