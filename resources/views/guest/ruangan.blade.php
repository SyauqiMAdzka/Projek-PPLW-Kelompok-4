@extends('layout')

@section('title', 'Ruangan Aktif')

@section('content')
<a href="{{ route('guest.dashboard') }}" class="btn btn-outline-secondary btn-sm mb-3">&larr; Dashboard</a>
<h3>Informasi Ruangan Aktif</h3>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Ruangan</th>
                <th>Lokasi</th>
                <th>Kapasitas</th>
                <th>Fasilitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ruangan as $item)
                <tr>
                    <td>{{ $item->kode_ruangan }}</td>
                    <td>{{ $item->nama_ruangan }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kapasitas }}</td>
                    <td>{{ $item->fasilitas ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada ruangan aktif.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $ruangan->links() }}
@endsection
