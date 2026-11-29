
@extends('admin.layouts.app')

@section('title', 'Tambah Jenis Cokelat')

@section('content')
<div class="container-fluid">
    <h2>Tambah Jenis Cokelat</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('jenis-cokelat.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Jenis</label>
            <input type="text" name="nama_jenis" class="form-control"
                value="{{ old('nama_jenis') }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('jenis-cokelat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
