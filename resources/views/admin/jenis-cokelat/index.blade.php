
@extends('admin.layouts.app')

@section('title', 'Jenis Cokelat')

@section('content')
<div class="container-fluid">
    <h2>Data Jenis Cokelat</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('jenis-cokelat.create') }}" class="btn btn-primary mb-3">
        Tambah Jenis
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jenis</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jenis as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_jenis }}</td>
                <td>{{ $item->deskripsi }}</td>
                <td>
                    <a href="{{ route('jenis-cokelat.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('jenis-cokelat.destroy', $item->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
