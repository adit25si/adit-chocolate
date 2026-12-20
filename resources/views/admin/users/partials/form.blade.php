<div class="mb-3">
    <label for="name" class="form-label">Nama User</label>
    <input
        type="text"
        name="name"
        id="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $user->name ?? '') }}"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input
        type="email"
        name="email"
        id="email"
        class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $user->email ?? '') }}"
        required
    >
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password</label>
    @isset($user)
        <small class="text-muted">
            Kosongkan jika tidak ingin mengganti password.
        </small>
    @endisset

    <input
        type="password"
        name="password"
        id="password"
        class="form-control @error('password') is-invalid @enderror"
        {{ isset($user) ? '' : 'required' }}
    >
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label">
        Konfirmasi Password
    </label>
    <input
        type="password"
        name="password_confirmation"
        id="password_confirmation"
        class="form-control"
        {{ isset($user) ? '' : 'required' }}
    >
</div>

<div class="mb-3">
    <label for="foto_profil" class="form-label">Foto Profil</label>

    @if (isset($user) && $user->foto_profil_url)
        <div class="mb-2">
            <img src="{{ $user->foto_profil_url }}" alt="Foto profil {{ $user->name }}"
                 class="rounded-circle border" width="80" height="80" style="object-fit: cover;">
        </div>
        <div class="form-check mb-2">
            <input type="checkbox" class="form-check-input" id="hapus_foto" name="hapus_foto" value="1">
            <label for="hapus_foto" class="form-check-label">Hapus foto saat ini</label>
        </div>
    @endif

    <input
        type="file"
        name="foto_profil"
        id="foto_profil"
        accept="image/png,image/jpeg,image/webp"
        class="form-control-file @error('foto_profil') is-invalid @enderror"
    >
    <small class="text-muted d-block">Opsional. jpg, jpeg, png, atau webp, maksimal 2 MB.</small>
    @error('foto_profil')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($user) ? 'Simpan Perubahan' : 'Tambah User' }}
</button>

<a href="{{ route('users.index') }}" class="btn btn-secondary">
    Kembali
</a>