@extends('pelanggan.layout')

@section('title', 'Dashboard Pelanggan')
@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info mb-0">
            <i class="bi bi-info-circle"></i> Selamat datang, <strong>{{ session('pelanggan')->nama_pelanggan }}</strong>! 
            Silakan jelajahi katalog obat kami atau lihat riwayat pesanan Anda.
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-capsule fs-2"></i>
                </div>
                <h6>Obat Tersedia</h6>
                <h3>{{ \App\Models\Obat::where('stok', '>', 0)->count() }}</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0">
            <div class="card-body text-center">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-cart fs-2"></i>
                </div>
                <h6>Di Keranjang</h6>
                <h3>{{ session('cart_count') ?? 0 }}</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0">
            <div class="card-body text-center">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-receipt fs-2"></i>
                </div>
                <h6>Pesanan Saya</h6>
                <h3>{{ \App\Models\Penjualan::where('id_pelanggan', session('pelanggan')->id)->count() }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning"></i> Aksi Cepat
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-4">
                        <a href="{{ route('pelanggan.obat.index') }}" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Cari Obat
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('keranjang.index') }}" class="btn btn-success w-100">
                            <i class="bi bi-cart"></i> Lihat Keranjang
                            @if(session('cart_count') && session('cart_count') > 0)
                                <span class="badge bg-light text-dark">{{ session('cart_count') }}</span>
                            @endif
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('pelanggan.penjualan.index') }}" class="btn btn-info w-100">
                            <i class="bi bi-receipt"></i> Riwayat Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-star"></i> Obat Terlaris
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach(\App\Models\Obat::where('stok', '>', 0)->limit(6)->get() as $obat)
                        <div class="col-md-4 col-sm-6">
                            <div class="card product-card h-100">
                                @if($obat->foto1)
                                    <img src="{{ asset('storage/' . $obat->foto1) }}" class="product-img" alt="{{ $obat->nama_obat }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="bi bi-capsule fs-1 text-muted"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h6 class="card-title mb-2">{{ $obat->nama_obat }}</h6>
                                    <p class="text-muted mb-2 small">{{ $obat->jenisObat->jenis ?? '-' }}</p>
                                    <p class="text-primary fw-bold mb-2">Rp {{ number_format($obat->harga_jual, 0, ',', '.') }}</p>
                                    <div class="d-flex gap-2">
                                        <a href="javascript:void(0)" onclick="addToCart({{ $obat->id }})" class="btn btn-sm btn-primary flex-grow-1">
                                            <i class="bi bi-cart-plus"></i> Beli
                                        </a>
                                        <a href="{{ route('pelanggan.obat.show', $obat->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection