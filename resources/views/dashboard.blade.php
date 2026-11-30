@extends('layouts.app')

@section('judul', 'Dashboard')

@section('konten')
    <h2>Selamat Datang, {{ auth()->user()->nama }}</h2>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role Anda saat ini: <strong>{{ auth()->user()->role->nama_role }}</strong></p>
    <hr>

    <h3>Menu Akses Cepat:</h3>
    <ul>
        @if(auth()->user()->role->nama_role == 'Admin')
            <!-- Menu khusus Admin -->
            <li><a href="{{ route('barang.index') }}">Manajemen Data Barang (CRUD)</a></li>
        @elseif(auth()->user()->role->nama_role == 'Staff')
            <!-- Menu khusus Staff -->
            <li><a href="{{ route('barang.index') }}">Lihat Ketersediaan Barang</a></li>
            <li><a href="{{ route('staff.peminjaman.create') }}">Ajukan Peminjaman Barang</a></li>
            <li><a href="{{ route('staff.peminjaman.index') }}">Riwayat Peminjaman Saya</a></li>
        @elseif(auth()->user()->role->nama_role == 'Guest')
            <li><a href="{{ route('guest.dashboard') }}">Mode Tamu (Baca Saja)</a></li>
        @endif
    </ul>
@endsection