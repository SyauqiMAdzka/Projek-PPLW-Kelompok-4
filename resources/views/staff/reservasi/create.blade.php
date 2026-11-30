
@extends('layout')

@section('title', 'Buat Reservasi Ruangan')

@section('content')

<h3>Buat Reservasi Ruangan</h3>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('staff.reservasi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Ruangan</label>

                <select name="ruangan_id" class="form-select" required>
                    <option value="">-- Pilih Ruangan --</option>

                    @foreach($ruangan as $r)
                        <option value="{{ $r->id }}"
                            {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->nama_ruangan }} - {{ $r->lokasi }}
                        </option>
                    @endforeach
                </select>

                @error('ruangan_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Reservasi</label>
                <input type="date" name="tanggal"
                    class="form-control"
                    value="{{ old('tanggal') }}"
                    min="{{ date('Y-m-d') }}" required>

                @error('tanggal')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai"
                        class="form-control"
                        value="{{ old('jam_mulai') }}" required>

                    @error('jam_mulai')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai"
                        class="form-control"
                        value="{{ old('jam_selesai') }}" required>

                    @error('jam_selesai')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keperluan</label>
                <textarea name="keperluan"
                    class="form-control"
                    rows="3" required>{{ old('keperluan') }}</textarea>

                @error('keperluan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Kirim Pengajuan
            </button>

            <a href="{{ route('staff.reservasi.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
