
@extends('layout')

@section('title', 'Data Reservasi Ruangan')

@section('content')

<h3>Data Pengajuan Reservasi Ruangan</h3>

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

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Staff</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reservasi as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->user->nama ?? '-' }}</td>
                        <td>{{ $r->ruangan->nama_ruangan ?? '-' }}</td>
                        <td>{{ $r->tanggal }}</td>
                        <td>
                            {{ substr($r->jam_mulai, 0, 5) }}
                            -
                            {{ substr($r->jam_selesai, 0, 5) }}
                        </td>
                        <td>{{ $r->keperluan }}</td>
                        <td>
                            @if($r->status == 'Menunggu')
                                <span class="badge bg-warning text-dark">Menunggu</span>
                            @elseif($r->status == 'Disetujui')
                                <span class="badge bg-success">Disetujui</span>
                            @elseif($r->status == 'Ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @elseif($r->status == 'Selesai')
                                <span class="badge bg-primary">Selesai</span>
                            @else
                                <span class="badge bg-secondary">{{ $r->status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.reservasi.show', $r->id) }}"
                                class="btn btn-sm btn-info">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada pengajuan reservasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
