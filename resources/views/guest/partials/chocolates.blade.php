@forelse ($jenisCokelat as $jenis)
    @forelse ($jenis->varian as $varian)
        <div class="box">
            <div class="img-box">
                <img src="{{ asset('guest/css/images/chocolate1.png') }}" alt="{{ $jenis->nama_jenis }} {{ $varian->nama_varian }}">
            </div>
            <div class="detail-box">
                <h6>{{ $jenis->nama_jenis }} <span>{{ $varian->nama_varian }}</span></h6>
                <h5>Rp {{ number_format((float) $varian->harga, 0, ',', '.') }}</h5>
                <p>Stok: {{ $varian->stok }}</p>
            </div>
        </div>
    @empty
        <div class="box">
            <div class="img-box">
                <img src="{{ asset('guest/css/images/chocolate1.png') }}" alt="{{ $jenis->nama_jenis }}">
            </div>
            <div class="detail-box">
                <h6>{{ $jenis->nama_jenis }} <span>Varian</span></h6>
                <p>Belum ada varian tersedia.</p>
            </div>
        </div>
    @endforelse
@empty
    <div class="box">
        <div class="detail-box">
            <h6>Produk cokelat <span>belum tersedia</span></h6>
            <p>Data jenis dan varian cokelat belum tersedia.</p>
        </div>
    </div>
@endforelse
