
@extends('layout')

@section('title', 'Detail Peminjaman')

@section('role-label', 'Administrator')
@section('page-heading', 'Detail Peminjaman')
@section('page-subtitle', 'Periksa pengajuan, proses serah terima, dan pengembalian barang.')
@section('info-title', 'Detail Peminjaman Barang')
@section('info-description', 'Kelola proses peminjaman mulai dari persetujuan hingga pengembalian barang.')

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

    <a href="{{ route('ruangan.index') }}" class="menu-item">
        <i class="bi bi-door-open"></i>
        <span>Data Ruangan</span>
    </a>

    <a href="{{ route('admin.peminjaman.index') }}" class="menu-item active">
        <i class="bi bi-arrow-left-right"></i>
        <span>Peminjaman</span>
    </a>

    <a href="{{ route('admin.reservasi.index') }}" class="menu-item">
        <i class="bi bi-calendar-check"></i>
        <span>Reservasi</span>
    </a>
@endsection

@section('content')
<div class="loan-detail-page">

    <a href="{{ route('admin.peminjaman.index') }}" class="loan-back-button">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Daftar Peminjaman
    </a>

    {{-- INFORMASI UTAMA --}}
    <div class="loan-detail-card">
        <div class="loan-detail-heading">
            <div>
                <span class="loan-detail-eyebrow">INFORMASI PENGAJUAN</span>
                <h5>Pengajuan #{{ $peminjaman->id }}</h5>
                <p>Informasi Staff dan jadwal peminjaman barang</p>
            </div>

            @if($peminjaman->status === 'Menunggu')
                <span class="loan-status loan-status-pending">
                    <i class="bi bi-clock"></i> Menunggu
                </span>
            @elseif($peminjaman->status === 'Disetujui')
                <span class="loan-status loan-status-approved">
                    <i class="bi bi-check-circle"></i> Disetujui
                </span>
            @elseif($peminjaman->status === 'Ditolak')
                <span class="loan-status loan-status-rejected">
                    <i class="bi bi-x-circle"></i> Ditolak
                </span>
            @elseif($peminjaman->status === 'Diproses')
                <span class="loan-status loan-status-processing">
                    <i class="bi bi-arrow-repeat"></i> Diproses
                </span>
            @else
                <span class="loan-status loan-status-other">
                    {{ $peminjaman->status }}
                </span>
            @endif
        </div>

        <div class="loan-info-grid">
            <div class="loan-info-item">
                <span class="loan-info-label">
                    <i class="bi bi-person"></i> Nama Staff
                </span>
                <strong>{{ $peminjaman->user->nama }}</strong>
            </div>

            <div class="loan-info-item">
                <span class="loan-info-label">
                    <i class="bi bi-calendar-plus"></i> Tanggal Pengajuan
                </span>
                <strong>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('d M Y, H:i') }}</strong>
            </div>

            <div class="loan-info-item">
                <span class="loan-info-label">
                    <i class="bi bi-calendar-check"></i> Tanggal Pinjam
                </span>
                <strong>{{ $peminjaman->tanggal_pinjam }}</strong>
            </div>

            <div class="loan-info-item">
                <span class="loan-info-label">
                    <i class="bi bi-calendar-x"></i> Tanggal Kembali
                </span>
                <strong>{{ $peminjaman->tanggal_kembali }}</strong>
            </div>

            <div class="loan-info-item loan-info-full">
                <span class="loan-info-label">
                    <i class="bi bi-card-text"></i> Keperluan
                </span>
                <strong>{{ $peminjaman->keperluan }}</strong>
            </div>
        </div>
    </div>

    {{-- DETAIL BARANG --}}
    <div class="loan-detail-card">
        <div class="loan-section-heading">
            <div>
                <h5>Detail Barang</h5>
                <p>Daftar barang yang diajukan untuk dipinjam</p>
            </div>
            <i class="bi bi-box-seam"></i>
        </div>

        <div class="table-responsive">
            <table class="table loan-detail-table">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Jadwal Pinjam</th>
                        <th>Stok Tersedia Saat Ini</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman->detailPeminjaman as $detail)
                        <tr>
                            <td class="fw-semibold">
                                {{ $detail->barang->nama_barang }}
                            </td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>
                                {{ $detail->tanggal_pinjam }}
                                <span class="text-muted">s/d</span>
                                {{ $detail->tanggal_kembali }}
                            </td>
                            <td>{{ $detail->barang->stok_tersedia }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- PERSETUJUAN --}}
    @if($peminjaman->status === 'Menunggu')
        <div class="loan-detail-card">
            <div class="loan-section-heading">
                <div>
                    <h5>Keputusan Persetujuan</h5>
                    <p>Periksa pengajuan sebelum memberikan keputusan</p>
                </div>
                <i class="bi bi-clipboard-check"></i>
            </div>

            @if($adaKekuranganStok)
                <div class="loan-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Perhatian: Stok belum mencukupi</strong>
                        <p>
                            Ada barang yang stoknya belum mencukupi. Persetujuan dapat dilanjutkan setelah konfirmasi dengan Staff, tetapi catatan konfirmasi wajib diisi. Barang dapat diserahkan bertahap sesuai stok yang tersedia.
                        </p>
                    </div>
                </div>
            @endif

            <div class="loan-decision-grid">
                <div class="loan-action-panel loan-approve-panel">
                    <div class="loan-action-title">
                        <i class="bi bi-check-circle"></i>
                        <h6>Setujui Pengajuan</h6>
                    </div>

                    <form action="{{ route('admin.peminjaman.approve', $peminjaman) }}" method="POST">
                        @csrf

                        <label for="catatan-setuju" class="loan-form-label">
                            Catatan persetujuan
                        </label>

                        <textarea
                            id="catatan-setuju"
                            name="catatan"
                            class="form-control loan-textarea mb-3"
                            rows="4"
                            placeholder="Jika stok kurang, catat konfirmasi dengan Staff."
                        >{{ old('catatan') }}</textarea>

                        <button type="submit" class="loan-submit-button loan-submit-approve">
                            <i class="bi bi-check-lg"></i>
                            Setujui Peminjaman
                        </button>
                    </form>
                </div>

                <div class="loan-action-panel loan-reject-panel">
                    <div class="loan-action-title">
                        <i class="bi bi-x-circle"></i>
                        <h6>Tolak Pengajuan</h6>
                    </div>

                    <form action="{{ route('admin.peminjaman.reject', $peminjaman) }}" method="POST">
                        @csrf

                        <label for="catatan-tolak" class="loan-form-label">
                            Catatan penolakan
                            <span>(opsional)</span>
                        </label>

                        <textarea
                            id="catatan-tolak"
                            name="catatan"
                            class="form-control loan-textarea mb-3"
                            rows="4"
                            placeholder="Tuliskan alasan penolakan jika diperlukan."
                        >{{ old('catatan') }}</textarea>

                        <button type="submit" class="loan-submit-button loan-submit-reject">
                            <i class="bi bi-x-lg"></i>
                            Tolak Peminjaman
                        </button>
                    </form>
                </div>
            </div>
        </div>

    {{-- SERAH TERIMA --}}
    @elseif($peminjaman->status === 'Disetujui')
        @if($persetujuan = $peminjaman->persetujuanPeminjaman->first())
            <div class="loan-history-note">
                <i class="bi bi-check-circle-fill"></i>
                <div>
                    <strong>Pengajuan telah disetujui</strong>
                    <p>
                        Disetujui oleh {{ $persetujuan->admin->nama }}
                        pada {{ $persetujuan->diproses_at }}.
                    </p>
                    @if($persetujuan->catatan)
                        <p>Catatan: {{ $persetujuan->catatan }}</p>
                    @endif
                </div>
            </div>
        @endif

        <div class="loan-detail-card">
            <div class="loan-section-heading">
                <div>
                    <h5>Serah Terima Barang</h5>
                    <p>Catat penyerahan barang kepada Staff secara bertahap</p>
                </div>
                <i class="bi bi-box-arrow-up-right"></i>
            </div>

            <div class="loan-deadline">
                <i class="bi bi-calendar-event"></i>
                <div>
                    <span>Tenggat penyerahan seluruh barang</span>
                    <strong>{{ $batasSerahTerima }}</strong>
                    <small>Tanggal pinjam paling awal pada detail pengajuan</small>
                </div>
            </div>

            <form action="{{ route('admin.peminjaman.serah-terima', $peminjaman) }}" method="POST">
                @csrf

                @foreach($peminjaman->detailPeminjaman as $index => $detail)
                    @php
                        $jumlahSudahDiserahkan = $detail->detailSerahTerima->sum('jumlah_diserahkan');
                        $jumlahBelumDiserahkan = $detail->jumlah - $jumlahSudahDiserahkan;
                    @endphp

                    @if($jumlahBelumDiserahkan > 0)
                        <div class="loan-quantity-row">
                            <div class="loan-quantity-info">
                                <strong>{{ $detail->barang->nama_barang }}</strong>
                                <span>Sisa belum diserahkan: {{ $jumlahBelumDiserahkan }}</span>

                                <input
                                    type="hidden"
                                    name="detail[{{ $index }}][detail_peminjaman_id]"
                                    value="{{ $detail->id }}"
                                >
                            </div>

                            <div class="loan-quantity-input">
                                <label class="loan-form-label">Jumlah diserahkan</label>
                                <input
                                    type="number"
                                    class="form-control loan-textarea"
                                    name="detail[{{ $index }}][jumlah_diserahkan]"
                                    min="1"
                                    max="{{ $jumlahBelumDiserahkan }}"
                                    placeholder="Masukkan jumlah"
                                >
                            </div>
                        </div>
                    @endif
                @endforeach

                <label for="catatan-serah" class="loan-form-label mt-3">
                    Catatan serah terima <span>(opsional)</span>
                </label>

                <textarea
                    id="catatan-serah"
                    name="catatan"
                    class="form-control loan-textarea mb-3"
                    rows="3"
                    placeholder="Tambahkan catatan jika diperlukan."
                >{{ old('catatan') }}</textarea>

                <button type="submit" class="loan-submit-button loan-submit-primary">
                    <i class="bi bi-box-arrow-up-right"></i>
                    Catat Serah Terima
                </button>
            </form>
        </div>

    {{-- PENGEMBALIAN --}}
    @elseif($peminjaman->status === 'Diproses')
        <div class="loan-detail-card">
            <div class="loan-section-heading">
                <div>
                    <h5>Pengembalian Barang</h5>
                    <p>Catat jumlah dan kondisi barang yang dikembalikan</p>
                </div>
                <i class="bi bi-box-arrow-in-down"></i>
            </div>

            <div class="loan-warning loan-return-warning">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>Perhatikan kondisi barang</strong>
                    <p>
                        Barang dengan kondisi selain Baik tidak menambah stok tersedia.
                        Pastikan jumlah pengembalian sesuai dengan kondisi sebenarnya.
                    </p>
                </div>
            </div>

            <form action="{{ route('admin.peminjaman.pengembalian', $peminjaman) }}" method="POST">
                @csrf

                @foreach($peminjaman->serahTerima as $serahIndex => $serahTerima)
                    @foreach($serahTerima->detailSerahTerima as $detailIndex => $detail)
                        @php
                            $jumlahSudahDikembalikan = $detail->detailPengembalian->sum('jumlah_dikembalikan');
                            $jumlahBelumDikembalikan = $detail->jumlah_diserahkan - $jumlahSudahDikembalikan;
                        @endphp

                        @if($jumlahBelumDikembalikan > 0)
                            @php
                                $fieldIndex = $serahIndex . '_' . $detailIndex;
                            @endphp

                            <div class="loan-return-item">
                                <div class="loan-return-item-heading">
                                    <div>
                                        <strong>{{ $detail->detailPeminjaman->barang->nama_barang }}</strong>
                                        <span>Belum dikembalikan: {{ $jumlahBelumDikembalikan }}</span>
                                    </div>
                                    <i class="bi bi-box-seam"></i>
                                </div>

                                <input
                                    type="hidden"
                                    name="detail[{{ $fieldIndex }}][detail_serah_terima_id]"
                                    value="{{ $detail->id }}"
                                >

                                <div class="loan-condition-grid">
                                    @foreach([
                                        'baik' => 'Baik',
                                        'rusak_ringan' => 'Rusak ringan',
                                        'rusak_berat' => 'Rusak berat',
                                        'hilang' => 'Hilang',
                                    ] as $conditionKey => $conditionLabel)
                                        <div>
                                            <label class="loan-form-label">{{ $conditionLabel }}</label>
                                            <input
                                                type="number"
                                                class="form-control loan-textarea"
                                                name="detail[{{ $fieldIndex }}][jumlah_{{ $conditionKey }}]"
                                                min="0"
                                                max="{{ $jumlahBelumDikembalikan }}"
                                                value="0"
                                            >
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endforeach

                <label for="catatan-kembali" class="loan-form-label mt-3">
                    Catatan pengembalian <span>(opsional)</span>
                </label>

                <textarea
                    id="catatan-kembali"
                    name="catatan"
                    class="form-control loan-textarea mb-3"
                    rows="3"
                    placeholder="Tambahkan catatan kondisi barang jika diperlukan."
                >{{ old('catatan') }}</textarea>

                <button type="submit" class="loan-submit-button loan-submit-approve">
                    <i class="bi bi-check-circle"></i>
                    Catat Pengembalian
                </button>
            </form>
        </div>
    @endif

    {{-- RIWAYAT SERAH TERIMA --}}
    @if($peminjaman->serahTerima->isNotEmpty())
        <div class="loan-detail-card">
            <div class="loan-section-heading">
                <div>
                    <h5>Riwayat Serah Terima</h5>
                    <p>Daftar penyerahan barang yang telah dicatat</p>
                </div>
                <i class="bi bi-clock-history"></i>
            </div>

            @foreach($peminjaman->serahTerima as $serahTerima)
                <div class="loan-history-item">
                    <div class="loan-history-item-heading">
                        <div>
                            <strong>{{ \Carbon\Carbon::parse($serahTerima->tanggal_serah)->format('d M Y, H:i') }}</strong>
                            <span>Dicatat oleh {{ $serahTerima->admin->nama }}</span>
                        </div>
                        <i class="bi bi-box-arrow-up-right"></i>
                    </div>

                    @if($serahTerima->catatan)
                        <p class="loan-history-description">{{ $serahTerima->catatan }}</p>
                    @endif

                    <ul class="loan-history-list">
                        @foreach($serahTerima->detailSerahTerima as $detail)
                            <li>
                                <span>{{ $detail->detailPeminjaman->barang->nama_barang }}</span>
                                <strong>{{ $detail->jumlah_diserahkan }} unit</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    @endif

    {{-- RIWAYAT PENGEMBALIAN --}}
    @if($peminjaman->pengembalian->isNotEmpty())
        <div class="loan-detail-card">
            <div class="loan-section-heading">
                <div>
                    <h5>Riwayat Pengembalian</h5>
                    <p>Daftar pengembalian barang yang telah dicatat</p>
                </div>
                <i class="bi bi-clock-history"></i>
            </div>

            @foreach($peminjaman->pengembalian as $pengembalian)
                <div class="loan-history-item">
                    <div class="loan-history-item-heading">
                        <div>
                            <strong>{{ \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d M Y, H:i') }}</strong>
                            <span>Dicatat oleh {{ $pengembalian->admin->nama }}</span>
                        </div>
                        <i class="bi bi-box-arrow-in-down"></i>
                    </div>

                    @if($pengembalian->catatan)
                        <p class="loan-history-description">{{ $pengembalian->catatan }}</p>
                    @endif

                    <ul class="loan-history-list">
                        @foreach($pengembalian->detailPengembalian as $detail)
                            <li>
                                <span>
                                    {{ $detail->detailSerahTerima->detailPeminjaman->barang->nama_barang }}
                                </span>
                                @php
                                    $conditionClass = match ($detail->kondisi_kembali) {
                                        'Baik' => 'text-bg-success',
                                        'Rusak Ringan' => 'text-bg-warning',
                                        'Rusak Berat', 'Hilang' => 'text-bg-danger',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp
                                <strong>
                                    {{ $detail->jumlah_dikembalikan }} unit
                                    <span class="badge {{ $conditionClass }}">{{ $detail->kondisi_kembali }}</span>
                                </strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
