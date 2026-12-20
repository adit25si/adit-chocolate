@extends('auth.layout')

@section('title', 'Profil Saya')

@section('content')
    <h2 class="auth-title h3 mb-4">Profil Saya</h2>

    <div class="text-center mb-4">
        @if ($user->foto_profil_url)
            <img src="{{ $user->foto_profil_url }}" alt="Foto profil {{ $user->name }}"
                 class="rounded-circle border" width="140" height="140" style="object-fit: cover;">
        @else
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white"
                 style="width: 140px; height: 140px; background: #5a2c1b; font-size: 3rem;">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
        @endif
        <p class="mt-3 mb-0"><strong>{{ $user->name }}</strong></p>
        <p class="text-muted mb-0">{{ $user->email }}</p>
    </div>

    <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label for="foto_profil">Ganti foto profil</label>
            <input id="foto_profil" name="foto_profil" type="file"
                   accept="image/png,image/jpeg,image/webp"
                   class="form-control-file @error('foto_profil') is-invalid @enderror" required>
            <small class="text-muted d-block mt-1">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.</small>
        </div>

        <button type="submit" class="btn auth-submit btn-block">Simpan Foto</button>
    </form>

    @if ($user->foto_profil)
        <form method="POST" action="{{ route('profile.photo.destroy') }}" class="mt-2"
              onsubmit="return confirm('Hapus foto profil?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-block">Hapus Foto</button>
        </form>
    @endif

    <p class="text-center mt-4 mb-0">
        <a href="{{ $user->role === 'admin' ? route('admin.dashboard') : route('customer.home') }}">Kembali</a>
    </p>
@endsection
