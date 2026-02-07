@extends('pelanggan.layout')

@section('title', 'Keranjang Belanja')
@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart"></i> Keranjang Belanja</span>
                @if($keranjang->count() > 0)
                    <a href="javascript:void(0)" onclick="confirmDelete('{{ route('keranjang.empty') }}')" class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i> Kosongkan
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($keranjang->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="50">No</th>
                                    <th>Obat</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th width="80">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($keranjang as $item)
                                    <tr>
                                        <td class="align-middle">{{ $loop->iteration }}</td>
                                        <td class="align-middle">
                                            <strong>{{ $item->obat->nama_obat }}</strong>
                                        </td>
                                        <td class="align-middle">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td class="align-middle">
                                            <span class="badge bg-primary">{{ $item->jumlah_order }}</span>
                                        </td>
                                        <td class="align-middle fw-bold">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="align-middle">
                                            <a href="javascript:void(0)" onclick="confirmDelete('{{ route('keranjang.destroy', $item->id) }}')" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-cart fs-1 text-muted d-block mb-3"></i>
                        <h5 class="text-muted">Keranjang Anda masih kosong</h5>
                        <p class="text-muted">Ayo belanja sekarang!</p>
                        <a href="{{ route('pelanggan.obat.index') }}" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari Obat
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cash-coin"></i> Ringkasan Pesanan
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Item:</span>
                    <strong>{{ $keranjang->count() }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Total Harga:</span>
                    <strong class="text-primary">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
                
                <hr>
                
                @if($keranjang->count() > 0)
                    <a href="{{ route('pelanggan.penjualan.create') }}" class="btn btn-success w-100 btn-lg">
                        <i class="bi bi-bag-check"></i> Checkout
                    </a>
                @else
                    <button class="btn btn-secondary w-100 btn-lg" disabled>
                        <i class="bi bi-bag"></i> Checkout
                    </button>
                @endif
                
                <a href="{{ route('pelanggan.obat.index') }}" class="btn btn-outline-primary w-100 mt-2">
                    <i class="bi bi-search"></i> Lanjut Belanja
                </a>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body text-center">
                <i class="bi bi-shield-check fs-1 text-success d-block mb-2"></i>
                <h6 class="mb-2">Pembayaran Aman</h6>
                <p class="mb-0 small text-muted">
                    Transaksi Anda dilindungi dengan sistem keamanan terbaik
                </p>
            </div>
        </div>
    </div>
</div>
@endsection