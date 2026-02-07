<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Apotek UKK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .welcome-container {
            text-align: center;
            color: white;
            max-width: 800px;
        }
        
        .welcome-icon {
            font-size: 6rem;
            margin-bottom: 30px;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .welcome-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .welcome-subtitle {
            font-size: 1.2rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn-custom {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        .btn-admin {
            background: white;
            color: #667eea;
        }
        
        .btn-pelanggan {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <i class="bi bi-capsule-pill welcome-icon"></i>
        <h1 class="welcome-title">Apotek UKK</h1>
        <p class="welcome-subtitle">Sistem Informasi Manajemen Apotek Terpadu</p>
        
        <div class="btn-group">
            <a href="{{ route('login') }}" class="btn btn-custom btn-admin">
                <i class="bi bi-person-circle me-2"></i> Login Admin
            </a>
            <a href="{{ route('login.pelanggan') }}" class="btn btn-custom btn-pelanggan">
                <i class="bi bi-person me-2"></i> Login Pelanggan
            </a>
        </div>
        
        <div class="mt-5">
            <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-white text-decoration-underline">Daftar Sekarang</a></p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>