
@extends('layout')

@section('title', 'Data Kategori Barang')

@section('content')

<h3>Data Kategori Barang</h3>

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

        <form method="GET" action="{{ route('kategori.index') }}" class="row g-2 mb-3">
            <div class="col-md-8">
                <label for="q" class="visually-hidden">Cari kategori</label>
                <input id="q" type="search" name="q" value="{{ $search }}"
                    class="form-control" placeholder="Cari nama atau deskripsi kategori">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
                @if($search !== '')
                    <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
            @error('q')
                <div class="col-12 text-danger">{{ $message }}</div>
            @enderror
        </form>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th width="60">No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($kategori as $k)
        <tr>
            <td>{{ $kategori->firstItem() + $loop->index }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>{{ $k->deskripsi ?? '-' }}</td>
            <td>
                <a href="{{ route('kategori.show', $k->id) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                <a href="{{ route('kategori.edit', $k->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('kategori.destroy', $k->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
            <td colspan="4" class="text-center">
                Belum ada kategori barang.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>


    </div>
</div>

{{ $kategori->links() }}

@endsection
