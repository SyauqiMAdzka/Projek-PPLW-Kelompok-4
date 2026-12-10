@extends('layouts.guest')

@section('title', 'Daftar Guest')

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
                <span class="auth-aside-eyebrow">MULAI DARI SINI</span>
                <h2>Kenali fasilitas sebelum menggunakannya.</h2>
                <p>Buat akun Guest untuk menjelajahi katalog inventaris dan melihat informasi ruangan.</p>

                <div class="auth-feature-list">
                    <div><span>01</span><p>Akses baca ke katalog barang dan ruangan.</p></div>
                    <div><span>02</span><p>Lihat ketersediaan jadwal ruangan secara publik.</p></div>
                    <div><span>03</span><p>Role Guest ditetapkan otomatis dan tidak dapat dinaikkan sendiri.</p></div>
                </div>
            </div>

            <div class="auth-aside-footer">Data akun digunakan untuk pengalaman yang lebih personal.</div>
        </aside>

        <main class="auth-card">
            <div class="auth-header">
                <span class="auth-eyebrow">AKUN PENGUNJUNG</span>
                <h1>Buat akun Guest</h1>
                <p>Isi data berikut untuk mulai menjelajahi sistem.</p>
            </div>

            <div class="auth-form">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register.process') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama lengkap</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                            placeholder="Nama lengkap" autocomplete="name" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@email.com" autocomplete="email" maxlength="100" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata sandi</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                                autocomplete="new-password" minlength="8" required>
                            <button type="button" class="password-toggle" id="togglePassword"
                                aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Ulangi kata sandi</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Masukkan kembali kata sandi" autocomplete="new-password" minlength="8" required>
                    </div>

                    <button type="submit" class="btn-primary">Daftar sebagai Guest</button>
                </form>
            </div>

            <div class="auth-footer">
                <p>Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></p>
                <a class="auth-back-link" href="{{ route('guest.dashboard') }}">Kembali ke katalog publik</a>
            </div>
        </main>
    </div>
</div>
@endsection
