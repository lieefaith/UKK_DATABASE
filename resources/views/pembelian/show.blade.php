@extends('layouts.app')

@section('title', 'Detail Pembelian')
@section('page-title', 'Detail Pembelian')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-eye"></i> Detail Pembelian
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th width="150">No Nota</th>
                            <td>: {{ $pembelian->nonota }}</td>
                        </tr>
                        <tr>
                            <th>No Invoice</th>
                            <td>: {{ $pembelian->no_invoice }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>: {{ $pembelian->tgl_pembelian->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Distributor</th>
                            <td>: {{ $pembelian->distributor->nama_distributor }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>: {{ $pembelian->distributor->telepon }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>: {{ $pembelian->distributor->alamat }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th width="150">Total Bayar</th>
                            <td>: <strong>Rp {{ number_format($pembelian->total_bayar, 0, ',', '.') }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <h5>Detail Pembelian</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Obat</th>
                            <th>Jumlah</th>
                            <th>Harga Beli</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pembelian->detailPembelian as $detail)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $detail->obat->nama_obat }}</td>
                                <td>{{ $detail->jumlah_beli }}</td>
                                <td>Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection