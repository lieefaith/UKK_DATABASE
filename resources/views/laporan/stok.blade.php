@extends('layouts.app')

@section('title', 'Laporan Stok')
@section('page-title', 'Laporan Stok Obat')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-file-earmark-bar-graph"></i> Laporan Stok Obat</span>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Total obat: <strong>{{ $obat->count() }}</strong> | 
                Stok habis: <strong class="text-danger">{{ $obat->where('stok', 0)->count() }}</strong> | 
                Stok menipis: <strong class="text-warning">{{ $obat->whereBetween('stok', [1, 5])->count() }}</strong>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Obat</th>
                            <th>Jenis</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obat as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_obat }}</td>
                                <td>{{ $item->jenisObat->jenis ?? '-' }}</td>
                                <td>Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->stok == 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @elseif($item->stok <= 5)
                                        <span class="badge bg-warning">Menipis</span>
                                    @else
                                        <span class="badge bg-success">{{ $item->stok }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->stok == 0)
                                        <span class="text-danger"><i class="bi bi-exclamation-triangle"></i> Perlu restock</span>
                                    @elseif($item->stok <= 5)
                                        <span class="text-warning"><i class="bi bi-exclamation-circle"></i> Segera restock</span>
                                    @else
                                        <span class="text-success"><i class="bi bi-check-circle"></i> Stok aman</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <span class="text-muted">Tidak ada data</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection