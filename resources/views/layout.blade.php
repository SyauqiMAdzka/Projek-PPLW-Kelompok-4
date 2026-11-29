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
    <div class="container">
        <span class="navbar-brand">Sistem Inventaris</span>

        @auth
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light btn-sm">Logout</button>
        </form>
        @endauth
    </div>
</nav>

<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>
