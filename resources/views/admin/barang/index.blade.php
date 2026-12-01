@extends('layout')

@section('title', 'Data Barang')

@section('content')

<h3>Data Barang</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="mb-3">
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
        Kembali
    </a>

    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        + Tambah Barang
    </a>
</div>


<div class="card shadow-sm">
    <div class="card-body">

        <form method="GET" action="{{ route('barang.index') }}" class="row g-2 mb-3">
            <div class="col-md-8">
                <label for="q" class="visually-hidden">Cari barang</label>
                <input id="q" type="search" name="q" value="{{ $search }}"
                    class="form-control" placeholder="Cari kode, nama, atau kategori barang">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                @if($search !== '')
                    <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
            @error('q')
                <div class="col-12 text-danger">{{ $message }}</div>
            @enderror
        </form>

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
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($barang as $b)
                <tr>
                    <td>{{ $barang->firstItem() + $loop->index }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori->nama_kategori ?? '-' }}</td>
                    <td>{{ $b->stok_total }}</td>
                    <td>{{ $b->stok_tersedia }}</td>
                    <td>{{ $b->kondisi }}</td>
                    <td>
                    <a href="{{ route('barang.show', $b->id) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                    <a href="{{ route('barang.edit', $b->id) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('barang.destroy', $b->id) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada data barang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

{{ $barang->links() }}

@endsection
