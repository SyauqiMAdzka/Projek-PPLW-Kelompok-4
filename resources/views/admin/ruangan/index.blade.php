
@extends('layout')

@section('title', 'Data Ruangan')

@section('content')

<h3>Data Ruangan</h3>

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
    <a href="{{ route('ruangan.create') }}" class="btn btn-primary">
        Tambah Ruangan
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Ruangan</th>
                    <th>Nama Ruangan</th>
                    <th>Lokasi</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($ruangan as $r)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $r->kode_ruangan }}</td>
                        <td>{{ $r->nama_ruangan }}</td>
                        <td>{{ $r->lokasi }}</td>
                        <td>{{ $r->kapasitas }} orang</td>
                        <td>{{ $r->fasilitas ?? '-' }}</td>
                        <td>
                            @if($r->status == 'Aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                        <a href="{{ route('ruangan.edit', $r->id) }}"
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('ruangan.destroy', $r->id) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">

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
                            Belum ada data ruangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

@endsection
