@extends('layouts.guest')

@section('title', 'Login - Office Inventory')

@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Login</h1>
            <p>Access inventory and room reservations.</p>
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
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="username@mail.com" autocomplete="username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="login-password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="login-password" name="password"
                            placeholder="Password" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" id="toggleLoginPassword"
                            aria-label="Tampilkan password" aria-pressed="false">Show</button>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Login</button>
            </form>
        </div>

        <div class="auth-footer">
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Guest</a></p>
        </div>
    </div>
</div>
@endsection
