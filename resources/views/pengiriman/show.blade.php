@extends('layouts.app')

@section('title', 'Detail Pengiriman')
@section('page-title', 'Detail Pengiriman')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-eye"></i> Detail Pengiriman
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th width="150">No Invoice</th>
                            <td>: {{ $pengiriman->no_invoice }}</td>
                        </tr>
                        <tr>
                            <th>Penjualan</th>
                            <td>: {{ $pengiriman->penjualan->no_invoice }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Kirim</th>
                            <td>: {{ $pengiriman->tgl_kirim->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Tiba</th>
                            <td>: 
                                @if($pengiriman->tgl_tiba)
                                    {{ $pengiriman->tgl_tiba->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status Kirim</th>
                            <td>: 
                                @if($pengiriman->status_kirim == 'Tiba Di Tujuan')
                                    <span class="badge bg-success">{{ $pengiriman->status_kirim }}</span>
                                @else
                                    <span class="badge bg-warning">{{ $pengiriman->status_kirim }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Jenis Kirim</th>
                            <td>: {{ $pengiriman->jenisPengiriman->jenis_kirim }}</td>
                        </tr>
                        <tr>
                            <th>Ekspedisi</th>
                            <td>: {{ $pengiriman->jenisPengiriman->nama_ekspedisi }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th width="150">Nama Kurir</th>
                            <td>: {{ $pengiriman->nama_kurir }}</td>
                        </tr>
                        <tr>
                            <th>Telepon Kurir</th>
                            <td>: {{ $pengiriman->telpon_kurir }}</td>
                        </tr>
                        <tr>
                            <th>Bukti Foto</th>
                            <td>:
                                @if($pengiriman->bukti_foto)
                                    <a href="{{ asset('storage/' . $pengiriman->bukti_foto) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>: {{ $pengiriman->keterangan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <h5>Data Penjualan Terkait</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Obat</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengiriman->penjualan->detailPenjualan as $detail)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $detail->obat->nama_obat }}</td>
                                <td>{{ $detail->jumlah_beli }}</td>
                                <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('pengiriman.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection