@extends('admin.layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <div class="container-fluid">
        <h2 class="tm-block-title mb-4">Edit Pengguna</h2>

        <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.users.partials.form')
        </form>
    </div>
@endsection
