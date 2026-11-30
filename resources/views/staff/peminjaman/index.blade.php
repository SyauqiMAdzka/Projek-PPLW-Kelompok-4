@extends('layout')

@section('title', 'Riwayat Peminjaman')

@section('navbar-color', 'bg-success')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Riwayat Peminjaman Saya</h3>
    <a href="{{ route('staff.peminjaman.create') }}" class="btn btn-success btn-sm">Ajukan Peminjaman</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Keperluan</th>
                <th>Status</th>
                <th>Barang</th>
                <th>Histori</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $item)
                <tr>
                    <td>{{ $item->tanggal_pengajuan }}</td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                    <td>{{ $item->tanggal_kembali }}</td>
                    <td>{{ $item->keperluan }}</td>
                    <td><span class="badge text-bg-warning">{{ $item->status }}</span></td>
                    <td>
                        <ul class="mb-0">
                            @foreach($item->detailPeminjaman as $detail)
                                <li>{{ $detail->barang->nama_barang }} - {{ $detail->jumlah }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <a href="{{ route('staff.peminjaman.show', $item) }}" class="btn btn-outline-success btn-sm">
                            Detail &amp; Histori
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada pengajuan peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $peminjaman->links() }}
@endsection
