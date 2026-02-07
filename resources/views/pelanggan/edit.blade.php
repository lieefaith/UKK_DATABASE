@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page-title', 'Edit Pelanggan')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil-square"></i> Edit Pelanggan
        </div>
        <div class="card-body">
            <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pelanggan" class="form-control @error('nama_pelanggan') is-invalid @enderror" 
                               value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required>
                        @error('nama_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                               value="{{ old('email', $pelanggan->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password <small class="text-muted">(Kosongkan jika tidak ingin ubah)</small></label>
                        <input type="password" name="kata_kunci" class="form-control @error('kata_kunci') is-invalid @enderror" 
                               minlength="6" maxlength="15">
                        @error('kata_kunci')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="no_telp" class="form-control @error('no_telp') is-invalid @enderror" 
                               value="{{ old('no_telp', $pelanggan->no_telp) }}" required maxlength="15">
                        @error('no_telp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat 1 <span class="text-danger">*</span></label>
                    <input type="text" name="alamat1" class="form-control @error('alamat1') is-invalid @enderror" 
                           value="{{ old('alamat1', $pelanggan->alamat1) }}" required>
                    @error('alamat1')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kota 1 <span class="text-danger">*</span></label>
                        <input type="text" name="kota1" class="form-control @error('kota1') is-invalid @enderror" 
                               value="{{ old('kota1', $pelanggan->kota1) }}" required>
                        @error('kota1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Provinsi 1 <span class="text-danger">*</span></label>
                        <input type="text" name="propinsi1" class="form-control @error('propinsi1') is-invalid @enderror" 
                               value="{{ old('propinsi1', $pelanggan->propinsi1) }}" required>
                        @error('propinsi1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kode Pos 1 <span class="text-danger">*</span></label>
                        <input type="text" name="kodepos1" class="form-control @error('kodepos1') is-invalid @enderror" 
                               value="{{ old('kodepos1', $pelanggan->kodepos1) }}" required maxlength="10">
                        @error('kodepos1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection