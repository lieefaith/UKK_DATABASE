@extends('layouts.app')

@section('title', 'Edit Distributor')
@section('page-title', 'Edit Distributor')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pencil-square"></i> Edit Distributor
        </div>
        <div class="card-body">
            <form action="{{ route('distributor.update', $distributor->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Distributor <span class="text-danger">*</span></label>
                        <input type="text" name="nama_distributor" class="form-control @error('nama_distributor') is-invalid @enderror" 
                               value="{{ old('nama_distributor', $distributor->nama_distributor) }}" required>
                        @error('nama_distributor')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" 
                               value="{{ old('telepon', $distributor->telepon) }}" required maxlength="15">
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" 
                              rows="3" required>{{ old('alamat', $distributor->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                    <a href="{{ route('distributor.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection