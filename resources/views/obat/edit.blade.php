@extends('layouts.app')

@section('title', 'Edit Obat')
@section('page-title', 'Edit Obat')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil-square"></i> Edit Obat
        </div>
        <div class="card-body">
            <form action="{{ route('obat.update', $obat->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Obat <span class="text-danger">*</span></label>
                        <input type="text" name="nama_obat" class="form-control @error('nama_obat') is-invalid @enderror" 
                               value="{{ old('nama_obat', $obat->nama_obat) }}" required>
                        @error('nama_obat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Obat <span class="text-danger">*</span></label>
                        <select name="id_jenis" class="form-select @error('id_jenis') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis --</option>
                            @foreach(\App\Models\JenisObat::all() as $jenis)
                                <option value="{{ $jenis->id }}" {{ (old('id_jenis') ?? $obat->id_jenis) == $jenis->id ? 'selected' : '' }}>
                                    {{ $jenis->jenis }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_jenis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Jual <span class="text-danger">*</span></label>
                        <input type="number" name="harga_jual" class="form-control @error('harga_jual') is-invalid @enderror" 
                               value="{{ old('harga_jual', $obat->harga_jual) }}" required min="0">
                        @error('harga_jual')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Beli <span class="text-danger">*</span></label>
                        <input type="number" name="harga_beli" class="form-control @error('harga_beli') is-invalid @enderror" 
                               value="{{ old('harga_beli', $obat->harga_beli) }}" required min="0">
                        @error('harga_beli')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi_obat" class="form-control @error('deskripsi_obat') is-invalid @enderror" 
                              rows="3" required>{{ old('deskripsi_obat', $obat->deskripsi_obat) }}</textarea>
                    @error('deskripsi_obat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Foto 1 <span class="text-danger">*</span></label>
                        <input type="file" name="foto1" class="form-control @error('foto1') is-invalid @enderror">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah</small>
                        @error('foto1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Foto 2</label>
                        <input type="file" name="foto2" class="form-control @error('foto2') is-invalid @enderror">
                        @error('foto2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Foto 3</label>
                        <input type="file" name="foto3" class="form-control @error('foto3') is-invalid @enderror">
                        @error('foto3')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok <span class="text-danger">*</span></label>
                    <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" 
                           value="{{ old('stok', $obat->stok) }}" required min="0">
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('obat.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection