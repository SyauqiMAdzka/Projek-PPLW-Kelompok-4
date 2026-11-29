
@extends('layout')

@section('title', 'Detail Reservasi')

@section('content')

<h3>Detail Pengajuan Reservasi</h3>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <table class="table">
            <tr>
                <th width="200">Nama Staff</th>
                <td>{{ $reservasi->user->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Ruangan</th>
                <td>{{ $reservasi->ruangan->nama_ruangan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td>{{ $reservasi->ruangan->lokasi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $reservasi->tanggal }}</td>
            </tr>
            <tr>
                <th>Jam</th>
                <td>
                    {{ substr($reservasi->jam_mulai, 0, 5) }}
                    -
                    {{ substr($reservasi->jam_selesai, 0, 5) }}
                </td>
            </tr>
            <tr>
                <th>Keperluan</th>
                <td>{{ $reservasi->keperluan }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $reservasi->status }}</td>
            </tr>
        </table>

        @if($reservasi->status == 'Menunggu')

            <hr>

            <h5>Keputusan Admin</h5>

            <form method="POST"
                action="{{ route('admin.reservasi.keputusan', $reservasi->id) }}">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Catatan Admin</label>
                    <textarea name="catatan"
                        class="form-control"
                        rows="3">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit"
                    name="keputusan"
                    value="Disetujui"
                    class="btn btn-success"
                    onclick="return confirm('Setujui pengajuan reservasi ini?')">
                    Setujui
                </button>

                <button type="submit"
                    name="keputusan"
                    value="Ditolak"
                    class="btn btn-danger"
                    onclick="return confirm('Tolak pengajuan reservasi ini?')">
                    Tolak
                </button>

            </form>

        @else

            <div class="alert alert-info">
                Pengajuan ini sudah diproses dan tidak dapat diubah lagi.
            </div>

        @endif

        <a href="{{ route('admin.reservasi.index') }}"
            class="btn btn-secondary mt-3">
            Kembali
        </a>

    </div>
</div>

@endsection
