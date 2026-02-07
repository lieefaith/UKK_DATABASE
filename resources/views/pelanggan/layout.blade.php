<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Apotek UKK')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --success: #2ecc71;
            --danger: #e74c3c;
            --warning: #f39c12;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: white !important;
        }
        
        .nav-link.active {
            color: white !important;
            font-weight: 600;
        }
        
        .main-content {
            padding: 30px 0;
            min-height: calc(100vh - 120px);
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
            border: none;
        }
        
        .btn {
            border-radius: 6px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
        
        .btn-primary { background: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); }
        
        .btn-success { background: var(--success); }
        .btn-success:hover { background: #27ae60; }
        
        .btn-danger { background: var(--danger); }
        .btn-danger:hover { background: #c0392b; }
        
        .btn-warning { background: var(--warning); color: white; }
        .btn-warning:hover { background: #e67e22; }
        
        .badge {
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: all 0.3s;
        }
        
        .product-card:hover {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transform: translateY(-5px);
        }
        
        .product-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .cart-badge {
            position: fixed;
            top: 15px;
            right: 20px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .footer {
            background: #2c3e50;
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        @media (max-width: 768px) {
            .main-content {
                padding: 20px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-capsule-pill"></i> Apotek UKK
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}" 
                           href="{{ route('pelanggan.dashboard') }}">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.obat.*') ? 'active' : '' }}" 
                           href="{{ route('pelanggan.obat.index') }}">
                            <i class="bi bi-capsule"></i> Katalog Obat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.penjualan.index') ? 'active' : '' }}" 
                           href="{{ route('pelanggan.penjualan.index') }}">
                            <i class="bi bi-receipt"></i> Riwayat Pesanan
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    @if(session('pelanggan'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('keranjang.index') }}">
                                <i class="bi bi-cart"></i> Keranjang
                                @if(session('cart_count') > 0)
                                    <span class="badge bg-danger">{{ session('cart_count') }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                               data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ session('pelanggan')->nama_pelanggan }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('pelanggan.dashboard') }}">
                                    <i class="bi bi-person"></i> Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout.pelanggan') }}" method="POST" class="dropdown-item">
                                        @csrf
                                        <button type="submit" class="btn btn-link text-danger p-0 w-100 text-start">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login.pelanggan') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Daftar
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Cart Badge -->
    @if(session('cart_count') && session('cart_count') > 0)
        <div class="cart-badge">
            {{ session('cart_count') }}
        </div>
    @endif

    <!-- Main Content -->
    <div class="container main-content">
        @include('components.alert')
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer mt-auto">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-capsule-pill"></i> Apotek UKK</h5>
                    <p class="mb-0">Sistem Informasi Manajemen Apotek Terpadu</p>
                    <p class="mb-0">Melayani dengan sepenuh hati</p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <p class="mb-1"><i class="bi bi-telephone"></i> (021) 1234-5678</p>
                    <p class="mb-1"><i class="bi bi-envelope"></i> info@apotekukk.com</p>
                    <p class="mb-0"><i class="bi bi-geo-alt"></i> Jl. Kesehatan No. 10, Jakarta</p>
                </div>
            </div>
            <hr class="border-secondary my-3">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} Apotek UKK - SMK TI BAZMA</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Add to cart with AJAX
        function addToCart(obatId) {
            $.ajax({
                url: '{{ route('keranjang.store') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id_obat: obatId,
                    jumlah_order: 1
                },
                success: function(response) {
                    // Update cart count
                    $('.cart-badge').text(response.cart_count);
                    if ($('.cart-badge').length === 0) {
                        $('body').append('<div class="cart-badge">' + response.cart_count + '</div>');
                    }
                    
                    // Show toast
                    alert('Obat berhasil ditambahkan ke keranjang!');
                    
                    // Reload page
                    location.reload();
                },
                error: function(xhr) {
                    alert(xhr.responseJSON?.error || 'Gagal menambahkan ke keranjang');
                }
            });
        }
        
        // Confirm delete
        function confirmDelete(url) {
            if (confirm('Apakah Anda yakin ingin menghapus?')) {
                window.location.href = url;
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>