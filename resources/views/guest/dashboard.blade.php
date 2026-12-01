@extends('layout')

@section('title', 'Dashboard Guest')

@section('content')
<h3>Mode Tamu</h3>
<p class="text-muted">
    Informasi inventaris dan ruangan dapat dilihat tanpa login. Halaman ini bersifat baca saja.
</p>

<div class="row mt-4">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Inventaris Barang</h5>
                <p>Lihat daftar barang dan stok tersedia.</p>
                <a href="{{ route('guest.barang') }}" class="btn btn-primary btn-sm">Lihat Barang</a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Ruangan Aktif</h5>
                <p>Lihat informasi ruangan yang tersedia.</p>
                <a href="{{ route('guest.ruangan') }}" class="btn btn-outline-primary btn-sm">Lihat Ruangan</a>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Login</a>
    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm">Registrasi</a>
</div>
@endsection
