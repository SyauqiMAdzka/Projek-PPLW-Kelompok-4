@extends('layout')

@section('title', 'Sistem Inventaris')

@section('content')
<div class="p-4 p-md-5 bg-white rounded shadow-sm">
    <h1>Sistem Inventaris dan Peminjaman Barang</h1>
    <p class="lead">
        Lihat informasi inventaris barang dan reservasi ruangan, atau login untuk
        mengelola transaksi sesuai role.
    </p>
    <a href="{{ route('guest.barang') }}" class="btn btn-primary">Katalog Barang</a>
    <a href="{{ route('guest.ruangan') }}" class="btn btn-outline-primary">Katalog Ruangan</a>
    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login</a>
</div>
@endsection
