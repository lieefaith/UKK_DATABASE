@extends('layouts.app')

@section('title', 'Laporan Pembelian')
@section('page-title', 'Laporan Pembelian')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-file-earmark-bar-graph"></i> Laporan Pembelian</span>
            <a href="{{ route('laporan.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.pembelian') }}" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="date" name="tgl_awal" class="form-control" value="{{ request('tgl_awal') }}">
                    </div>
                    <div class="col-md-4">
                        <input type="date" name="tgl_akhir" class="form-control" value="{{ request('tgl_akhir') }}">
                    </div>
                    <div class="col-md-4">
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
                </div>
            @endif

            <div class="alert alert-warning mb-3">
                <i class="bi bi-cash-coin"></i> Total Pengeluaran: <strong>Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}</strong> dari <strong>{{ $pembelian->count() }}</strong> transaksi
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>No Nota</th>
                            <th>No Invoice</th>
                            <th>Tanggal</th>
                            <th>Distributor</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembelian as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->nonota }}</td>
                                <td>{{ $item->no_invoice }}</td>
                                <td>{{ $item->tgl_pembelian->format('d/m/Y') }}</td>
                                <td>{{ $item->distributor->nama_distributor }}</td>
                                <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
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