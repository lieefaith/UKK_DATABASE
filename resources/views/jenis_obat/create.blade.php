@extends('layouts.app')

@section('title', 'Tambah Jenis Obat')
@section('page-title', 'Tambah Jenis Obat')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-plus-circle"></i> Tambah Jenis Obat
        </div>
        <div class="card-body">
            <form action="{{ route('jenis_obat.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis <span class="text-danger">*</span></label>
                        <input type="text" name="jenis" class="form-control @error('jenis') is-invalid @enderror" 
                               value="{{ old('jenis') }}" required autofocus>
                        @error('jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image_url" class="form-control @error('image_url') is-invalid @enderror" 
                               value="{{ old('image_url') }}">
                        @error('image_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi_jenis" class="form-control @error('deskripsi_jenis') is-invalid @enderror" 
                              rows="4" required>{{ old('deskripsi_jenis') }}</textarea>
                    @error('deskripsi_jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('jenis_obat.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection