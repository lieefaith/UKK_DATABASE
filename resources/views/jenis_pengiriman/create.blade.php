@extends('layouts.app')

@section('title', 'Tambah Jenis Pengiriman')
@section('page-title', 'Tambah Jenis Pengiriman')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-plus-circle"></i> Tambah Jenis Pengiriman
        </div>
        <div class="card-body">
            <form action="{{ route('jenis_pengiriman.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kirim <span class="text-danger">*</span></label>
                        <select name="jenis_kirim" class="form-select @error('jenis_kirim') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="ekonomi">Ekonomi</option>
                            <option value="kargo">Kargo</option>
                            <option value="regular">Regular</option>
                            <option value="same day">Same Day</option>
                            <option value="standard">Standard</option>
                        </select>
                        @error('jenis_kirim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Ekspedisi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ekspedisi" class="form-control @error('nama_ekspedisi') is-invalid @enderror" 
                               value="{{ old('nama_ekspedisi') }}" required>
                        @error('nama_ekspedisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo Ekspedisi</label>
                    <input type="file" name="logo_ekspedisi" class="form-control @error('logo_ekspedisi') is-invalid @enderror" 
                           accept="image/*">
                    @error('logo_ekspedisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('jenis_pengiriman.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection