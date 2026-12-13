@extends('auth.layout')

@section('title', 'Registrasi Pelanggan')

@section('content')
    <h2 class="auth-title h3 mb-2">Buat Akun Pelanggan</h2>
    <p class="text-muted mb-4">Daftar untuk menikmati Adit Chocolate.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div class="form-group mb-3">
            <label for="name">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   autocomplete="name" required autofocus>
        </div>

        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   autocomplete="email" required>
        </div>

        <div class="form-group mb-3">
            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   autocomplete="new-password" required>
        </div>

        <div class="form-group mb-4">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                   class="form-control" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn auth-submit btn-block">Daftar</button>
    </form>

    <div class="text-center text-muted my-3">atau</div>

    <a href="{{ route('redirect.google') }}" class="btn btn-outline-secondary btn-block">
        Daftar dengan Google
    </a>

    <p class="text-center mt-4 mb-0">
        Sudah memiliki akun? <a href="{{ route('login') }}">Login</a>
    </p>
@endsection
