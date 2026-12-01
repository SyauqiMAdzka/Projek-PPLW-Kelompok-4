@extends('layouts.guest')

@section('title', 'Registrasi Guest - Office Inventory')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Registrasi</h1>
            <p>Buat akun Guest dengan akses baca-saja.</p>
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
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="username@mail.com" autocomplete="email" maxlength="100" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Password"
                            autocomplete="new-password" minlength="8" required>
                        <button type="button" class="password-toggle" id="togglePassword"
                            aria-label="Tampilkan password" aria-pressed="false">Show</button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Ulangi password" autocomplete="new-password" minlength="8" required>
                </div>

                <button type="submit" class="btn-primary">Daftar sebagai Guest</button>
            </form>
        </div>

        <div class="auth-footer">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </div>
    </div>
</div>
@endsection
