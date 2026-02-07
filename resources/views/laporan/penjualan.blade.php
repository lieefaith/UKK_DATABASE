@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-file-earmark-bar-graph"></i> Laporan Penjualan</span>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.penjualan') }}" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="date" name="tgl_awal" class="form-control" value="{{ request('tgl_awal') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="tgl_akhir" class="form-control" value="{{ request('tgl_akhir') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="status_order" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Konfirmasi" {{ request('status_order') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                            <option value="Diproses" {{ request('status_order') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ request('status_order') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>

            @if(request()->has('tgl_awal') || request()->has('tgl_akhir'))
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle"></i> 
                    @if(request('tgl_awal') && request('tgl_akhir'))
                        Periode: <strong>{{ \Carbon\Carbon::parse(request('tgl_awal'))->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse(request('tgl_akhir'))->format('d/m/Y') }}</strong>
                    @endif
                    @if(request('status_order'))
                        | Status: <strong>{{ request('status_order') }}</strong>
                    @endif
                </div>
            @endif

            <div class="alert alert-success mb-3">
                <i class="bi bi-cash-coin"></i> Total Pendapatan: <strong>Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</strong> dari <strong>{{ $penjualan->count() }}</strong> transaksi
            </div>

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
                                    @else
                                        <span class="badge bg-info">{{ $item->status_order }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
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