@extends('layouts.app')

@section('title', 'Edit Penjualan')
@section('page-title', 'Edit Penjualan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil-square"></i> Edit Penjualan
        </div>
        <div class="card-body">
            <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No Invoice <span class="text-danger">*</span></label>
                        <input type="text" name="no_invoice" class="form-control @error('no_invoice') is-invalid @enderror" 
                               value="{{ old('no_invoice', $penjualan->no_invoice) }}" required>
                        @error('no_invoice')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Penjualan <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_penjualan" class="form-control @error('tgl_penjualan') is-invalid @enderror" 
                               value="{{ old('tgl_penjualan', $penjualan->tgl_penjualan->format('Y-m-d')) }}" required>
                        @error('tgl_penjualan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Metode Bayar <span class="text-danger">*</span></label>
                        <select name="id_metode_bayar" class="form-select @error('id_metode_bayar') is-invalid @enderror" required>
                            <option value="">-- Pilih Metode Bayar --</option>
                            @foreach(\App\Models\MetodeBayar::all() as $metode)
                                <option value="{{ $metode->id }}" {{ (old('id_metode_bayar') ?? $penjualan->id_metode_bayar) == $metode->id ? 'selected' : '' }}>
                                    {{ $metode->metode_pembayaran }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_metode_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Pengiriman <span class="text-danger">*</span></label>
                        <select name="id_jenis_kirim" class="form-select @error('id_jenis_kirim') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Kirim --</option>
                            @foreach(\App\Models\JenisPengiriman::all() as $jenis)
                                <option value="{{ $jenis->id }}" {{ (old('id_jenis_kirim') ?? $penjualan->id_jenis_kirim) == $jenis->id ? 'selected' : '' }}>
                                    {{ $jenis->jenis_kirim }} - {{ $jenis->nama_ekspedisi }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_jenis_kirim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Ongkos Kirim <span class="text-danger">*</span></label>
                        <input type="number" name="ongkos_kirim" class="form-control @error('ongkos_kirim') is-invalid @enderror" 
                               value="{{ old('ongkos_kirim', $penjualan->ongkos_kirim) }}" required min="0">
                        @error('ongkos_kirim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Biaya App <span class="text-danger">*</span></label>
                        <input type="number" name="biaya_app" class="form-control @error('biaya_app') is-invalid @enderror" 
                               value="{{ old('biaya_app', $penjualan->biaya_app) }}" required min="0">
                        @error('biaya_app')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Bayar <span class="text-danger">*</span></label>
                        <input type="number" name="total_bayar" class="form-control @error('total_bayar') is-invalid @enderror" 
                               value="{{ old('total_bayar', $penjualan->total_bayar) }}" required min="0">
                        @error('total_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Order <span class="text-danger">*</span></label>
                    <select name="status_order" class="form-select @error('status_order') is-invalid @enderror" required>
                        <option value="Menunggu Konfirmasi" {{ (old('status_order') ?? $penjualan->status_order) == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                        <option value="Diproses" {{ (old('status_order') ?? $penjualan->status_order) == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="Menunggu Kurir" {{ (old('status_order') ?? $penjualan->status_order) == 'Menunggu Kurir' ? 'selected' : '' }}>Menunggu Kurir</option>
                        <option value="Dibatalkan Pembeli" {{ (old('status_order') ?? $penjualan->status_order) == 'Dibatalkan Pembeli' ? 'selected' : '' }}>Dibatalkan Pembeli</option>
                        <option value="Dibatalkan Penjual" {{ (old('status_order') ?? $penjualan->status_order) == 'Dibatalkan Penjual' ? 'selected' : '' }}>Dibatalkan Penjual</option>
                        <option value="Bermasalah" {{ (old('status_order') ?? $penjualan->status_order) == 'Bermasalah' ? 'selected' : '' }}>Bermasalah</option>
                        <option value="Selesai" {{ (old('status_order') ?? $penjualan->status_order) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    @error('status_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan Status</label>
                    <textarea name="keterangan_status" class="form-control @error('keterangan_status') is-invalid @enderror" 
                              rows="2">{{ old('keterangan_status', $penjualan->keterangan_status) }}</textarea>
                    @error('keterangan_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection