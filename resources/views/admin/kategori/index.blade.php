
@extends('layout')

@section('title', 'Data Kategori Barang')

@section('content')

<h3>Data Kategori Barang</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('admin.dashboard') }}"
   class="btn btn-secondary mb-3">
    Kembali
</a>

<div class="card shadow-sm">
    <div class="card-body">

        <a href="{{ route('kategori.create') }}"
            class="btn btn-primary mb-3">
            + Tambah Kategori
        </a>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kategori as $k)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $k->nama_kategori }}</td>
                    <td>{{ $k->deskripsi ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Belum ada kategori barang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
