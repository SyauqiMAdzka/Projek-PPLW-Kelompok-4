
@extends('layout')

@section('title', 'Edit Ruangan')

@section('content')

<h3>Edit Ruangan</h3>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Ruangan</label>
                <input type="text" name="kode_ruangan"
                    class="form-control"
                    value="{{ old('kode_ruangan', $ruangan->kode_ruangan) }}" required>
                @error('kode_ruangan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Ruangan</label>
                <input type="text" name="nama_ruangan"
                    class="form-control"
                    value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" required>
                @error('nama_ruangan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi"
                    class="form-control"
                    value="{{ old('lokasi', $ruangan->lokasi) }}" required>
                @error('lokasi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas"
                    class="form-control"
                    value="{{ old('kapasitas', $ruangan->kapasitas) }}"
                    min="1" required>
                @error('kapasitas')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Fasilitas</label>
                <textarea name="fasilitas"
                    class="form-control"
                    rows="3">{{ old('fasilitas', $ruangan->fasilitas) }}</textarea>
                @error('fasilitas')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Aktif"
                        {{ old('status', $ruangan->status) == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="Tidak Aktif"
                        {{ old('status', $ruangan->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
                @error('status')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
