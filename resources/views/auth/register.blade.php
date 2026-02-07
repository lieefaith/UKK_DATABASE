<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Pelanggan - Apotek UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
        }
        
        .register-header {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .register-header i {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .register-body {
            padding: 30px;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #f6d365;
            box-shadow: 0 0 0 0.2rem rgba(246, 211, 101, 0.25);
        }
        
        .btn-register {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(246, 211, 101, 0.4);
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="register-header">
            <i class="bi bi-person-plus"></i>
            <h3>Daftar Akun Pelanggan</h3>
            <p class="mb-0">Apotek UKK</p>
        </div>
        
        <div class="register-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nama_pelanggan" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('nama_pelanggan') is-invalid @enderror" 
                               id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required>
                        @error('nama_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kata_kunci" class="form-label">Password</label>
                        <input type="password" class="form-control @error('kata_kunci') is-invalid @enderror" 
                               id="kata_kunci" name="kata_kunci" required minlength="6" maxlength="15">
                        @error('kata_kunci')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="no_telp" class="form-label">No. Telepon</label>
                        <input type="text" class="form-control @error('no_telp') is-invalid @enderror" 
                               id="no_telp" name="no_telp" value="{{ old('no_telp') }}" required maxlength="15">
                        @error('no_telp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <hr class="my-4">
                
                <h6 class="mb-3">Alamat Utama</h6>
                
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="alamat1" class="form-label">Alamat Lengkap</label>
                        <input type="text" class="form-control @error('alamat1') is-invalid @enderror" 
                               id="alamat1" name="alamat1" value="{{ old('alamat1') }}" required>
                        @error('alamat1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="kota1" class="form-label">Kota</label>
                        <input type="text" class="form-control @error('kota1') is-invalid @enderror" 
                               id="kota1" name="kota1" value="{{ old('kota1') }}" required>
                        @error('kota1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="propinsi1" class="form-label">Provinsi</label>
                        <input type="text" class="form-control @error('propinsi1') is-invalid @enderror" 
                               id="propinsi1" name="propinsi1" value="{{ old('propinsi1') }}" required>
                        @error('propinsi1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label for="kodepos1" class="form-label">Kode Pos</label>
                        <input type="text" class="form-control @error('kodepos1') is-invalid @enderror" 
                               id="kodepos1" name="kodepos1" value="{{ old('kodepos1') }}" required maxlength="10">
                        @error('kodepos1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <button type="submit" class="btn btn-register">
                    <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
                </button>
            </form>
            
            <div class="text-center mt-3">
                <p class="mb-0">Sudah punya akun? <a href="{{ route('login.pelanggan') }}" class="text-primary">Login di sini</a></p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>