
@extends('layout')

@section('title', 'Detail & Histori Peminjaman')
@section('navbar-color', 'bg-success')

@section('content')

@php
    $statusClass = match($peminjaman->status) {
        'Menunggu' => 'text-bg-warning',
        'Disetujui' => 'text-bg-success',
        'Ditolak' => 'text-bg-danger',
        'Diproses' => 'text-bg-primary',
        'Selesai' => 'text-bg-secondary',
        default => 'text-bg-light text-dark',
    };
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <a href="{{ route('staff.peminjaman.index') }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Riwayat
        </a>

        <h3 class="fw-bold mb-1">Detail Peminjaman #{{ $peminjaman->id }}</h3>
        <p class="text-muted mb-0">
            Lihat perkembangan pengajuan dan histori peminjaman barang.
        </p>
    </div>

    <div>
        <span class="text-muted small d-block mb-1">Status Saat Ini</span>
        <span class="badge {{ $statusClass }} px-3 py-2">
            {{ $peminjaman->status }}
        </span>
    </div>
</div>

{{-- RINGKASAN PENGAJUAN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-info-circle text-success me-2"></i>
            Ringkasan Pengajuan
        </h5>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="text-muted small mb-1">Nomor Pengajuan</div>
                <div class="fw-semibold">#{{ $peminjaman->id }}</div>
            </div>

            <div class="col-md-4">
                <div class="text-muted small mb-1">Tanggal Pengajuan</div>
                <div class="fw-semibold">
                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('d M Y, H:i') }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="text-muted small mb-1">Diajukan oleh</div>
                <div class="fw-semibold">{{ $peminjaman->user->nama }}</div>
            </div>

            <div class="col-md-4">
                <div class="text-muted small mb-1">Jumlah Jenis Barang</div>
                <div class="fw-semibold">
                    {{ $peminjaman->detailPeminjaman->count() }} jenis barang
                </div>
            </div>

            <div class="col-12">
                <div class="text-muted small mb-1">Keperluan</div>
                <div class="fw-semibold">{{ $peminjaman->keperluan }}</div>
            </div>
        </div>
    </div>
</div>

{{-- TIMELINE --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-4">
            <i class="bi bi-clock-history text-success me-2"></i>
            Timeline Peminjaman
        </h5>

        {{-- TAHAP 1: PENGAJUAN --}}
        <div class="staff-timeline-item">
            <div class="staff-timeline-marker bg-success">
                <i class="bi bi-file-earmark-text"></i>
            </div>

            <div class="staff-timeline-content">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <span class="text-success small fw-semibold">TAHAP 01</span>
                        <h6 class="fw-bold mb-0">Pengajuan Peminjaman</h6>
                    </div>

                    <span class="badge text-bg-success">Telah Diajukan</span>
                </div>

                <p class="text-muted small mb-3">
                    Diajukan oleh <strong>{{ $peminjaman->user->nama }}</strong> pada
                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('d M Y pukul H:i') }}.
                </p>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Barang</th>
                                <th>Diminta</th>
                                <th>Diserahkan</th>
                                <th>Dikembalikan</th>
                                <th>Status Barang</th>
                                <th>Jadwal Peminjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman->detailPeminjaman as $detail)
                                @php
                                    $jumlahDiserahkan = $detail->detailSerahTerima->sum('jumlah_diserahkan');
                                    $jumlahDikembalikan = $detail->detailSerahTerima->sum(
                                        fn ($serahTerima) => $serahTerima->detailPengembalian->sum('jumlah_dikembalikan')
                                    );
                                    $statusBarang = match (true) {
                                        $peminjaman->status === 'Ditolak' => 'Ditolak',
                                        $jumlahDiserahkan === 0 && $peminjaman->status === 'Menunggu' => 'Menunggu persetujuan',
                                        $jumlahDiserahkan === 0 => 'Menunggu serah-terima',
                                        $jumlahDikembalikan >= $jumlahDiserahkan && $jumlahDiserahkan >= $detail->jumlah => 'Selesai',
                                        $jumlahDikembalikan > 0 => 'Pengembalian sebagian',
                                        $jumlahDiserahkan < $detail->jumlah => 'Serah-terima sebagian',
                                        default => 'Sedang dipinjam',
                                    };
                                @endphp
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $detail->barang->nama_barang }}
                                    </td>
                                    <td>{{ $detail->jumlah }} unit</td>
                                    <td>{{ $jumlahDiserahkan }} / {{ $detail->jumlah }} unit</td>
                                    <td>{{ $jumlahDikembalikan }} / {{ $jumlahDiserahkan }} unit</td>
                                    <td><span class="badge text-bg-light border">{{ $statusBarang }}</span></td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($detail->tanggal_pinjam)->format('d M Y') }}
                                        <span class="text-muted">sampai</span>
                                        {{ \Carbon\Carbon::parse($detail->tanggal_kembali)->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- TAHAP 2: PERSETUJUAN --}}
        <div class="staff-timeline-item">
            <div class="staff-timeline-marker
                {{ $peminjaman->persetujuanPeminjaman->isNotEmpty() ? 'bg-success' : 'bg-secondary' }}">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <div class="staff-timeline-content">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <span class="text-success small fw-semibold">TAHAP 02</span>
                        <h6 class="fw-bold mb-0">Persetujuan Admin</h6>
                    </div>

                    @if($peminjaman->persetujuanPeminjaman->isNotEmpty())
                        <span class="badge text-bg-success">Telah Diproses</span>
                    @elseif($peminjaman->status === 'Ditolak')
                        <span class="badge text-bg-danger">Ditolak</span>
                    @else
                        <span class="badge text-bg-warning">Menunggu</span>
                    @endif
                </div>

                @forelse($peminjaman->persetujuanPeminjaman as $persetujuan)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                            <strong>{{ $persetujuan->keputusan }}</strong>

                            <span class="text-muted small">
                                {{ $persetujuan->diproses_at
                                    ? \Carbon\Carbon::parse($persetujuan->diproses_at)->format('d M Y H:i')
                                    : '-' }}
                            </span>
                        </div>

                        <div class="small text-muted mb-2">
                            Diproses oleh:
                            <strong>{{ $persetujuan->admin->nama ?? 'Admin' }}</strong>
                        </div>

                        <div class="small">
                            <strong>Catatan Admin:</strong>
                            {{ $persetujuan->catatan ?: 'Tidak ada catatan.' }}
                        </div>
                    </div>
                @empty
                    <div class="alert alert-light border mb-0">
                        <i class="bi bi-hourglass-split me-2"></i>
                        Belum ada keputusan dari Admin. Pengajuan sedang menunggu pemeriksaan.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAHAP 3: SERAH TERIMA --}}
        <div class="staff-timeline-item">
            <div class="staff-timeline-marker
                {{ $peminjaman->serahTerima->isNotEmpty() ? 'bg-success' : 'bg-secondary' }}">
                <i class="bi bi-box-seam"></i>
            </div>

            <div class="staff-timeline-content">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <span class="text-success small fw-semibold">TAHAP 03</span>
                        <h6 class="fw-bold mb-0">Serah Terima Barang</h6>
                    </div>

                    @if($peminjaman->serahTerima->isNotEmpty())
                        <span class="badge text-bg-success">Ada Serah Terima</span>
                    @else
                        <span class="badge text-bg-secondary">Belum Dilakukan</span>
                    @endif
                </div>

                @forelse($peminjaman->serahTerima as $serahTerima)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="mb-2">
                            <strong>Serah Terima</strong>
                            <span class="text-muted small ms-2">
                                {{ \Carbon\Carbon::parse($serahTerima->tanggal_serah)->format('d M Y H:i') }}
                            </span>
                        </div>

                        <div class="small text-muted mb-2">
                            Dicatat oleh:
                            <strong>{{ $serahTerima->admin->nama ?? 'Admin' }}</strong>
                        </div>

                        <div class="small mb-3">
                            <strong>Catatan:</strong>
                            {{ $serahTerima->catatan ?: 'Tidak ada catatan.' }}
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Barang</th>
                                        <th>Jumlah Diserahkan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($serahTerima->detailSerahTerima as $detail)
                                        <tr>
                                            <td>
                                                {{ $detail->detailPeminjaman->barang->nama_barang }}
                                            </td>
                                            <td>{{ $detail->jumlah_diserahkan }} unit</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-light border mb-0">
                        <i class="bi bi-box me-2"></i>
                        Belum ada proses serah terima barang oleh Admin.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- TAHAP 4: PENGEMBALIAN --}}
        <div class="staff-timeline-item staff-timeline-last">
            <div class="staff-timeline-marker
                {{ $peminjaman->pengembalian->isNotEmpty() ? 'bg-success' : 'bg-secondary' }}">
                <i class="bi bi-arrow-return-left"></i>
            </div>

            <div class="staff-timeline-content">
                <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                    <div>
                        <span class="text-success small fw-semibold">TAHAP 04</span>
                        <h6 class="fw-bold mb-0">Pengembalian Barang</h6>
                    </div>

                    @if($peminjaman->status === 'Selesai')
                        <span class="badge text-bg-success">Selesai</span>
                    @elseif($peminjaman->pengembalian->isNotEmpty())
                        <span class="badge text-bg-primary">Dalam Proses</span>
                    @else
                        <span class="badge text-bg-secondary">Belum Dilakukan</span>
                    @endif
                </div>

                @forelse($peminjaman->pengembalian as $pengembalian)
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="mb-2">
                            <strong>Pengembalian</strong>
                            <span class="text-muted small ms-2">
                                {{ \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d M Y H:i') }}
                            </span>
                        </div>

                        <div class="small text-muted mb-2">
                            Dicatat oleh:
                            <strong>{{ $pengembalian->admin->nama ?? 'Admin' }}</strong>
                        </div>

                        <div class="small mb-3">
                            <strong>Catatan:</strong>
                            {{ $pengembalian->catatan ?: 'Tidak ada catatan.' }}
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Barang</th>
                                        <th>Jumlah Dikembalikan</th>
                                        <th>Kondisi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pengembalian->detailPengembalian as $detail)
                                        <tr>
                                            <td>
                                                {{ $detail->detailSerahTerima->detailPeminjaman->barang->nama_barang }}
                                            </td>
                                            <td>{{ $detail->jumlah_dikembalikan }} unit</td>
                                            @php
                                                $conditionClass = match ($detail->kondisi_kembali) {
                                                    'Baik' => 'text-bg-success',
                                                    'Rusak Ringan' => 'text-bg-warning',
                                                    'Rusak Berat', 'Hilang' => 'text-bg-danger',
                                                    default => 'text-bg-secondary',
                                                };
                                            @endphp
                                            <td><span class="badge {{ $conditionClass }}">{{ $detail->kondisi_kembali }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-light border mb-0">
                        <i class="bi bi-arrow-return-left me-2"></i>
                        Belum ada proses pengembalian barang yang dicatat oleh Admin.
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection
