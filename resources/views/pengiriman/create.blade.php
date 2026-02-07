@extends('layouts.app')

@section('title', 'Tambah Pengiriman')
@section('page-title', 'Tambah Pengiriman')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-plus-circle"></i> Tambah Pengiriman
        </div>
        <div class="card-body">
            <form action="{{ route('pengiriman.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Penjualan <span class="text-danger">*</span></label>
                    <select name="id_penjualan" class="form-select @error('id_penjualan') is-invalid @enderror" required>
                        <option value="">-- Pilih Penjualan --</option>
                        @foreach(\App\Models\Penjualan::where('status_order', 'Diproses')->get() as $penjualan)
                            <option value="{{ $penjualan->id }}">
                                {{ $penjualan->no_invoice }} - {{ $penjualan->pelanggan->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_penjualan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No Invoice <span class="text-danger">*</span></label>
                        <input type="text" name="no_invoice" class="form-control @error('no_invoice') is-invalid @enderror" 
                               value="{{ old('no_invoice') }}" required>
                        @error('no_invoice')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Pengiriman <span class="text-danger">*</span></label>
                        <select name="id_jenis_kirim" class="form-select @error('id_jenis_kirim') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis Kirim --</option>
                            @foreach(\App\Models\JenisPengiriman::all() as $jenis)
                                <option value="{{ $jenis->id }}">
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
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Kirim <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="tgl_kirim" class="form-control @error('tgl_kirim') is-invalid @enderror" 
                               value="{{ old('tgl_kirim', date('Y-m-d\TH:i')) }}" required>
                        @error('tgl_kirim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Tiba</label>
                        <input type="datetime-local" name="tgl_tiba" class="form-control @error('tgl_tiba') is-invalid @enderror" 
                               value="{{ old('tgl_tiba') }}">
                        @error('tgl_tiba')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status Kirim <span class="text-danger">*</span></label>
                    <select name="status_kirim" class="form-select @error('status_kirim') is-invalid @enderror" required>
                        <option value="Sedang Dikirim" {{ old('status_kirim') == 'Sedang Dikirim' ? 'selected' : '' }}>Sedang Dikirim</option>
                        <option value="Tiba Di Tujuan" {{ old('status_kirim') == 'Tiba Di Tujuan' ? 'selected' : '' }}>Tiba Di Tujuan</option>
                    </select>
                    @error('status_kirim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Kurir <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kurir" class="form-control @error('nama_kurir') is-invalid @enderror" 
                               value="{{ old('nama_kurir') }}" required maxlength="30">
                        @error('nama_kurir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon Kurir <span class="text-danger">*</span></label>
                        <input type="text" name="telpon_kurir" class="form-control @error('telpon_kurir') is-invalid @enderror" 
                               value="{{ old('telpon_kurir') }}" required maxlength="15">
                        @error('telpon_kurir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Bukti Foto</label>
                    <input type="file" name="bukti_foto" class="form-control @error('bukti_foto') is-invalid @enderror" 
                           accept="image/*">
                    @error('bukti_foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" 
                              rows="3">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('pengiriman.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection