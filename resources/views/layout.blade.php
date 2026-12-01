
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

<body class="dashboard-body">

<div class="dashboard-wrapper" id="dashboardWrapper">

    {{-- ICON RAIL --}}
    <aside class="icon-rail">

        <div class="rail-brand">
            <span>SI</span>
        </div>

        <div class="rail-menu">
            <a href="#" class="rail-item active" title="Dashboard">
                <i class="bi bi-grid"></i>
            </a>

            <a href="#" class="rail-item" title="Inventaris">
                <i class="bi bi-box-seam"></i>
            </a>

            <a href="#" class="rail-item" title="Peminjaman">
                <i class="bi bi-arrow-left-right"></i>
            </a>

            <a href="#" class="rail-item" title="Reservasi Ruangan">
                <i class="bi bi-door-open"></i>
            </a>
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
                <small>@yield('role-label', 'Dashboard')</small>
            </div>
        </div>

        <div class="sidebar-search">
            <i class="bi bi-search"></i>
            <input type="text" placeholder="Cari menu...">
        </div>

        <div class="sidebar-content">
            @yield('sidebar-menu')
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
                        aria-label="Buka menu">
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
                            <small>@yield('role-label', 'Pengguna')</small>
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
