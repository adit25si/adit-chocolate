@extends('admin.layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
    <div class="container-fluid">
        <h2 class="tm-block-title mb-4">Detail Pengguna</h2>

        @if ($user->foto_profil_url)
            <img src="{{ $user->foto_profil_url }}" alt="Foto profil {{ $user->name }}"
                 class="rounded-circle border mb-4" width="120" height="120" style="object-fit: cover;">
        @endif

        <dl class="row text-white">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $user->name }}</dd>

            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $user->email }}</dd>

            <dt class="col-sm-3">Role</dt>
            <dd class="col-sm-9">{{ $user->role === 'admin' ? 'Admin' : 'Pelanggan' }}</dd>
        </dl>

        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection
