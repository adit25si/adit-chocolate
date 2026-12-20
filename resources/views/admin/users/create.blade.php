@extends('admin.layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="container-fluid">
        <h2 class="tm-block-title mb-4">Tambah Pengguna</h2>

        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.users.partials.form')
        </form>
    </div>
@endsection
