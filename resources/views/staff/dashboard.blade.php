
@extends('layout')

@section('title', 'Dashboard Staff')

@section('navbar-color', 'bg-success')

@section('content')

<h3>Dashboard Staff</h3>

<p class="text-muted">
    Selamat datang, {{ Auth::user()->nama }}.
</p>

<div class="row mt-4">

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Peminjaman Barang</h5>
                <p>Ajukan peminjaman barang kantor.</p>
                <a href="{{ route('staff.peminjaman.create') }}" class="btn btn-success btn-sm">
                    Ajukan Peminjaman
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Reservasi Ruangan</h5>
                <a href="{{ route('staff.reservasi.index') }}"
                    class="btn btn-success">
                    Reservasi Ruangan
                </a>
                <p>Ajukan penggunaan ruangan kantor.</p>
            </div>
        </div>
    </div>

</div>

@endsection
