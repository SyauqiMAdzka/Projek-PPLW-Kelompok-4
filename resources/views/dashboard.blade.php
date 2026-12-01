@extends('layout')

@section('title', 'Dashboard')

@section('content')
<h2>Selamat datang, {{ auth()->user()->nama }}</h2>
<p>Email: {{ auth()->user()->email }}</p>
<p>Role: <strong>{{ auth()->user()->role->nama_role }}</strong></p>

<div class="d-flex flex-wrap gap-2 mt-3">
    @if(auth()->user()->role->nama_role === 'Admin')
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Dashboard Admin</a>
        <a href="{{ route('barang.index') }}" class="btn btn-outline-primary">Master Barang</a>
        <a href="{{ route('admin.laporan.inventaris') }}" class="btn btn-outline-primary">Laporan</a>
    @elseif(auth()->user()->role->nama_role === 'Staff')
        <a href="{{ route('staff.dashboard') }}" class="btn btn-success">Dashboard Staff</a>
        <a href="{{ route('staff.peminjaman.create') }}" class="btn btn-outline-success">Ajukan Peminjaman</a>
        <a href="{{ route('staff.reservasi.index') }}" class="btn btn-outline-success">Reservasi Ruangan</a>
    @else
        <a href="{{ route('guest.dashboard') }}" class="btn btn-outline-primary">Mode Tamu</a>
    @endif
</div>
@endsection
