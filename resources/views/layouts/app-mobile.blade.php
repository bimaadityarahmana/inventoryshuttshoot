<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Aplikasi Inventory')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
        }
        .sidebar {
            min-height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #2c3e50, #4ca1af);
            color: #ecf0f1;
            box-shadow: 2px 0 12px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 1.5rem;
            transition: all 0.3s ease;
            z-index: 1030;
        }
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-weight: 500;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .sidebar .nav-link:hover {
            background-color: rgb(12, 152, 145);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background-color: rgb(12, 152, 145);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 0 10px #16a085;
        }
        .sidebar .menu-header {
            color: #bdc3c7;
            font-weight: 700;
            padding: 12px 20px 6px 20px;
            margin-top: 20px;
            margin-bottom: 10px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .main-content {
            margin-left: 260px;
            padding: 2rem 2.5rem;
            min-height: 100vh;
            background-color: #fff;
            box-shadow: inset 0 0 10px #ddd;
            border-radius: 12px;
            margin-top: 1rem;
            margin-bottom: 1rem;
            transition: margin-left 0.3s ease;
        }
        h1, h3, h4 {
            color: #eef0f2;
            font-weight: 700;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: none;
        }
        .card-header {
            background-color: #16a085 !important;
            color: #fff !important;
            font-weight: 700;
            font-size: 1.25rem;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .btn-primary, .btn-success, .btn-warning, .btn-danger, .btn-secondary {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #138d75;
        }
        .btn-success:hover {
            background-color: #1abc9c;
        }
        .btn-warning:hover {
            background-color: #d68910;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }
        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        table.table thead.table-dark th {
            background-color: #16a085;
            border-color: #16a085;
            color: #fff;
        }
        table.table tbody tr:hover {
            background-color: #ecf0f1;
        }
        .badge {
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 8px;
            padding: 0.4em 0.75em;
        }
        .badge.bg-primary {
            background-color: #2980b9;
        }
        .badge.bg-success {
            background-color: #27ae60;
        }
        .badge.bg-info {
            background-color: #3498db;
        }
        .badge.bg-warning {
            background-color: #f39c12;
            color: #fff;
        }
        .badge.bg-danger {
            background-color: #e74c3c;
        }
        .alert {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                margin-left: 0;
                transition: transform 0.3s ease;
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            /* Ensure sidebar is above overlay */
            .sidebar {
                z-index: 1040;
            }
            
            .sidebar-overlay {
                z-index: 1035;
            }
        }
        
        /* Mobile menu button */
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1050;
            background: #16a085;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        
        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3" id="sidebar">
            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="text-white text-decoration-none">
                    <img src="{{ asset('assets/logo.png') }}" alt="Logo" width="159" class="mb-2">
                </a>
            </div>

            <!-- Menu Dashboard -->
            <div class="menu-header">Dashboard</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                       href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
            </ul>
            
            <!-- Menu Master -->
            <div class="menu-header">Master</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('master.barang*') ? 'active' : '' }}" 
                       href="{{ route('barang.index') }}">
                        <i class="fas fa-box"></i> Data Barang
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('master.kategori*') ? 'active' : '' }}" 
                       href="{{ route('master.kategori') }}">
                        <i class="fas fa-tags"></i> Kategori Barang
                    </a>
                </li>
            </ul>
            
            <!-- Menu Transaksi -->
            <div class="menu-header">Transaksi</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('transaksi.penyewaan*') ? 'active' : '' }}" 
                       href="{{ route('transaksi.penyewaan') }}">
                        <i class="fas fa-handshake"></i> Transaksi Penyewaan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('suratjalan*') ? 'active' : '' }}" 
                       href="{{ route('suratjalan.index') }}">
                        <i class="fas fa-file-alt"></i> Surat Jalan Event
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-grow-1" id="mainContent">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // Mobile menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            if (mobileMenuBtn && sidebar && sidebarOverlay) {
                mobileMenuBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('mobile-open');
                    sidebarOverlay.classList.toggle('active');
                });
                
                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.remove('mobile-open');
                    sidebarOverlay.classList.remove('active');
                });
            }
            
            // Close sidebar when clicking on nav links (for mobile)
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('mobile-open');
                        sidebarOverlay.classList.remove('active');
                    }
                });
            });
        });
    </script>
</body>
</html>
