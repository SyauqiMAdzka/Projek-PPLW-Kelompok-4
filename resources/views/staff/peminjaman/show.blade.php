@extends('layout')

@section('title', 'Detail & Histori Peminjaman')
@section('navbar-color', 'bg-success')

@section('content')
<a href="{{ route('staff.peminjaman.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
    &larr; Kembali ke riwayat
</a>

<h3>Histori Peminjaman #{{ $peminjaman->id }}</h3>
<p>Status saat ini: <strong>{{ $peminjaman->status }}</strong></p>

<div class="card shadow-sm mb-3">
    <div class="card-header">T1 — Pengajuan</div>
    <div class="card-body">
        <p><strong>Diajukan:</strong> {{ $peminjaman->tanggal_pengajuan }}</p>
        <p><strong>Keperluan:</strong> {{ $peminjaman->keperluan }}</p>
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Jadwal pinjam</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjaman->detailPeminjaman as $detail)
                    <tr>
                        <td>{{ $detail->barang->nama_barang }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td>{{ $detail->tanggal_pinjam }} s/d {{ $detail->tanggal_kembali }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-header">T2 — Persetujuan</div>
    <div class="card-body">
        @forelse($peminjaman->persetujuanPeminjaman as $persetujuan)
            <p class="mb-1">
                <strong>{{ $persetujuan->keputusan }}</strong>
                — {{ $persetujuan->admin->nama }} pada {{ $persetujuan->diproses_at }}
            </p>
            <p class="mb-0"><strong>Catatan Admin:</strong> {{ $persetujuan->catatan ?: 'Tidak ada catatan.' }}</p>
        @empty
            <p class="mb-0">Belum diproses Admin; status pengajuan {{ $peminjaman->status }}.</p>
        @endforelse
    </div>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-header">T3 — Serah Terima</div>
    <div class="card-body">
        @forelse($peminjaman->serahTerima as $serahTerima)
            <div class="border-bottom mb-3 pb-2">
                <p class="mb-1">
                    Dicatat oleh {{ $serahTerima->admin->nama }} pada {{ $serahTerima->tanggal_serah }}
                </p>
                <p><strong>Catatan:</strong> {{ $serahTerima->catatan ?: 'Tidak ada catatan.' }}</p>
                <ul class="mb-0">
                    @foreach($serahTerima->detailSerahTerima as $detail)
                        <li>{{ $detail->detailPeminjaman->barang->nama_barang }} — {{ $detail->jumlah_diserahkan }} unit</li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="mb-0">Belum ada serah terima.</p>
        @endforelse
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">T4 — Pengembalian</div>
    <div class="card-body">
        @forelse($peminjaman->pengembalian as $pengembalian)
            <div class="border-bottom mb-3 pb-2">
                <p class="mb-1">
                    Dicatat oleh {{ $pengembalian->admin->nama }} pada {{ $pengembalian->tanggal_pengembalian }}
                </p>
                <p><strong>Catatan:</strong> {{ $pengembalian->catatan ?: 'Tidak ada catatan.' }}</p>
                <ul class="mb-0">
                    @foreach($pengembalian->detailPengembalian as $detail)
                        <li>
                            {{ $detail->detailSerahTerima->detailPeminjaman->barang->nama_barang }}
                            — {{ $detail->jumlah_dikembalikan }} unit, kondisi {{ $detail->kondisi_kembali }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="mb-0">Belum ada pengembalian.</p>
        @endforelse
    </div>
</div>
@endsection
