@extends('layouts.app')

@section('title', 'Penjualan')
@section('page-title', 'Data Penjualan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-cart-check"></i> Data Penjualan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>No Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Metode Bayar</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualan as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->no_invoice }}</td>
                                <td>{{ $item->tgl_penjualan->format('d/m/Y') }}</td>
                                <td>{{ $item->pelanggan->nama_pelanggan }}</td>
                                <td>{{ $item->metodeBayar->metode_pembayaran }}</td>
                                <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->status_order == 'Selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($item->status_order == 'Menunggu Konfirmasi')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($item->status_order == 'Dibatalkan Pembeli' || $item->status_order == 'Dibatalkan Penjual')
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @else
                                        <span class="badge bg-info">{{ $item->status_order }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('penjualan.show', $item->id) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('penjualan.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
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