
@php
    $isAdmin = request()->routeIs(
        'admin.*',
        'barang.*',
        'kategori.*',
        'ruangan.*'
    );

    $isStaff = request()->routeIs('staff.*');
    $isGuest = request()->routeIs('guest.*');

    $roleTheme = $isAdmin ? 'admin' : ($isStaff ? 'staff' : 'guest');

    $roleName = $isAdmin
        ? 'Administrator'
        : ($isStaff ? 'Staff' : 'Guest');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sistem Inventaris')</title>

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
            <span>SI</span>
        </div>

        <div class="rail-menu">

            @if ($isAdmin)
                <a href="{{ route('admin.dashboard') }}"
                   class="rail-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   title="Dashboard">
                    <i class="bi bi-grid"></i>
                </a>

                <a href="{{ route('barang.index') }}"
                   class="rail-item {{ request()->routeIs('barang.*') ? 'active' : '' }}"
                   title="Inventaris">
                    <i class="bi bi-box-seam"></i>
                </a>

                <a href="{{ route('admin.peminjaman.index') }}"
                   class="rail-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}"
                   title="Peminjaman">
                    <i class="bi bi-arrow-left-right"></i>
                </a>

                <a href="{{ route('admin.reservasi.index') }}"
                   class="rail-item {{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}"
                   title="Reservasi">
                    <i class="bi bi-calendar-check"></i>
                </a>

            @elseif ($isStaff)
                <a href="{{ route('staff.dashboard') }}"
                   class="rail-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"
                   title="Dashboard">
                    <i class="bi bi-grid"></i>
                </a>

                <a href="{{ route('staff.peminjaman.index') }}"
                   class="rail-item {{ request()->routeIs('staff.peminjaman.*') ? 'active' : '' }}"
                   title="Peminjaman">
                    <i class="bi bi-arrow-left-right"></i>
                </a>

                <a href="{{ route('staff.reservasi.index') }}"
                   class="rail-item {{ request()->routeIs('staff.reservasi.*') ? 'active' : '' }}"
                   title="Reservasi">
                    <i class="bi bi-calendar-check"></i>
                </a>

            @else
                <a href="{{ route('guest.dashboard') }}"
                   class="rail-item {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}"
                   title="Dashboard">
                    <i class="bi bi-grid"></i>
                </a>

                <a href="{{ route('guest.barang') }}"
                   class="rail-item {{ request()->routeIs('guest.barang') ? 'active' : '' }}"
                   title="Inventaris">
                    <i class="bi bi-box-seam"></i>
                </a>

                <a href="{{ route('guest.ruangan') }}"
                   class="rail-item {{ request()->routeIs('guest.ruangan') ? 'active' : '' }}"
                   title="Ruangan">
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
                <h5>Sistem Inventaris</h5>
                <small>@yield('role-label', $roleName)</small>
            </div>
        </div>

        <div class="sidebar-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Cari menu...">
        </div>

        <div class="sidebar-content">

            @hasSection('sidebar-menu')
                @yield('sidebar-menu')
            @else

                @if ($isStaff)

                    <p class="menu-label">MENU UTAMA</p>

                    <a href="{{ route('staff.dashboard') }}"
                       class="menu-item {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </a>

                    <p class="menu-label">LAYANAN</p>

                    <a href="{{ route('staff.peminjaman.index') }}"
                       class="menu-item {{ request()->routeIs('staff.peminjaman.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Peminjaman Barang</span>
                    </a>

                    <a href="{{ route('staff.reservasi.index') }}"
                       class="menu-item {{ request()->routeIs('staff.reservasi.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        <span>Reservasi Ruangan</span>
                    </a>

                @elseif ($isGuest)

                    <p class="menu-label">MENU UTAMA</p>

                    <a href="{{ route('guest.dashboard') }}"
                       class="menu-item {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </a>

                    <p class="menu-label">INFORMASI</p>

                    <a href="{{ route('guest.barang') }}"
                       class="menu-item {{ request()->routeIs('guest.barang') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Inventaris Barang</span>
                    </a>

                    <a href="{{ route('guest.ruangan') }}"
                       class="menu-item {{ request()->routeIs('guest.ruangan') ? 'active' : '' }}">
                        <i class="bi bi-door-open"></i>
                        <span>Ruangan Aktif</span>
                    </a>

                @endif

            @endif

        </div>

        <div class="sidebar-info">
            <div class="sidebar-info-icon">
                <i class="bi bi-info-circle"></i>
            </div>

            <div class="sidebar-info-text">
                <strong>@yield('info-title', 'Informasi')</strong>
                <p>@yield('info-description', 'Sistem Inventaris dan Layanan Kampus')</p>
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
                    Sistem Inventaris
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
                            <small>@yield('role-label', $roleName)</small>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-button">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @endauth

            </div>

        </header>


        {{-- PAGE CONTENT --}}
        <section class="dashboard-content">

            <div class="page-header">
                <div>
                    <h4>@yield('page-heading', 'Dashboard')</h4>
                    <p>@yield('page-subtitle', 'Selamat datang di sistem inventaris.')</p>
                </div>
            </div>

            @yield('content')

        </section>

    </main>

</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
