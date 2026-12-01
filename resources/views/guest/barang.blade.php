@extends('layout')

@section('title', 'Inventaris Barang')

@section('content')
<a href="{{ route('guest.dashboard') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Dashboard</a>
<h3>Informasi Inventaris</h3>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok Tersedia</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>{{ $item->stok_tersedia }}</td>
                    <td>{{ $item->kondisi }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada data barang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $barang->links() }}
@endsection
