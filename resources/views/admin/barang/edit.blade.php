
@extends('layout')

@section('title', 'Edit Barang')

@section('content')

<h3>Edit Barang</h3>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kategori Barang</label>
                <select name="kategori_id" class="form-select" required>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}"
                            {{ old('kategori_id', $barang->kategori_id) == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang"
                    class="form-control"
                    value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                @error('kode_barang')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang"
                    class="form-control"
                    value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                @error('nama_barang')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok Total</label>
                <input type="number" name="stok_total"
                    class="form-control"
                    value="{{ old('stok_total', $barang->stok_total) }}"
                    min="0" required>
                @error('stok_total')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <select name="kondisi" class="form-select" required>
                    @foreach(['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisi)
                        <option value="{{ $kondisi }}"
                            {{ old('kondisi', $barang->kondisi) == $kondisi ? 'selected' : '' }}>
                            {{ $kondisi }}
                        </option>
                    @endforeach
                </select>
                @error('kondisi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
