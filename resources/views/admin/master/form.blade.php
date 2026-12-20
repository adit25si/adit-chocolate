@extends('admin.layouts.app')

@section('title', ($item ? 'Edit ' : 'Tambah ') . $title)

@section('content')
    <h2 class="tm-block-title">{{ $item ? 'Edit' : 'Tambah' }} {{ $title }}</h2>

    <form action="{{ $item ? route($resource . '.update', $item->id) : route($resource . '.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if ($item)
            @method('PUT')
        @endif

        @foreach ($fields as $field)
            <div class="form-group">
                <label for="{{ $field['name'] }}" class="text-white">{{ $field['label'] }}</label>
                @if ($field['type'] === 'files')
                    @if ($item && $item->relationLoaded($field['name']) && $item->{$field['name']}->isNotEmpty())
                        <div class="d-flex flex-wrap mb-3">
                            @foreach ($item->{$field['name']} as $gambar)
                                <div class="mr-3 mb-2 text-center">
                                    <img src="{{ $gambar->url }}" alt="Gambar {{ $item->nama_produk ?? '' }}"
                                         width="96" height="96" class="border rounded" style="object-fit: cover;">
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox"
                                               id="hapus_{{ $field['name'] }}_{{ $gambar->id }}"
                                               name="hapus_{{ $field['name'] }}[]" value="{{ $gambar->id }}">
                                        <label class="form-check-label text-white"
                                               for="hapus_{{ $field['name'] }}_{{ $gambar->id }}">Hapus</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <input class="form-control-file text-white @error($field['name']) is-invalid @enderror"
                           id="{{ $field['name'] }}" type="file" name="{{ $field['name'] }}[]"
                           accept="image/png,image/jpeg,image/webp" multiple>
                    <small class="text-white-50 d-block mt-1">
                        Bisa pilih lebih dari satu gambar. jpg, jpeg, png, atau webp, maksimal 2 MB per gambar.
                    </small>
                    @foreach ($errors->get($field['name'].'.*') as $messages)
                        @foreach ($messages as $message)
                            <div class="text-danger small">{{ $message }}</div>
                        @endforeach
                    @endforeach
                @elseif ($field['type'] === 'textarea')
                    <textarea class="form-control @error($field['name']) is-invalid @enderror"
                              id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="4"
                              @required($field['required'] ?? false)>{{ old($field['name'], $item ? data_get($item, $field['name']) : '') }}</textarea>
                @else
                    <input class="form-control @error($field['name']) is-invalid @enderror"
                           id="{{ $field['name'] }}" type="{{ $field['type'] }}"
                           name="{{ $field['name'] }}"
                           value="{{ old($field['name'], $item ? data_get($item, $field['name']) : '') }}"
                           @if (isset($field['step'])) step="{{ $field['step'] }}" @endif
                           @if (isset($field['min'])) min="{{ $field['min'] }}" @endif
                           @required($field['required'] ?? false)>
                @endif
                @error($field['name'])
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

        <button class="btn btn-primary" type="submit">
            {{ $item ? 'Simpan Perubahan' : 'Simpan' }}
        </button>
        <a class="btn btn-secondary ml-2" href="{{ route($resource . '.index') }}">Kembali</a>
    </form>
@endsection
