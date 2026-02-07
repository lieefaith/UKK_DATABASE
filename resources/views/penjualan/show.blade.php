@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('page-title', 'Detail Penjualan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-eye"></i> Detail Penjualan
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th width="150">No Invoice</th>
                            <td>: {{ $penjualan->no_invoice }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal</th>
                            <td>: {{ $penjualan->tgl_penjualan->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Pelanggan</th>
                            <td>: {{ $penjualan->pelanggan->nama_pelanggan }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: {{ $penjualan->pelanggan->email }}</td>
                        </tr>
                        <tr>
                            <th>No. Telepon</th>
                            <td>: {{ $penjualan->pelanggan->no_telp }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>: {{ $penjualan->pelanggan->alamat1 }}, {{ $penjualan->pelanggan->kota1 }}, {{ $penjualan->pelanggan->propinsi1 }} {{ $penjualan->pelanggan->kodepos1 }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm">
                        <tr>
                            <th width="150">Metode Bayar</th>
                            <td>: {{ $penjualan->metodeBayar->metode_pembayaran }}</td>
                        </tr>
                        <tr>
                            <th>Tempat Bayar</th>
                            <td>: {{ $penjualan->metodeBayar->tempat_bayar }}</td>
                        </tr>
                        <tr>
                            <th>No. Rekening</th>
                            <td>: {{ $penjualan->metodeBayar->no_rekening ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kirim</th>
                            <td>: {{ $penjualan->jenisPengiriman->jenis_kirim }}</td>
                        </tr>
                        <tr>
                            <th>Ekspedisi</th>
                            <td>: {{ $penjualan->jenisPengiriman->nama_ekspedisi }}</td>
                        </tr>
                        <tr>
                            <th>Ongkos Kirim</th>
                            <td>: Rp {{ number_format($penjualan->ongkos_kirim, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Biaya App</th>
                            <td>: Rp {{ number_format($penjualan->biaya_app, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Total Bayar</th>
                            <td>: <strong>Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</strong></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>: 
                                @if($penjualan->status_order == 'Selesai')
                                    <span class="badge bg-success">{{ $penjualan->status_order }}</span>
                                @elseif($penjualan->status_order == 'Menunggu Konfirmasi')
                                    <span class="badge bg-warning">{{ $penjualan->status_order }}</span>
                                @elseif($penjualan->status_order == 'Dibatalkan Pembeli' || $penjualan->status_order == 'Dibatalkan Penjual')
                                    <span class="badge bg-danger">{{ $penjualan->status_order }}</span>
                                @else
                                    <span class="badge bg-info">{{ $penjualan->status_order }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td>: {{ $penjualan->keterangan_status }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <h5>Detail Penjualan</h5>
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
                        @foreach($penjualan->detailPenjualan as $detail)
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
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection