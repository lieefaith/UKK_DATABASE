@extends('layouts.app')

@section('title', 'Edit Jenis Pengiriman')
@section('page-title', 'Edit Jenis Pengiriman')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil-square"></i> Edit Jenis Pengiriman
        </div>
        <div class="card-body">
            <form action="{{ route('jenis_pengiriman.update', $jenisPengiriman->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kirim <span class="text-danger">*</span></label>
                        <select name="jenis_kirim" class="form-select @error('jenis_kirim') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="ekonomi" {{ old('jenis_kirim', $jenisPengiriman->jenis_kirim) == 'ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                            <option value="kargo" {{ old('jenis_kirim', $jenisPengiriman->jenis_kirim) == 'kargo' ? 'selected' : '' }}>Kargo</option>
                            <option value="regular" {{ old('jenis_kirim', $jenisPengiriman->jenis_kirim) == 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="same day" {{ old('jenis_kirim', $jenisPengiriman->jenis_kirim) == 'same day' ? 'selected' : '' }}>Same Day</option>
                            <option value="standard" {{ old('jenis_kirim', $jenisPengiriman->jenis_kirim) == 'standard' ? 'selected' : '' }}>Standard</option>
                        </select>
                        @error('jenis_kirim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Ekspedisi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ekspedisi" class="form-control @error('nama_ekspedisi') is-invalid @enderror" 
                               value="{{ old('nama_ekspedisi', $jenisPengiriman->nama_ekspedisi) }}" required>
                        @error('nama_ekspedisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo Ekspedisi</label>
                    <input type="file" name="logo_ekspedisi" class="form-control @error('logo_ekspedisi') is-invalid @enderror" 
                           accept="image/*">
                    @if($jenisPengiriman->logo_ekspedisi)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $jenisPengiriman->logo_ekspedisi) }}" width="100" class="img-thumbnail">
                        </div>
                    @endif
                    @error('logo_ekspedisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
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