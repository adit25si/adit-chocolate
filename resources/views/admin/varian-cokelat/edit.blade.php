
@extends('admin.layouts.app')

@section('title', 'Edit Varian')

@section('content')
<div class="container-fluid">
    <h2>Edit Varian Cokelat</h2>

    <form action="{{ route('varian-cokelat.update', $varian->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Jenis Cokelat</label>
            <select name="jenis_cokelat_id" class="form-control" required>
                @foreach($jenis as $item)
                    <option value="{{ $item->id }}"
                        @selected(old('jenis_cokelat_id', $varian->jenis_cokelat_id) == $item->id)>
                        {{ $item->nama_jenis }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Varian</label>
            <input type="text" name="nama_varian" class="form-control"
                value="{{ old('nama_varian', $varian->nama_varian) }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control"
                value="{{ old('harga', $varian->harga) }}" min="0" step="0.01" required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control"
                value="{{ old('stok', $varian->stok) }}" min="0" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('varian-cokelat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
