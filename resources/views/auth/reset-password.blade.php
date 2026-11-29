@extends('auth.layout')

@section('title', 'Reset Password')

@section('content')
    <h2 class="auth-title h3 mb-2">Atur Password Baru</h2>
    <p class="text-muted mb-4">Gunakan password baru yang minimal terdiri dari 8 karakter.</p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $email) }}"
                   class="form-control @error('email') is-invalid @enderror"
                   autocomplete="email" required autofocus>
        </div>

        <div class="form-group mb-3">
            <label for="password">Password Baru</label>
            <input id="password" name="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   autocomplete="new-password" required>
        </div>

        <div class="form-group mb-4">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password"
                   class="form-control" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn auth-submit btn-block">Simpan Password Baru</button>
    </form>
@endsection
