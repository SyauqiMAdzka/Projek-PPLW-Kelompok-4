
@php
    $roleName = auth()->user()->role->nama_role ?? null;
    $isAdmin = $roleName === 'Admin' || request()->routeIs('admin.*', 'barang.*', 'kategori.*', 'ruangan.*');
    $isStaff = ! $isAdmin && ($roleName === 'Staff' || request()->routeIs('staff.*'));
    $isGuest = ! $isAdmin && ! $isStaff;
    $roleTheme = $isAdmin ? 'admin' : ($isStaff ? 'staff' : 'guest');
    $roleLabel = $isAdmin
        ? 'Administrator'
        : ($isStaff ? 'Staff' : 'Guest');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'OffseT') | OffseT — Office Asset Tracker</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- CSS dan JS Laravel --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="dashboard-body role-{{ $roleTheme }}">

<div class="dashboard-wrapper" id="dashboardWrapper">

    {{-- ICON RAIL --}}
    <aside class="icon-rail">

        <div class="rail-brand">
            <span>OT</span>
        </div>

        <div class="rail-menu">
            @if ($isAdmin)
                <a href="{{ route('admin.dashboard') }}" class="rail-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Dashboard">
                    <i class="bi bi-grid"></i>
                </a>
                <a href="{{ route('barang.index') }}" class="rail-item {{ request()->routeIs('barang.*') ? 'active' : '' }}" title="Data Barang">
                    <i class="bi bi-box-seam"></i>
                </a>
                <a href="{{ route('admin.peminjaman.index') }}" class="rail-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}" title="Peminjaman">
                    <i class="bi bi-arrow-left-right"></i>
                </a>
                <a href="{{ route('admin.reservasi.index') }}" class="rail-item {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}" title="Reservasi Ruangan">
                    <i class="bi bi-door-open"></i>
                </a>
            @elseif ($isStaff)
                <a href="{{ route('staff.dashboard') }}" class="rail-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}" title="Dashboard">
                    <i class="bi bi-grid"></i>
                </a>
                <a href="{{ route('staff.peminjaman.index') }}" class="rail-item {{ request()->routeIs('staff.peminjaman.*') ? 'active' : '' }}" title="Peminjaman">
                    <i class="bi bi-arrow-left-right"></i>
                </a>
                <a href="{{ route('staff.reservasi.index') }}" class="rail-item {{ request()->routeIs('staff.reservasi.*') ? 'active' : '' }}" title="Reservasi Ruangan">
                    <i class="bi bi-door-open"></i>
                </a>
            @else
                <a href="{{ route('guest.dashboard') }}" class="rail-item {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}" title="Beranda Guest">
                    <i class="bi bi-grid"></i>
                </a>
                <a href="{{ route('guest.barang') }}" class="rail-item {{ request()->routeIs('guest.barang') ? 'active' : '' }}" title="Katalog Barang">
                    <i class="bi bi-box-seam"></i>
                </a>
                <a href="{{ route('guest.ruangan') }}" class="rail-item {{ request()->routeIs('guest.ruangan') ? 'active' : '' }}" title="Katalog Ruangan">
                    <i class="bi bi-door-open"></i>
                </a>
            @endif
        </div>

        <div class="rail-bottom">
            <button type="button"
                    class="rail-item"
                    id="sidebarToggle"
                    title="Ubah tampilan sidebar"
                    aria-label="Ubah tampilan sidebar"
                    aria-expanded="true">
                <i class="bi bi-layout-sidebar-inset"></i>
            </button>
        </div>

    </aside>


    {{-- MAIN SIDEBAR --}}
    <aside class="main-sidebar">

        <div class="sidebar-header">
            <div class="sidebar-brand">
                <h5>OffseT</h5>
                <small class="d-block text-muted">Office Asset Tracker</small>
                <small>@yield('role-label', $roleLabel)</small>
            </div>
        </div>

        <div class="sidebar-search">
            <i class="bi bi-search"></i>
            <input
                type="search"
                id="sidebarMenuSearch"
                placeholder="Cari menu..."
                aria-label="Cari menu"
                aria-controls="sidebarMenuList"
                aria-describedby="sidebarSearchEmpty"
                autocomplete="off">
        </div>

        <div class="sidebar-content" id="sidebarMenuList">
            <p class="sidebar-search-empty" id="sidebarSearchEmpty" role="status" hidden>
                Menu tidak ditemukan.
            </p>
            @hasSection('sidebar-menu')
                @yield('sidebar-menu')
                @if ($isAdmin)
                    <p class="menu-label">LAPORAN</p>
                    <a href="{{ route('admin.laporan.inventaris') }}" class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan Inventaris</span>
                    </a>
                @endif
            @else
            @if ($isAdmin)
                <p class="menu-label">MENU UTAMA</p>
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i><span>Dashboard</span>
                </a>
                <p class="menu-label">MASTER DATA</p>
                <a href="{{ route('barang.index') }}" class="menu-item {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i><span>Data Barang</span>
                </a>
                <a href="{{ route('kategori.index') }}" class="menu-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i><span>Kategori Barang</span>
                </a>
                <a href="{{ route('ruangan.index') }}" class="menu-item {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
                    <i class="bi bi-door-open"></i><span>Data Ruangan</span>
                </a>
                <p class="menu-label">TRANSAKSI</p>
                <a href="{{ route('admin.peminjaman.index') }}" class="menu-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i><span>Peminjaman Barang</span>
                </a>
                <a href="{{ route('admin.reservasi.index') }}" class="menu-item {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i><span>Reservasi Ruangan</span>
                </a>
                <p class="menu-label">LAPORAN</p>
                <a href="{{ route('admin.laporan.inventaris') }}" class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan Inventaris</span>
                </a>
            @elseif ($isStaff)
                <p class="menu-label">MENU UTAMA</p>
                <a href="{{ route('staff.dashboard') }}" class="menu-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i><span>Dashboard</span>
                </a>
                <p class="menu-label">TRANSAKSI</p>
                <a href="{{ route('staff.peminjaman.index') }}" class="menu-item {{ request()->routeIs('staff.peminjaman.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i><span>Peminjaman Barang</span>
                </a>
                <a href="{{ route('staff.reservasi.index') }}" class="menu-item {{ request()->routeIs('staff.reservasi.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-check"></i><span>Reservasi Ruangan</span>
                </a>
                <a href="{{ route('availability.ruangan') }}" class="menu-item {{ request()->routeIs('availability.ruangan') ? 'active' : '' }}">
                    <i class="bi bi-calendar3"></i><span>Ketersediaan Ruangan</span>
                </a>
            @else
                <p class="menu-label">MENU PENGUNJUNG</p>
                <a href="{{ route('guest.dashboard') }}" class="menu-item {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid"></i><span>Beranda Guest</span>
                </a>
                <a href="{{ route('guest.barang') }}" class="menu-item {{ request()->routeIs('guest.barang') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i><span>Katalog Barang</span>
                </a>
                <a href="{{ route('guest.ruangan') }}" class="menu-item {{ request()->routeIs('guest.ruangan') ? 'active' : '' }}">
                    <i class="bi bi-door-open"></i><span>Katalog Ruangan</span>
                </a>
                @guest
                    <a href="{{ route('login') }}" class="menu-item {{ request()->routeIs('login') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-in-right"></i><span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="menu-item {{ request()->routeIs('register') ? 'active' : '' }}">
                        <i class="bi bi-person-plus"></i><span>Registrasi</span>
                    </a>
                @endguest
            @endif
            @endif
        </div>

        <div class="sidebar-info">
            <div class="sidebar-info-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <div class="sidebar-info-text">
                <strong>@yield('info-title', 'OffseT')</strong>
                <p>@yield('info-description', 'Akses sesuai peran dan hak pengguna.')</p>
            </div>
        </div>

    </aside>


    {{-- MAIN CONTENT --}}
    <main class="dashboard-main">

        {{-- TOPBAR --}}
        <header class="dashboard-topbar">

            <div class="topbar-left">
                <button class="mobile-menu-button"
                        type="button"
                        id="mobileMenuToggle"
                        aria-label="Buka menu"
                        aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <span class="topbar-title">
                    OffseT
                </span>
            </div>

            <div class="topbar-right">

                @auth
                    <div class="user-profile">
                        <div class="user-avatar">
                            <i class="bi bi-person"></i>
                        </div>

                        <div class="user-information">
                            <strong>
                                {{ auth()->user()->nama ?? auth()->user()->name ?? 'Pengguna' }}
                            </strong>
                            <small>@yield('role-label', $roleLabel)</small>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="logout-button" aria-label="Logout">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="logout-button">
                        <i class="bi bi-box-arrow-in-right"></i><span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="logout-button">
                        <i class="bi bi-person-plus"></i><span>Registrasi</span>
                    </a>
                @endauth

            </div>

        </header>


        {{-- PAGE CONTENT --}}
        <section class="dashboard-content">

            <div class="page-header">
                <div>
                    <h4>@yield('page-heading', $roleName === 'Admin' ? 'Dashboard Admin' : ($roleName === 'Staff' ? 'Dashboard Staff' : 'OffseT'))</h4>
                    <p>@yield('page-subtitle', 'Selamat datang di sistem inventaris.')</p>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </section>

    </main>

</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
