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
            --sidebar-bg: #2c3e50;
            --sidebar-text: #ecf0f1;
            --sidebar-hover: #34495e;
            --sidebar-active: #1abc9c;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fa;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            z-index: 1000;
            transition: all 0.3s;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.1);
        }
        
        .sidebar-header h4 {
            font-weight: 700;
            margin: 0;
            color: white;
        }
        
        .sidebar-header small {
            display: block;
            margin-top: 5px;
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
        }
        
        .sidebar-menu {
            padding: 15px 0;
        }
        
        .menu-item {
            display: block;
            padding: 12px 25px;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            font-size: 0.95rem;
        }
        
        .menu-item:hover {
            background: var(--sidebar-hover);
            border-left-color: var(--sidebar-active);
            color: white;
            text-decoration: none;
        }
        
        .menu-item.active {
            background: var(--sidebar-hover);
            border-left-color: var(--sidebar-active);
            color: var(--sidebar-active);
            font-weight: 500;
        }
        
        .menu-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        .menu-dropdown {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .menu-dropdown.show {
            max-height: 500px;
        }
        
        .menu-dropdown .menu-item {
            padding-left: 55px;
            padding-top: 8px;
            padding-bottom: 8px;
            font-size: 0.9rem;
            border-left: 3px solid transparent !important;
        }
        
        .menu-dropdown .menu-item:hover {
            background: rgba(0,0,0,0.2);
            padding-left: 60px;
        }
        
        .menu-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 25px;
            color: var(--sidebar-text);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.95rem;
        }
        
        .menu-toggle:hover {
            background: var(--sidebar-hover);
            color: white;
            text-decoration: none;
        }
        
        .menu-toggle i {
            transition: transform 0.3s;
            font-size: 0.9rem;
        }
        
        .menu-toggle.show i {
            transform: rotate(180deg);
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        /* Topbar */
        .topbar {
            height: 60px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 999;
        }
        
        .topbar h5 {
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }
        
        .topbar .user-info {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info .dropdown {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .user-info img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .user-info .username {
            font-weight: 500;
            color: #2c3e50;
        }
        
        .user-info .role {
            font-size: 0.8rem;
            color: #7f8c8d;
        }
        
        /* Page Content */
        .page-content {
            padding: 30px;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        
        .card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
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
        
        .card-body {
            padding: 20px;
        }
        
        /* Buttons */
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
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
        }
        
        .btn-primary { background: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); }
        
        .btn-success { background: var(--success); }
        .btn-success:hover { background: #27ae60; }
        
        .btn-danger { background: var(--danger); }
        .btn-danger:hover { background: #c0392b; }
        
        .btn-warning { background: var(--warning); color: white; }
        .btn-warning:hover { background: #e67e22; }
        
        .btn-info { background: #3498db; }
        .btn-info:hover { background: #2980b9; }
        
        .btn-secondary { background: #95a5a6; }
        .btn-secondary:hover { background: #7f8c8d; }
        
        /* Tables */
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: var(--primary);
            color: white;
            font-weight: 600;
            border: none;
            padding: 12px 15px;
        }
        
        .table tbody tr {
            transition: background 0.2s;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
        .table-responsive {
            border-radius: 0 0 10px 10px;
            overflow: hidden;
        }
        
        /* Forms */
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: #2c3e50;
        }
        
        .form-control, .form-select {
            border-radius: 6px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            transition: all 0.2s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .form-control.is-invalid {
            border-color: var(--danger);
        }
        
        .invalid-feedback {
            font-size: 0.875rem;
            margin-top: 4px;
        }
        
        /* Badge */
        .badge {
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.85rem;
        }
        
        .badge.bg-primary { background: var(--primary); }
        .badge.bg-success { background: var(--success); }
        .badge.bg-danger { background: var(--danger); }
        .badge.bg-warning { background: var(--warning); color: white; }
        .badge.bg-info { background: #3498db; }
        
        /* Divider */
        .divider {
            height: 1px;
            background: rgba(255,255,255,0.1);
            margin: 10px 0;
        }
        
        /* Footer */
        .page-footer {
            background: white;
            padding: 15px 30px;
            border-top: 1px solid #eee;
            text-align: center;
            font-size: 0.85rem;
            color: #7f8c8d;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 220px;
            }
            
            .main-content {
                margin-left: 220px;
            }
            
            .topbar {
                padding: 0 15px;
            }
            
            .page-content {
                padding: 20px 15px;
            }
            
            .menu-dropdown .menu-item {
                padding-left: 45px;
            }
        }
        
        @media (max-width: 576px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .menu-item span {
                display: none;
            }
            
            .menu-item i {
                margin-right: 0;
                font-size: 1.3rem;
            }
        }
        
        /* Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        
        .toast {
            min-width: 300px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
            margin-bottom: 10px;
        }
        
        .toast-header {
            border-radius: 8px 8px 0 0;
            padding: 12px 15px;
        }
        
        .toast-body {
            padding: 15px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h4><i class="bi bi-capsule-pill"></i> Apotek UKK</h4>
            <small>Sistem Informasi</small>
        </div>
        
        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> <span>Dashboard</span>
            </a>
            
            <div class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#masterMenu" 
                 aria-expanded="{{ request()->routeIs('jenis_obat.*', 'obat.*', 'pelanggan.*', 'distributor.*', 'jenis_pengiriman.*', 'metode_bayar.*') ? 'true' : 'false' }}">
                <span><i class="bi bi-book"></i> <span>Master Data</span></span>
                <i class="bi bi-chevron-down"></i>
            </div>
            <div class="menu-dropdown collapse {{ request()->routeIs('jenis_obat.*', 'obat.*', 'pelanggan.*', 'distributor.*', 'jenis_pengiriman.*', 'metode_bayar.*') ? 'show' : '' }}" id="masterMenu">
                <a href="{{ route('jenis_obat.index') }}" class="menu-item {{ request()->routeIs('jenis_obat.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> <span>Jenis Obat</span>
                </a>
                <a href="{{ route('obat.index') }}" class="menu-item {{ request()->routeIs('obat.*') ? 'active' : '' }}">
                    <i class="bi bi-capsule"></i> <span>Obat</span>
                </a>
                <a href="{{ route('pelanggan.index') }}" class="menu-item {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> <span>Pelanggan</span>
                </a>
                <a href="{{ route('distributor.index') }}" class="menu-item {{ request()->routeIs('distributor.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> <span>Distributor</span>
                </a>
                <a href="{{ route('jenis_pengiriman.index') }}" class="menu-item {{ request()->routeIs('jenis_pengiriman.*') ? 'active' : '' }}">
                    <i class="bi bi-send"></i> <span>Jenis Pengiriman</span>
                </a>
                <a href="{{ route('metode_bayar.index') }}" class="menu-item {{ request()->routeIs('metode_bayar.*') ? 'active' : '' }}">
                    <i class="bi bi-credit-card"></i> <span>Metode Bayar</span>
                </a>
            </div>
            
            <div class="menu-toggle" data-bs-toggle="collapse" data-bs-target="#transaksiMenu" 
                 aria-expanded="{{ request()->routeIs('pembelian.*', 'penjualan.*', 'pengiriman.*') ? 'true' : 'false' }}">
                <span><i class="bi bi-cart"></i> <span>Transaksi</span></span>
                <i class="bi bi-chevron-down"></i>
            </div>
            <div class="menu-dropdown collapse {{ request()->routeIs('pembelian.*', 'penjualan.*', 'pengiriman.*') ? 'show' : '' }}" id="transaksiMenu">
                <a href="{{ route('pembelian.index') }}" class="menu-item {{ request()->routeIs('pembelian.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-plus"></i> <span>Pembelian</span>
                </a>
                <a href="{{ route('penjualan.index') }}" class="menu-item {{ request()->routeIs('penjualan.*') ? 'active' : '' }}">
                    <i class="bi bi-cart-check"></i> <span>Penjualan</span>
                </a>
                <a href="{{ route('pengiriman.index') }}" class="menu-item {{ request()->routeIs('pengiriman.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> <span>Pengiriman</span>
                </a>
            </div>
            
            <a href="{{ route('laporan.index') }}" class="menu-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> <span>Laporan</span>
            </a>
            
            <div class="divider"></div>
            
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="menu-item text-white w-100 border-0 bg-danger text-start" 
                        onclick="return confirm('Yakin ingin logout?')">
                    <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <h5>@yield('page-title', 'Dashboard')</h5>
            <div class="user-info">
                <div class="dropdown">
                    <span class="username">{{ Auth::user()->name }}</span>
                    <small class="role">{{ Auth::user()->jabatan ?? 'Admin' }}</small>
                </div>
            </div>
        </div>
        
        <!-- Page Content -->
        <div class="page-content">
            @include('components.alert')
            @yield('content')
        </div>
        
        <!-- Footer -->
        <div class="page-footer">
            <span>&copy; {{ date('Y') }} Apotek UKK - SMK TI BAZMA</span>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container"></div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Menu Toggle Animation
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggles = document.querySelectorAll('.menu-toggle');
            menuToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    this.querySelector('i').classList.toggle('show');
                });
            });
        });
        
        // Toast Notification
        function showToast(type, message) {
            const toastContainer = document.querySelector('.toast-container');
            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0 show`;
            toast.setAttribute('role', 'alert');
            toast.setAttribute('aria-live', 'assertive');
            toast.setAttribute('aria-atomic', 'true');
            
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" 
                            data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            `;
            
            toastContainer.appendChild(toast);
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                const bsToast = bootstrap.Toast.getOrCreateInstance(toast);
                bsToast.hide();
                
                toast.addEventListener('hidden.bs.toast', () => {
                    toast.remove();
                });
            }, 3000);
        }
        
        // Show toast from session
        @if(session('success'))
            showToast('success', '{{ session('success') }}');
        @endif
        
        @if(session('error'))
            showToast('danger', '{{ session('error') }}');
        @endif
        
        // Confirm Delete
        window.confirmDelete = function(form) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                form.submit();
            }
        };
        
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>