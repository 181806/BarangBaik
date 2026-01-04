<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Barang Baik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #416545 0%, #2d4a32 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            padding-top: 20px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 4px 0;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .admin-header {
            background: white;
            padding: 15px 20px;
            margin: -20px -20px 20px -20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <h4 class="fw-bold">BarangBaik Admin</h4>
            <small>{{ Auth::user()->nama }}</small>
        </div>

        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->is('admin/donasi*') ? 'active' : '' }}" href="{{ route('admin.donasi') }}">
                <i class="bi bi-gift me-2"></i> Kelola Donasi
            </a>
            <a class="nav-link {{ request()->is('admin/bencana*') ? 'active' : '' }}"
                href="{{ route('admin.bencana') }}">
                <i class="bi bi-exclamation-triangle me-2"></i> Kelola Bencana
            </a>
            {{-- <a class="nav-link {{ request()->is('admin/produk*') || request()->is('admin/tambah*') ? 'active' : '' }}"
                href="/admin/produk_admin">
                <i class="bi bi-box-seam me-2"></i> Kelola Produk
            </a> --}}
            <hr class="text-white">
            <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}"
                href="{{ route('admin.profile') }}">
                <i class="bi bi-person-circle me-2"></i> Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header">
            <h3 class="mb-0" style="color: #416545;">Admin Panel</h3>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>