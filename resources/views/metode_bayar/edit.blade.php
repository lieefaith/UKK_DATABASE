@extends('layouts.app')

@section('title', 'Edit Metode Bayar')
@section('page-title', 'Edit Metode Bayar')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil-square"></i> Edit Metode Bayar
        </div>
        <div class="card-body">
            <form action="{{ route('metode_bayar.update', $metodeBayar->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <input type="text" name="metode_pembayaran" class="form-control @error('metode_pembayaran') is-invalid @enderror" 
                               value="{{ old('metode_pembayaran', $metodeBayar->metode_pembayaran) }}" required>
                        @error('metode_pembayaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tempat Bayar <span class="text-danger">*</span></label>
                        <input type="text" name="tempat_bayar" class="form-control @error('tempat_bayar') is-invalid @enderror" 
                               value="{{ old('tempat_bayar', $metodeBayar->tempat_bayar) }}" required maxlength="50">
                        @error('tempat_bayar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Rekening</label>
                        <input type="text" name="no_rekening" class="form-control @error('no_rekening') is-invalid @enderror" 
                               value="{{ old('no_rekening', $metodeBayar->no_rekening) }}" maxlength="25">
                        @error('no_rekening')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Logo</label>
                        <input type="file" name="url_logo" class="form-control @error('url_logo') is-invalid @enderror" 
                               accept="image/*">
                        @if($metodeBayar->url_logo)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $metodeBayar->url_logo) }}" width="100" class="img-thumbnail">
                            </div>
                        @endif
                        @error('url_logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('metode_bayar.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection