@extends('pelanggan.layout')

@section('title', 'Riwayat Pesanan')
@section('content')
<div class="card">
    <div class="card-header">
        <i class="bi bi-receipt"></i> Riwayat Pesanan
    </div>
    <div class="card-body">
        @if($penjualan->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>No Invoice</th>
                            <th>Tanggal</th>
                            <th>Metode Bayar</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($penjualan as $item)
                            <tr>
                                <td class="align-middle">{{ $loop->iteration }}</td>
                                <td class="align-middle">{{ $item->no_invoice }}</td>
                                <td class="align-middle">{{ $item->tgl_penjualan->format('d/m/Y') }}</td>
                                <td class="align-middle">{{ $item->metodeBayar->metode_pembayaran }}</td>
                                <td class="align-middle fw-bold">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                <td class="align-middle">
                                    @if($item->status_order == 'Selesai')
                                        <span class="badge bg-success">{{ $item->status_order }}</span>
                                    @elseif($item->status_order == 'Menunggu Konfirmasi')
                                        <span class="badge bg-warning">{{ $item->status_order }}</span>
                                    @elseif($item->status_order == 'Dibatalkan Pembeli' || $item->status_order == 'Dibatalkan Penjual')
                                        <span class="badge bg-danger">{{ $item->status_order }}</span>
                                    @else
                                        <span class="badge bg-info">{{ $item->status_order }}</span>
                                    @endif
                                </td>
                                <td class="align-middle">
                                    <a href="{{ route('pelanggan.penjualan.show', $item->id) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-receipt fs-1 text-muted d-block mb-3"></i>
                <h5 class="text-muted">Belum ada pesanan</h5>
                <p class="text-muted">Ayo mulai belanja sekarang!</p>
                <a href="{{ route('pelanggan.obat.index') }}" class="btn btn-primary">
                    <i class="bi bi-search"></i> Cari Obat
                </a>
            </div>
        @endif
    </div>
</div>
@endsection