@extends('layout')

@section('title', 'Data Barang')

@section('content')

<h3>Data Barang</h3>

<a href="{{ route('admin.dashboard') }}"
   class="btn btn-secondary mb-3">
    Kembali
</a>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok Total</th>
                    <th>Stok Tersedia</th>
                    <th>Kondisi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($barang as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $b->stok_total }}</td>
                    <td>{{ $b->stok_tersedia }}</td>
                    <td>{{ $b->kondisi }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada data barang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
