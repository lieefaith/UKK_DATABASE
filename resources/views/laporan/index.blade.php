@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan')

@section('content')
<div class="container-fluid">
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-file-earmark-bar-graph fs-2"></i>
                    </div>
                    <h6 class="mb-0">Laporan Stok</h6>
                    <small class="text-muted">Stok obat & peringatan</small>
                </div>
                <div class="card-footer bg-transparent border-0 text-center">
                    <a href="{{ route('laporan.stok') }}" class="btn btn-primary btn-sm">Lihat</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-cart-check fs-2"></i>
                    </div>
                    <h6 class="mb-0">Laporan Penjualan</h6>
                    <small class="text-muted">Penjualan per periode</small>
                </div>
                <div class="card-footer bg-transparent border-0 text-center">
                    <a href="{{ route('laporan.penjualan') }}" class="btn btn-success btn-sm">Lihat</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-cart-plus fs-2"></i>
                    </div>
                    <h6 class="mb-0">Laporan Pembelian</h6>
                    <small class="text-muted">Pembelian per periode</small>
                </div>
                <div class="card-footer bg-transparent border-0 text-center">
                    <a href="{{ route('laporan.pembelian') }}" class="btn btn-warning btn-sm">Lihat</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                    <h6 class="mb-0">Laporan Pelanggan</h6>
                    <small class="text-muted">Data pelanggan</small>
                </div>
                <div class="card-footer bg-transparent border-0 text-center">
                    <a href="{{ route('laporan.pelanggan') }}" class="btn btn-info btn-sm">Lihat</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0">
                <div class="card-body text-center">
                    <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-trophy fs-2"></i>
                    </div>
                    <h6 class="mb-0">Obat Terlaris</h6>
                    <small class="text-muted">10 obat terlaris</small>
                </div>
                <div class="card-footer bg-transparent border-0 text-center">
                    <a href="{{ route('laporan.obat_terlaris') }}" class="btn btn-danger btn-sm">Lihat</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection