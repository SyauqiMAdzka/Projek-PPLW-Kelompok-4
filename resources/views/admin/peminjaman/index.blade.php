@extends('layout')

@section('title', 'Persetujuan Peminjaman')
@section('navbar-color', 'bg-primary')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Persetujuan Peminjaman</h3>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary btn-sm">Dashboard</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Staff</th>
                <th>Tanggal Pengajuan</th>
                <th>Periode Pinjam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->user->nama }}</td>
                    <td>{{ $item->tanggal_pengajuan }}</td>
                    <td>{{ $item->tanggal_pinjam }} s/d {{ $item->tanggal_kembali }}</td>
                    <td>
                        @if($item->status === 'Menunggu')
                            <span class="badge text-bg-warning">{{ $item->status }}</span>
                        @elseif($item->status === 'Disetujui')
                            <span class="badge text-bg-success">{{ $item->status }}</span>
                        @elseif($item->status === 'Ditolak')
                            <span class="badge text-bg-danger">{{ $item->status }}</span>
                        @else
                            <span class="badge text-bg-secondary">{{ $item->status }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.peminjaman.show', $item) }}" class="btn btn-outline-primary btn-sm">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada pengajuan peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $peminjaman->links() }}
@endsection
