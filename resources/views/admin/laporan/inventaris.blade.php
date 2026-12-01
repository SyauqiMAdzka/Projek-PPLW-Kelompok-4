@extends('layout')

@section('title', 'Rekap Inventaris dan Peminjaman')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm mb-3">Kembali ke Dashboard</a>
<h3>Rekap Inventaris dan Peminjaman</h3>
<p class="text-muted">Rekap jumlah pengajuan yang telah disetujui, sedang diproses, atau selesai.</p>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Total Stok</th>
                <th>Stok Tersedia</th>
                <th>Jumlah Peminjaman</th>
                <th>Total Unit Diminta</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->nama_kategori }}</td>
                    <td>{{ $item->stok_total }}</td>
                    <td>{{ $item->stok_tersedia }}</td>
                    <td>{{ $item->jumlah_peminjaman }}</td>
                    <td>{{ $item->total_barang_diminta }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada data inventaris.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $laporan->links() }}
@endsection
