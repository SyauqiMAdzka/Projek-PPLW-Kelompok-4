
@extends('layout')

@section('title', 'Riwayat Peminjaman')

@section('navbar-color', 'bg-success')

@section('content')

<div class="container-fluid px-0">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Riwayat Peminjaman</h3>
            <p class="text-muted mb-0">
                Pantau pengajuan dan perkembangan proses peminjaman barang.
            </p>
        </div>

        <a href="{{ route('staff.peminjaman.create') }}"
           class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>
            Ajukan Peminjaman
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- INFORMASI JUMLAH --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success-subtle text-success p-3">
                        <i class="bi bi-clipboard-check fs-4"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Total Pengajuan</div>
                        <h4 class="fw-bold mb-0">
                            {{ $peminjaman->total() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary-subtle text-primary p-3">
                        <i class="bi bi-box-seam fs-4"></i>
                    </div>

                    <div>
                        <div class="text-muted small">Pengajuan pada Halaman Ini</div>
                        <h4 class="fw-bold mb-0">
                            {{ $peminjaman->count() }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DAFTAR PEMINJAMAN --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-clock-history text-success me-2"></i>
                Daftar Pengajuan Saya
            </h5>

            <small class="text-muted">
                Berikut daftar peminjaman barang yang pernah kamu ajukan.
            </small>
        </div>

        <div class="card-body p-0">

            @if($peminjaman->count() > 0)

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No.</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Jadwal Peminjaman</th>
                                <th>Keperluan</th>
                                <th>Barang</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($peminjaman as $item)

                                @php
                                    $statusClass = match($item->status) {
                                        'Menunggu' => 'text-bg-warning',
                                        'Disetujui' => 'text-bg-success',
                                        'Ditolak' => 'text-bg-danger',
                                        'Diproses' => 'text-bg-primary',
                                        'Selesai' => 'text-bg-secondary',
                                        default => 'text-bg-light',
                                    };
                                @endphp

                                <tr>

                                    {{-- NOMOR --}}
                                    <td class="ps-4 text-muted">
                                        {{ $peminjaman->firstItem() + $loop->index }}
                                    </td>

                                    {{-- TANGGAL PENGAJUAN --}}
                                    <td>
                                        <div class="fw-semibold">
                                            {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d M Y') }}
                                        </div>

                                        <small class="text-muted">
                                            Pengajuan
                                        </small>
                                    </td>

                                    {{-- JADWAL --}}
                                    <td>
                                        <div class="small">
                                            <i class="bi bi-calendar-event text-success me-1"></i>
                                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                                        </div>

                                        <div class="small text-muted mt-1">
                                            <i class="bi bi-calendar-check me-1"></i>
                                            s/d {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                        </div>
                                    </td>

                                    {{-- KEPERLUAN --}}
                                    <td>
                                        <div class="text-wrap" style="min-width: 130px; max-width: 220px;">
                                            {{ $item->keperluan }}
                                        </div>
                                    </td>

                                    {{-- BARANG --}}
                                    <td>
                                        <div class="d-flex flex-column gap-1"
                                             style="min-width: 150px;">

                                            @foreach($item->detailPeminjaman as $detail)
                                                <div class="small">
                                                    <i class="bi bi-box-seam text-muted me-1"></i>
                                                    {{ $detail->barang->nama_barang }}

                                                    <span class="text-muted">
                                                        ({{ $detail->jumlah }} unit)
                                                    </span>
                                                </div>
                                            @endforeach

                                        </div>
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="badge rounded-pill {{ $statusClass }} px-3 py-2">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="text-center pe-4">
                                        <a href="{{ route('staff.peminjaman.show', $item) }}"
                                           class="btn btn-sm btn-outline-success text-nowrap">

                                            <i class="bi bi-eye me-1"></i>
                                            Detail & Histori

                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="text-center py-5 px-3">

                    <div class="mb-3">
                        <i class="bi bi-inbox text-muted"
                           style="font-size: 3.5rem;"></i>
                    </div>

                    <h5 class="fw-bold">Belum Ada Pengajuan</h5>

                    <p class="text-muted mb-3">
                        Kamu belum pernah mengajukan peminjaman barang.
                        Silakan buat pengajuan pertama.
                    </p>

                    <a href="{{ route('staff.peminjaman.create') }}"
                       class="btn btn-success">

                        <i class="bi bi-plus-circle me-1"></i>
                        Ajukan Peminjaman

                    </a>

                </div>

            @endif

        </div>

        {{-- PAGINATION --}}
        @if($peminjaman->hasPages())
            <div class="card-footer bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <small class="text-muted">
                        Menampilkan {{ $peminjaman->firstItem() }}
                        sampai {{ $peminjaman->lastItem() }}
                        dari {{ $peminjaman->total() }} pengajuan
                    </small>

                    {{ $peminjaman->links() }}

                </div>
            </div>
        @endif

    </div>

</div>

@endsection
