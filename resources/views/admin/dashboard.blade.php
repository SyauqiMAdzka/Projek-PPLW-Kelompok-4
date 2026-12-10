
@extends('layout')

@section('title', 'Dashboard Admin')

@section('role-label', 'Administrator')
@section('page-heading', 'Dashboard Administrator')
@section('page-subtitle', 'Pantau dan kelola seluruh aktivitas sistem inventaris.')

@section('info-title', 'Panel Administrator')
@section('info-description', 'Pusat pengelolaan data inventaris, peminjaman barang, dan reservasi ruangan.')

@section('content')
<div class="admin-dashboard">

    {{-- WELCOME --}}
    <section class="admin-welcome">
        <div class="admin-welcome-content">
            <span class="admin-welcome-label">
                <i class="bi bi-shield-check"></i>
                ADMINISTRATOR PANEL
            </span>

            <h3>Selamat datang, {{ Auth::user()->nama }}!</h3>

            <p>
                Kelola inventaris, pantau pengajuan peminjaman,
                dan awasi reservasi ruangan melalui satu dashboard.
            </p>

            <a href="{{ route('barang.index') }}" class="admin-welcome-button">
                Kelola Inventaris
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="admin-welcome-art">
            <i class="bi bi-person-workspace"></i>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="admin-dashboard-section">
        <div class="admin-section-heading">
            <div>
                <h5>Ringkasan Sistem</h5>
                <p>Gambaran umum data dan aktivitas inventaris.</p>
            </div>
            <span class="admin-section-tag">
                <i class="bi bi-bar-chart"></i>
                Overview
            </span>
        </div>

        <div class="admin-stat-grid">

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <div class="admin-stat-icon admin-stat-blue">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <span class="admin-stat-caption">MASTER DATA</span>
                </div>
                <h3>{{ number_format($stats['totalBarang']) }}</h3>
                <p>Total Inventaris Barang</p>
                <a href="{{ route('barang.index') }}">
                    Lihat data barang <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <div class="admin-stat-icon admin-stat-orange">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <span class="admin-stat-caption">TRANSAKSI</span>
                </div>
                <h3>{{ number_format($stats['totalPeminjaman']) }}</h3>
                <p>Total Peminjaman</p>
                <small class="text-warning">{{ number_format($stats['peminjamanMenunggu']) }} menunggu keputusan</small>
                <a href="{{ route('admin.peminjaman.index') }}">
                    Lihat peminjaman <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <div class="admin-stat-icon admin-stat-green">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <span class="admin-stat-caption">TRANSAKSI</span>
                </div>
                <h3>{{ number_format($stats['totalReservasi']) }}</h3>
                <p>Total Reservasi Ruangan</p>
                <small class="text-warning">{{ number_format($stats['reservasiMenunggu']) }} menunggu keputusan</small>
                <a href="{{ route('admin.reservasi.index') }}">
                    Lihat reservasi <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="admin-stat-card">
                <div class="admin-stat-top">
                    <div class="admin-stat-icon admin-stat-purple">
                        <i class="bi bi-door-open"></i>
                    </div>
                    <span class="admin-stat-caption">FASILITAS</span>
                </div>
                <h3>{{ number_format($stats['totalRuangan']) }}</h3>
                <p>Total Ruangan</p>
                <small class="text-muted">{{ number_format($stats['ruanganAktif']) }} ruangan aktif</small>
                <a href="{{ route('ruangan.index') }}">
                    Lihat data ruangan <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </div>
    </section>

    {{-- AKTIVITAS DAN STATUS --}}
    <section class="admin-dashboard-section">
        <div class="admin-section-heading">
            <div>
                <h5>Monitoring Sistem</h5>
                <p>Pantau aktivitas dan kondisi inventaris.</p>
            </div>
        </div>

        <div class="admin-monitor-grid">

            <div class="admin-panel-card">
                <div class="admin-panel-heading">
                    <div>
                        <h6>Aktivitas Peminjaman</h6>
                        <p>Ringkasan aktivitas pengajuan peminjaman.</p>
                    </div>
                    <span class="admin-panel-icon">
                        <i class="bi bi-graph-up"></i>
                    </span>
                </div>

                <div class="admin-monitor-list">
                    @forelse($loanStatusCounts as $statusCount)
                        <div class="admin-monitor-row">
                            <span>{{ $statusCount->status }}</span>
                            <strong>{{ number_format($statusCount->total) }}</strong>
                        </div>
                    @empty
                        <div class="admin-empty-state">
                            <div class="admin-empty-icon"><i class="bi bi-inbox"></i></div>
                            <h6>Belum Ada Peminjaman</h6>
                            <p>Pengajuan peminjaman akan diringkas di sini setelah Staff mengirim pengajuan.</p>
                        </div>
                    @endforelse
                    <div class="admin-monitor-row admin-monitor-row-total">
                        <span>Stok tersedia</span>
                        <strong>{{ number_format($stats['stokTersedia']) }} / {{ number_format($stats['totalUnit']) }} unit</strong>
                    </div>
                </div>
            </div>

            <div class="admin-panel-card">
                <div class="admin-panel-heading">
                    <div>
                        <h6>Status Inventaris</h6>
                        <p>Ringkasan kondisi barang.</p>
                    </div>
                    <span class="admin-panel-icon">
                        <i class="bi bi-pie-chart"></i>
                    </span>
                </div>

                <div class="admin-monitor-list">
                    <div class="admin-monitor-row">
                        <span>Stok habis</span>
                        <strong class="{{ $stats['stokHabis'] > 0 ? 'text-danger' : 'text-success' }}">
                            {{ number_format($stats['stokHabis']) }} jenis barang
                        </strong>
                    </div>
                    @forelse($inventoryConditions as $condition)
                        <div class="admin-monitor-row">
                            <span>Kondisi {{ $condition->kondisi }}</span>
                            <strong>{{ number_format($condition->total) }} jenis</strong>
                        </div>
                    @empty
                        <div class="admin-empty-state">
                            <div class="admin-empty-icon"><i class="bi bi-boxes"></i></div>
                            <h6>Belum Ada Data Inventaris</h6>
                            <p>Tambahkan barang untuk melihat ringkasan kondisi dan ketersediaan stok.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>

    {{-- AKSES CEPAT --}}
    <section class="admin-dashboard-section">
        <div class="admin-section-heading">
            <div>
                <h5>Akses Cepat</h5>
                <p>Menu yang sering digunakan Administrator.</p>
            </div>
        </div>

        <div class="admin-quick-grid">

            <a href="{{ route('barang.index') }}" class="admin-quick-card">
                <span class="admin-quick-icon admin-stat-blue">
                    <i class="bi bi-box-seam"></i>
                </span>
                <span>
                    <strong>Data Barang</strong>
                    <small>Kelola inventaris</small>
                </span>
                <i class="bi bi-arrow-up-right admin-quick-arrow"></i>
            </a>

            <a href="{{ route('kategori.index') }}" class="admin-quick-card">
                <span class="admin-quick-icon admin-stat-orange">
                    <i class="bi bi-tags"></i>
                </span>
                <span>
                    <strong>Kategori Barang</strong>
                    <small>Kelola kategori</small>
                </span>
                <i class="bi bi-arrow-up-right admin-quick-arrow"></i>
            </a>

            <a href="{{ route('admin.peminjaman.index') }}" class="admin-quick-card">
                <span class="admin-quick-icon admin-stat-green">
                    <i class="bi bi-clipboard-check"></i>
                </span>
                <span>
                    <strong>Peminjaman</strong>
                    <small>Periksa pengajuan</small>
                </span>
                <i class="bi bi-arrow-up-right admin-quick-arrow"></i>
            </a>

            <a href="{{ route('admin.reservasi.index') }}" class="admin-quick-card">
                <span class="admin-quick-icon admin-stat-purple">
                    <i class="bi bi-calendar-check"></i>
                </span>
                <span>
                    <strong>Reservasi</strong>
                    <small>Kelola reservasi</small>
                </span>
                <i class="bi bi-arrow-up-right admin-quick-arrow"></i>
            </a>

        </div>
    </section>

    {{-- PENGAJUAN TERBARU --}}
    <section class="admin-panel-card admin-dashboard-section">
        <div class="admin-panel-heading">
            <div>
                <h6>Pengajuan Peminjaman Terbaru</h6>
                <p>Daftar pengajuan peminjaman barang dari Staff.</p>
            </div>

            <a href="{{ route('admin.peminjaman.index') }}" class="admin-view-all">
                Lihat semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-dashboard-table">
                <thead>
                    <tr>
                        <th>Nama Peminjam</th>
                        <th>Barang</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestPeminjaman as $item)
                        <tr>
                            <td>{{ $item->user->nama ?? 'Pengguna tidak tersedia' }}</td>
                            <td>
                                {{ $item->detailPeminjaman->take(2)->map(fn ($detail) => $detail->barang->nama_barang ?? 'Barang dihapus')->implode(', ') }}
                                @if($item->detailPeminjaman->count() > 2)
                                    <span class="text-muted">+{{ $item->detailPeminjaman->count() - 2 }} lainnya</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d M Y, H:i') }}</td>
                            <td><span class="badge text-bg-light border">{{ $item->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="admin-table-empty"><i class="bi bi-inbox"></i><span>Belum ada pengajuan peminjaman.</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- RESERVASI TERBARU --}}
    <section class="admin-panel-card admin-dashboard-section">
        <div class="admin-panel-heading">
            <div>
                <h6>Reservasi Ruangan Terbaru</h6>
                <p>Daftar pengajuan reservasi ruangan.</p>
            </div>

            <a href="{{ route('admin.reservasi.index') }}" class="admin-view-all">
                Lihat semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-dashboard-table">
                <thead>
                    <tr>
                        <th>Nama Pemohon</th>
                        <th>Ruangan</th>
                        <th>Tanggal Reservasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestReservasi as $item)
                        <tr>
                            <td>{{ $item->user->nama ?? 'Pengguna tidak tersedia' }}</td>
                            <td>{{ $item->ruangan->nama_ruangan ?? 'Ruangan tidak tersedia' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }} · {{ substr((string) $item->jam_mulai, 0, 5) }}–{{ substr((string) $item->jam_selesai, 0, 5) }}</td>
                            <td><span class="badge text-bg-light border">{{ $item->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="admin-table-empty"><i class="bi bi-inbox"></i><span>Belum ada pengajuan reservasi.</span></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
