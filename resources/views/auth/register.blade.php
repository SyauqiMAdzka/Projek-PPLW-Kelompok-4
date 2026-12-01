@extends('layout')

@section('title', 'Registrasi Guest')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3>Registrasi Akun Guest</h3>
                <p class="text-muted">Akun yang didaftarkan memiliki akses baca-saja.</p>

                <form action="{{ route('register.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input id="nama" type="text" name="nama" class="form-control"
                            value="{{ old('nama') }}" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email" class="form-control"
                            value="{{ old('email') }}" maxlength="100" autocomplete="email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="Guest" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password" class="form-control"
                            minlength="8" autocomplete="new-password" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            class="form-control" minlength="8" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Daftar</button>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Kembali ke Login</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
