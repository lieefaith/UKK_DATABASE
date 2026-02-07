@extends('layouts.app')

@section('title', 'Tambah Pembelian')
@section('page-title', 'Tambah Pembelian')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <i class="bi bi-plus-circle"></i> Tambah Pembelian
        </div>
        <div class="card-body">
            <form action="{{ route('pembelian.store') }}" method="POST" id="formPembelian">
                @csrf

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">No Nota <span class="text-danger">*</span></label>
                        <input type="text" name="nonota" class="form-control @error('nonota') is-invalid @enderror" 
                               value="{{ old('nonota') }}" required autofocus>
                        @error('nonota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">No Invoice <span class="text-danger">*</span></label>
                        <input type="text" name="no_invoice" class="form-control @error('no_invoice') is-invalid @enderror" 
                               value="{{ old('no_invoice') }}" required>
                        @error('no_invoice')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Pembelian <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_pembelian" class="form-control @error('tgl_pembelian') is-invalid @enderror" 
                               value="{{ old('tgl_pembelian', date('Y-m-d')) }}" required>
                        @error('tgl_pembelian')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Distributor <span class="text-danger">*</span></label>
                    <select name="id_distributor" class="form-select @error('id_distributor') is-invalid @enderror" required>
                        <option value="">-- Pilih Distributor --</option>
                        @foreach(\App\Models\Distributor::all() as $distributor)
                            <option value="{{ $distributor->id }}" {{ old('id_distributor') == $distributor->id ? 'selected' : '' }}>
                                {{ $distributor->nama_distributor }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_distributor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <h5>Detail Pembelian</h5>
                <div id="detailPembelian">
                    <div class="row mb-3 detail-item">
                        <div class="col-md-4">
                            <label class="form-label">Obat <span class="text-danger">*</span></label>
                            <select name="id_obat[]" class="form-select obat-select" required>
                                <option value="">-- Pilih Obat --</option>
                                @foreach(\App\Models\Obat::all() as $obat)
                                    <option value="{{ $obat->id }}" data-harga="{{ $obat->harga_beli }}">
                                        {{ $obat->nama_obat }} (Stok: {{ $obat->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_beli[]" class="form-control jumlah-input" required min="1">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Harga Beli <span class="text-danger">*</span></label>
                            <input type="number" name="harga_beli[]" class="form-control harga-input" required min="0">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Subtotal</label>
                            <input type="number" class="form-control subtotal-input" readonly>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-success btn-sm btn-add-detail w-100">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 offset-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>Total Bayar:</strong>
                                    <span id="totalBayar">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Add detail row
        $(document).on('click', '.btn-add-detail', function() {
            const newRow = `
                <div class="row mb-3 detail-item">
                    <div class="col-md-4">
                        <select name="id_obat[]" class="form-select obat-select" required>
                            <option value="">-- Pilih Obat --</option>
                            @foreach(\App\Models\Obat::all() as $obat)
                                <option value="{{ $obat->id }}" data-harga="{{ $obat->harga_beli }}">
                                    {{ $obat->nama_obat }} (Stok: {{ $obat->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="jumlah_beli[]" class="form-control jumlah-input" required min="1">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="harga_beli[]" class="form-control harga-input" required min="0">
                    </div>
                    <div class="col-md-2">
                        <input type="number" class="form-control subtotal-input" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm btn-remove-detail w-100">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#detailPembelian').append(newRow);
        });

        // Remove detail row
        $(document).on('click', '.btn-remove-detail', function() {
            $(this).closest('.detail-item').remove();
            calculateTotal();
        });

        // Set harga when obat selected
        $(document).on('change', '.obat-select', function() {
            const harga = $(this).find(':selected').data('harga');
            $(this).closest('.row').find('.harga-input').val(harga);
            calculateSubtotal($(this).closest('.row'));
        });

        // Calculate subtotal when jumlah or harga changed
        $(document).on('input', '.jumlah-input, .harga-input', function() {
            calculateSubtotal($(this).closest('.row'));
        });

        function calculateSubtotal(row) {
            const jumlah = row.find('.jumlah-input').val() || 0;
            const harga = row.find('.harga-input').val() || 0;
            const subtotal = jumlah * harga;
            row.find('.subtotal-input').val(subtotal);
            calculateTotal();
        }

        function calculateTotal() {
            let total = 0;
            $('.subtotal-input').each(function() {
                total += parseInt($(this).val() || 0);
            });
            $('#totalBayar').text('Rp ' + total.toLocaleString('id-ID'));
        }
    });
</script>
@endpush
@endsection