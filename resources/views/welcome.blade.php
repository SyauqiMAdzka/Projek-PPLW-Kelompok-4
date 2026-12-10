@extends('layout')

@section('title', 'OffseT')

@section('content')
<div class="p-4 p-md-5 bg-white rounded shadow-sm">
    <h1>OffseT <span class="text-muted">Office Asset Tracker</span></h1>
    <p class="lead">
        Lihat informasi inventaris barang dan reservasi ruangan, atau login untuk
        mengelola transaksi sesuai role.
    </p>
    <a href="{{ route('guest.barang') }}" class="btn btn-primary">Katalog Barang</a>
    <a href="{{ route('guest.ruangan') }}" class="btn btn-outline-primary">Katalog Ruangan</a>
    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login</a>
</div>
@endsection
