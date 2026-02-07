@extends('pelanggan.layout')

@section('title', 'Checkout')
@section('content')
<form action="{{ route('pelanggan.penjualan.store') }}" method="POST">
    @csrf
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-truck"></i> Informasi Pengiriman
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman <span class="text-danger">*</span></label>
                        <select name="alamat_pengiriman" class="form-select @error('alamat_pengiriman') is-invalid @enderror" required>
                            <option value="alamat1">Alamat 1: {{ session('pelanggan')->alamat1 }}, {{ session('pelanggan')->kota1 }}</option>
                            @if(session('pelanggan')->alamat2)
                                <option value="alamat2">Alamat 2: {{ session('pelanggan')->alamat2 }}, {{ session('pelanggan')->kota2 }}</option>
                            @endif
                            @if(session('pelanggan')->alamat3)
                                <option value="alamat3">Alamat 3: {{ session('pelanggan')->alamat3 }}, {{ session('pelanggan')->kota3 }}</option>
                            @endif
                        </select>
                        @error('alamat_pengiriman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Upload Resep (Opsional)</label>
                        <input type="file" name="url_resep" class="form-control @error('url_resep') is-invalid @enderror" accept="image/*">
                        @error('url_resep')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-list-ul"></i> Detail Pesanan
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Obat</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($keranjang as $item)
                                    <tr>
                                        <td>{{ $item->obat->nama_obat }}</td>
                                        <td>{{ $item->jumlah_order }}</td>
                                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-credit-card"></i> Metode Pembayaran
                </div>
                <div class="card-body">
                    <select name="id_metode_bayar" class="form-select @error('id_metode_bayar') is-invalid @enderror" required>
                        <option value="">-- Pilih Metode --</option>
                        @foreach(\App\Models\MetodeBayar::all() as $metode)
                            <option value="{{ $metode->id }}">{{ $metode->metode_pembayaran }} - {{ $metode->tempat_bayar }}</option>
                        @endforeach
                    </select>
                    @error('id_metode_bayar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-send"></i> Jenis Pengiriman
                </div>
                <div class="card-body">
                    <select name="id_jenis_kirim" class="form-select @error('id_jenis_kirim') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Kirim --</option>
                        @foreach(\App\Models\JenisPengiriman::all() as $jenis)
                            <option value="{{ $jenis->id }}">{{ $jenis->jenis_kirim }} - {{ $jenis->nama_ekspedisi }}</option>
                        @endforeach
                    </select>
                    @error('id_jenis_kirim')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-cash-coin"></i> Ringkasan Pembayaran
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <span>Subtotal:</span>
                        <strong class="float-end">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    <div class="mb-2">
                        <span>Ongkos Kirim:</span>
                        <input type="number" name="ongkos_kirim" class="form-control form-control-sm @error('ongkos_kirim') is-invalid @enderror" 
                               value="15000" min="0" required>
                        @error('ongkos_kirim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-2">
                        <span>Biaya App:</span>
                        <strong class="float-end">Rp 5.000</strong>
                        <input type="hidden" name="biaya_app" value="5000">
                    </div>
                    <hr>
                    <div class="mb-3">
                        <span><strong>Total Bayar:</strong></span>
                        <strong class="float-end text-primary" id="totalBayar">Rp {{ number_format($total + 15000 + 5000, 0, ',', '.') }}</strong>
                    </div>
                    
                    <input type="hidden" name="total_bayar" id="totalBayarInput" value="{{ $total + 15000 + 5000 }}">
                    
                    <button type="submit" class="btn btn-success w-100 btn-lg">
                        <i class="bi bi-bag-check"></i> Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    // Update total bayar when ongkos kirim changes
    $('input[name="ongkos_kirim"]').on('input', function() {
        const subtotal = {{ $total }};
        const ongkosKirim = parseInt($(this).val()) || 0;
        const biayaApp = 5000;
        const total = subtotal + ongkosKirim + biayaApp;
        
        $('#totalBayar').text('Rp ' + total.toLocaleString('id-ID'));
        $('#totalBayarInput').val(total);
    });
</script>
@endpush
@endsection