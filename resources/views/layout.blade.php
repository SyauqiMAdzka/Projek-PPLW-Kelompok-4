<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sistem Inventaris')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark @yield('navbar-color', 'bg-primary')">
    <div class="container d-flex flex-wrap align-items-center gap-3">
        <a class="navbar-brand me-auto" href="{{ route('guest.dashboard') }}">Sistem Inventaris</a>

        @auth
            @php($roleName = auth()->user()->role->nama_role ?? null)
            @if($roleName === 'Admin')
                <a class="text-white" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="text-white" href="{{ route('barang.index') }}">Barang</a>
                <a class="text-white" href="{{ route('kategori.index') }}">Kategori</a>
                <a class="text-white" href="{{ route('ruangan.index') }}">Ruangan</a>
                <a class="text-white" href="{{ route('admin.peminjaman.index') }}">Peminjaman</a>
                <a class="text-white" href="{{ route('admin.laporan.inventaris') }}">Laporan</a>
            @elseif($roleName === 'Staff')
                <a class="text-white" href="{{ route('staff.dashboard') }}">Dashboard</a>
                <a class="text-white" href="{{ route('staff.peminjaman.index') }}">Peminjaman</a>
                <a class="text-white" href="{{ route('staff.reservasi.index') }}">Reservasi</a>
            @else
                <a class="text-white" href="{{ route('guest.dashboard') }}">Mode Tamu</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn btn-light btn-sm">Logout</button>
            </form>
        @else
            <a class="text-white" href="{{ route('login') }}">Login</a>
            <a class="btn btn-light btn-sm" href="{{ route('register') }}">Registrasi Guest</a>
        @endauth
    </div>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</div>

</body>
</html>
