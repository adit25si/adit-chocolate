
@extends('admin.layouts.app')

@section('title', 'Edit Jenis Cokelat')

@section('content')
<div class="container-fluid">
    <h2>Edit Jenis Cokelat</h2>

    <form action="{{ route('jenis-cokelat.update', $jenis->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Jenis</label>
            <input type="text" name="nama_jenis" class="form-control"
                value="{{ old('nama_jenis', $jenis->nama_jenis) }}" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $jenis->deskripsi) }}</textarea>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('jenis-cokelat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
