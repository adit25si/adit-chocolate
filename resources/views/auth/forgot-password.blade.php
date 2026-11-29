@extends('auth.layout')

@section('title', 'Lupa Password')

@section('content')
    <h2 class="auth-title h3 mb-2">Lupa Password</h2>
    <p class="text-muted mb-4">
        Masukkan email akun Anda. Jika terdaftar, instruksi reset akan dikirim melalui mailer yang dikonfigurasi.
        Pada pengaturan lokal, periksa <code>storage/logs/laravel.log</code>.
    </p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group mb-4">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   autocomplete="email" required autofocus>
        </div>

        <button type="submit" class="btn auth-submit btn-block">Kirim Instruksi Reset</button>
    </form>

    <p class="text-center mt-4 mb-0"><a href="{{ route('login') }}">Kembali ke login</a></p>
@endsection
