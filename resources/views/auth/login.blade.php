@extends('auth.layout')

@section('title', 'Login')

@section('content')
    <h2 class="auth-title h3 mb-2">Selamat Datang</h2>
    <p class="text-muted mb-4">Login untuk melanjutkan ke Adit Chocolate.</p>

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   autocomplete="username" required autofocus>
        </div>

        <div class="form-group mb-3">
            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   autocomplete="current-password" required>
        </div>

        <div class="form-check mb-4">
            <input id="remember" name="remember" type="checkbox" class="form-check-input" value="1">
            <label for="remember" class="form-check-label">Ingat saya</label>
        </div>

        <button type="submit" class="btn auth-submit btn-block">Login</button>
    </form>

    <div class="text-center text-muted my-3">atau</div>

    <a href="{{ route('redirect.google') }}" class="btn btn-outline-secondary btn-block">
        Login dengan Google
    </a>

    <div class="d-flex justify-content-between flex-wrap mt-4">
        <a href="{{ route('password.request') }}">Lupa password?</a>
        <a href="{{ route('register') }}">Daftar sebagai pelanggan</a>
    </div>
@endsection
