@foreach ($produk as $item)
    @php($cover = $item->gambar->first())
    <div class="box">
        <div class="img-box">
            <img src="{{ $cover ? $cover->url : asset('guest/css/images/chocolate1.png') }}"
                 alt="{{ $item->nama_produk }}" style="object-fit: cover; height: 100%;">
        </div>

        @if ($item->gambar->count() > 1)
            <div class="d-flex justify-content-center flex-wrap mt-2">
                @foreach ($item->gambar as $gambar)
                    <a href="{{ $gambar->url }}" target="_blank" rel="noopener">
                        <img src="{{ $gambar->url }}" alt="{{ $item->nama_produk }} {{ $loop->iteration }}"
                             width="36" height="36" class="m-1 border" style="object-fit: cover;">
                    </a>
                @endforeach
            </div>
        @endif

        <div class="detail-box">
            <h6>{{ $item->nama_produk }}</h6>
            <h5>Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</h5>
            <p>Stok: {{ $item->stok }}</p>
        </div>
    </div>
@endforeach
