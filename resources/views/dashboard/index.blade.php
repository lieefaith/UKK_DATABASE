@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Obat</h6>
                            <h3 class="mb-0 fw-bold">{{ $data['total_obat'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle">
                            <i class="bi bi-capsule fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Stok Habis</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ $data['stok_habis'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Penjualan</h6>
                            <h3 class="mb-0 fw-bold">{{ $data['total_penjualan'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle">
                            <i class="bi bi-cart-check fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pesanan Menunggu</h6>
                            <h3 class="mb-0 fw-bold text-warning">{{ $data['penjualan_baru'] ?? 0 }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                            <i class="bi bi-clock fs-4"></i>
                        </div>
                    </div>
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
                        <div class="col-md-3">
                            <a href="{{ route('obat.create') }}" class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle"></i> Tambah Obat
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('pembelian.create') }}" class="btn btn-success w-100">
                                <i class="bi bi-cart-plus"></i> Pembelian Baru
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('penjualan.index') }}" class="btn btn-info w-100">
                                <i class="bi bi-cart-check"></i> Lihat Penjualan
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('laporan.index') }}" class="btn btn-warning w-100">
                                <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-cart-plus"></i> Pembelian Terbaru
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>No Nota</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Pembelian::latest()->limit(5)->get() as $item)
                                <tr>
                                    <td>{{ $item->nonota }}</td>
                                    <td>{{ $item->tgl_pembelian->format('d/m/Y') }}</td>
                                    <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-cart-check"></i> Penjualan Terbaru
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>No Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Penjualan::latest()->limit(5)->get() as $item)
                                <tr>
                                    <td>{{ $item->no_invoice }}</td>
                                    <td>{{ $item->tgl_penjualan->format('d/m/Y') }}</td>
                                    <td>
                                        @if($item->status_order == 'Selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($item->status_order == 'Menunggu Konfirmasi')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @else
                                            <span class="badge bg-info">{{ $item->status_order }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection