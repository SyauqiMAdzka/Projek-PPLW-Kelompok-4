
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Staff</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <span class="navbar-brand">Sistem Inventaris</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">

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
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Reservasi Ruangan</h5>
                    <p>Ajukan penggunaan ruangan kantor.</p>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
