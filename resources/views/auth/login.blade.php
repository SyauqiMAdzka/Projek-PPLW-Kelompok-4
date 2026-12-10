@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="auth-page">
    <div class="auth-shell">
        <aside class="auth-aside">
            <a href="{{ route('guest.dashboard') }}" class="auth-brand" aria-label="OffseT — Office Asset Tracker">
                <span class="auth-brand-mark">OT</span>
                <span class="auth-brand-copy">
                    <strong>OffseT</strong>
                    <small>Office Asset Tracker</small>
                </span>
            </a>

            <div class="auth-aside-content">
                <span class="auth-aside-eyebrow">RUANG KERJA LEBIH TERTATA</span>
                <h2>Semua kebutuhan kantor, dalam satu tempat.</h2>
                <p>Kelola inventaris, peminjaman barang, dan penggunaan ruangan dengan alur yang jelas.</p>

                <div class="auth-feature-list">
                    <div><span>01</span><p>Ajukan peminjaman tanpa mengisi identitas berulang.</p></div>
                    <div><span>02</span><p>Pantau status serta histori setiap transaksi.</p></div>
                    <div><span>03</span><p>Periksa ketersediaan ruangan sebelum memesan.</p></div>
                </div>
            </div>

            <div class="auth-aside-footer">Akses aman berdasarkan peran pengguna.</div>
        </aside>

        <main class="auth-card">
            <div class="auth-header">
                <span class="auth-eyebrow">SELAMAT DATANG KEMBALI</span>
                <h1>Masuk ke akun</h1>
                <p>Gunakan akun yang terdaftar untuk melanjutkan.</p>
            </div>

            <div class="auth-form">
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Alamat email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@kantor.com" autocomplete="username" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="login-password">Kata sandi</label>
                        <div class="password-wrapper">
                            <input type="password" id="login-password" name="password"
                                placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                            <button type="button" class="password-toggle" id="toggleLoginPassword"
                                aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Masuk</button>
                </form>
            </div>

            <div class="auth-footer">
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Guest</a></p>
                <a class="auth-back-link" href="{{ route('guest.dashboard') }}">Kembali ke katalog publik</a>
            </div>
        </main>
    </div>
</div>
@endsection
