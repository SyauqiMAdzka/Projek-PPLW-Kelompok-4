@extends('layout')

@section('title', 'Detail Peminjaman')
@section('navbar-color', 'bg-primary')

@section('content')
<a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-primary btn-sm mb-3">
    &larr; Kembali
</a>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <h4 class="card-title">Pengajuan #{{ $peminjaman->id }}</h4>

        <dl class="row">
            <dt class="col-sm-3">Staff</dt>
            <dd class="col-sm-9">{{ $peminjaman->user->nama }}</dd>

            <dt class="col-sm-3">Tanggal Pengajuan</dt>
            <dd class="col-sm-9">{{ $peminjaman->tanggal_pengajuan }}</dd>

            <dt class="col-sm-3">Tanggal Pinjam</dt>
            <dd class="col-sm-9">{{ $peminjaman->tanggal_pinjam }}</dd>

            <dt class="col-sm-3">Tanggal Kembali</dt>
            <dd class="col-sm-9">{{ $peminjaman->tanggal_kembali }}</dd>

            <dt class="col-sm-3">Keperluan</dt>
            <dd class="col-sm-9">{{ $peminjaman->keperluan }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9"><strong>{{ $peminjaman->status }}</strong></dd>
        </dl>

        <h5>Detail Barang</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Jadwal pinjam</th>
                    <th>Stok Tersedia Saat Ini</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman->detailPeminjaman as $detail)
                    <tr>
                        <td>{{ $detail->barang->nama_barang }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td>{{ $detail->tanggal_pinjam }} s/d {{ $detail->tanggal_kembali }}</td>
                        <td>{{ $detail->barang->stok_tersedia }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if($peminjaman->status === 'Menunggu')
            @if($adaKekuranganStok)
                <div class="alert alert-warning mt-3">
                    Ada barang yang stoknya belum mencukupi. Persetujuan dapat dilanjutkan setelah konfirmasi dengan Staff,
                    tetapi catatan konfirmasi wajib diisi. Barang dapat diserahkan bertahap sesuai stok yang tersedia.
                </div>
            @endif
            <div class="row g-3 mt-2">
                <div class="col-md-6">
                    <form action="{{ route('admin.peminjaman.approve', $peminjaman) }}" method="POST">
                        @csrf
                        <label for="catatan-setuju" class="form-label">Catatan persetujuan</label>
                        <textarea id="catatan-setuju" name="catatan" class="form-control mb-2"
                                  rows="3" placeholder="Jika stok kurang, catat konfirmasi dengan Staff."
                                  >{{ old('catatan') }}</textarea>
                        <button type="submit" class="btn btn-success">Setujui</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('admin.peminjaman.reject', $peminjaman) }}" method="POST">
                        @csrf
                        <label for="catatan-tolak" class="form-label">Catatan (opsional)</label>
                        <textarea id="catatan-tolak" name="catatan" class="form-control mb-2"
                                  rows="3">{{ old('catatan') }}</textarea>
                        <button type="submit" class="btn btn-danger">Tolak</button>
                    </form>
                </div>
            </div>
        @elseif($peminjaman->status === 'Disetujui')
            @if($persetujuan = $peminjaman->persetujuanPeminjaman->first())
                <div class="alert alert-secondary mt-3">
                    Disetujui oleh {{ $persetujuan->admin->nama }} pada {{ $persetujuan->diproses_at }}.
                    @if($persetujuan->catatan)
                        <br>Catatan: {{ $persetujuan->catatan }}
                    @endif
                </div>
            @endif

            <h5 class="mt-3">Serah Terima Bertahap</h5>
            <p class="text-muted">
                Tenggat penyerahan seluruh barang: <strong>{{ $batasSerahTerima }}</strong>
                (tanggal pinjam paling awal pada detail pengajuan).
            </p>
            <form action="{{ route('admin.peminjaman.serah-terima', $peminjaman) }}" method="POST">
                @csrf
                @foreach($peminjaman->detailPeminjaman as $index => $detail)
                    @php
                        $jumlahSudahDiserahkan = $detail->detailSerahTerima->sum('jumlah_diserahkan');
                        $jumlahBelumDiserahkan = $detail->jumlah - $jumlahSudahDiserahkan;
                    @endphp
                    @if($jumlahBelumDiserahkan > 0)
                        <div class="row align-items-end g-2 mb-2">
                            <div class="col-md-8">
                                <label class="form-label">
                                    {{ $detail->barang->nama_barang }} (sisa {{ $jumlahBelumDiserahkan }})
                                </label>
                                <input type="hidden"
                                       name="detail[{{ $index }}][detail_peminjaman_id]"
                                       value="{{ $detail->id }}">
                            </div>
                            <div class="col-md-4">
                                <input type="number" class="form-control"
                                       name="detail[{{ $index }}][jumlah_diserahkan]"
                                       min="1" max="{{ $jumlahBelumDiserahkan }}">
                            </div>
                        </div>
                    @endif
                @endforeach

                <label for="catatan-serah" class="form-label">Catatan serah terima (opsional)</label>
                <textarea id="catatan-serah" name="catatan" class="form-control mb-2"
                          rows="3">{{ old('catatan') }}</textarea>
                <button type="submit" class="btn btn-primary">Catat Serah Terima</button>
            </form>
        @elseif($peminjaman->status === 'Diproses')
            <h5 class="mt-3">Catat Pengembalian Bertahap</h5>
            <p class="text-muted">
                Isi jumlah dan kondisi untuk barang yang dikembalikan. Barang dengan kondisi selain Baik tidak menambah stok tersedia.
            </p>
            <form action="{{ route('admin.peminjaman.pengembalian', $peminjaman) }}" method="POST">
                @csrf
                @foreach($peminjaman->serahTerima as $serahIndex => $serahTerima)
                    @foreach($serahTerima->detailSerahTerima as $detailIndex => $detail)
                        @php
                            $jumlahSudahDikembalikan = $detail->detailPengembalian->sum('jumlah_dikembalikan');
                            $jumlahBelumDikembalikan = $detail->jumlah_diserahkan - $jumlahSudahDikembalikan;
                        @endphp
                        @if($jumlahBelumDikembalikan > 0)
                            @php($fieldIndex = $serahIndex . '_' . $detailIndex)
                            <div class="row g-2 align-items-end mb-3">
                                <div class="col-md-5">
                                    <label class="form-label">
                                        {{ $detail->detailPeminjaman->barang->nama_barang }}
                                        (belum kembali: {{ $jumlahBelumDikembalikan }})
                                    </label>
                                    <input type="hidden"
                                           name="detail[{{ $fieldIndex }}][detail_serah_terima_id]"
                                           value="{{ $detail->id }}">
                                </div>
                                <div class="col-md-7">
                                    <div class="row g-2">
                                        @foreach([
                                            'baik' => 'Baik',
                                            'rusak_ringan' => 'Rusak ringan',
                                            'rusak_berat' => 'Rusak berat',
                                            'hilang' => 'Hilang',
                                        ] as $conditionKey => $conditionLabel)
                                            <div class="col-6 col-lg-3">
                                                <label class="form-label">{{ $conditionLabel }}</label>
                                                <input type="number" class="form-control"
                                                       name="detail[{{ $fieldIndex }}][jumlah_{{ $conditionKey }}]"
                                                       min="0" max="{{ $jumlahBelumDikembalikan }}"
                                                       value="0">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endforeach

                <label for="catatan-kembali" class="form-label">Catatan pengembalian (opsional)</label>
                <textarea id="catatan-kembali" name="catatan" class="form-control mb-2"
                          rows="3">{{ old('catatan') }}</textarea>
                <button type="submit" class="btn btn-success">Catat Pengembalian</button>
            </form>
        @endif

        @if($peminjaman->serahTerima->isNotEmpty())
            <h5 class="mt-4">Riwayat Serah Terima</h5>
            @foreach($peminjaman->serahTerima as $serahTerima)
                <p class="mb-1">
                    Dicatat oleh {{ $serahTerima->admin->nama }} pada {{ $serahTerima->tanggal_serah }}
                    @if($serahTerima->catatan)
                        — {{ $serahTerima->catatan }}
                    @endif
                </p>
                <ul>
                    @foreach($serahTerima->detailSerahTerima as $detail)
                        <li>{{ $detail->detailPeminjaman->barang->nama_barang }}:
                            {{ $detail->jumlah_diserahkan }} diserahkan pada {{ $serahTerima->tanggal_serah }}
                        </li>
                    @endforeach
                </ul>
            @endforeach
        @endif

        @if($peminjaman->pengembalian->isNotEmpty())
            <h5 class="mt-4">Riwayat Pengembalian</h5>
            @foreach($peminjaman->pengembalian as $pengembalian)
                <p class="mb-1">
                    Dicatat oleh {{ $pengembalian->admin->nama }} pada {{ $pengembalian->tanggal_pengembalian }}
                    @if($pengembalian->catatan)
                        — {{ $pengembalian->catatan }}
                    @endif
                </p>
                <ul>
                    @foreach($pengembalian->detailPengembalian as $detail)
                        <li>
                            {{ $detail->detailSerahTerima->detailPeminjaman->barang->nama_barang }}:
                            {{ $detail->jumlah_dikembalikan }} ({{ $detail->kondisi_kembali }})
                        </li>
                    @endforeach
                </ul>
            @endforeach
        @endif
    </div>
</div>
@endsection
