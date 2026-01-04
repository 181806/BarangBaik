<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Barang Baik | Wujudkan Harapan Baru</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: #f8f9fa;
    }

    .navbar {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
    }

    .nav-link {
      font-weight: 500;
      color: #4b5563;
      transition: all 0.3s;
    }

    .nav-link:hover {
      color: #198754;
    }

    .nav-link.active {
      color: #198754;
      font-weight: 600;
    }

    .footer {
      background-color: #1a2e1d;
      color: #a0aec0;
    }

    .btn-primary {
      background-color: #198754;
      border-color: #198754;
    }

    .btn-primary:hover {
      background-color: #157347;
      border-color: #146c43;
    }

    .card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">
  <!-- NAVBAR START -->
  <nav class="navbar navbar-expand-lg border-bottom sticky-top py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="/">
        <img src="{{ asset('assets/img/barangBaik.png') }}" height="40" alt="Logo" class="me-2">
        <span class="fw-bold text-success">BarangBaik</span>
      </a>
      <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
        data-bs-target="#navContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
          <li class="nav-item"><a class="nav-link {{ Request::is('about') ? 'active' : '' }}"
              href="{{ url('/about') }}">Tentang
              Kami</a></li>
          @auth
            <li class="nav-item"><a class="nav-link {{ Request::is('bencana') ? 'active' : '' }}"
                href="{{ url('/bencana') }}">Bencana</a></li>
            <li class="nav-item"><a class="nav-link {{ Request::is('produk') ? 'active' : '' }}"
                href="{{ url('/produk') }}">Needs</a></li>
            <li class="nav-item"><a class="nav-link {{ Request::is('donasi/history') ? 'active' : '' }}"
                href="{{ route('donasi.history') }}">Donasi Saya</a></li>
            @if(Auth::user()->role === 'admin')
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle {{ Request::is('admin*') ? 'active' : '' }}" href="#" role="button"
                  data-bs-toggle="dropdown">Admin Panel</a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
                  {{-- <li><a class="dropdown-item" href="{{ route('produk_admin') }}"><i class="bi bi-gear me-2"></i>Kelola
                      Needs</a></li> --}}
                  <li><a class="dropdown-item" href="{{ route('donasi.admin') }}"><i class="bi bi-gift me-2"></i>Kelola
                      Donasi</a></li>
                  <li>
                    <hr class="dropdown-divider">
                  </li>
                  <li><a class="dropdown-item" href="{{ url('/bencana') }}"><i
                        class="bi bi-exclamation-triangle me-2"></i>Kelola Bencana</a></li>
                </ul>
              </li>
            @endif
          @endauth
        </ul>
        <div class="d-flex align-items-center gap-3">
          @guest
            <a href="{{ route('login') }}" class="nav-link px-2">Masuk</a>
            <a href="{{ route('register') }}" class="nav-link px-2">Daftar</a>
            <a href="{{ url('/donasi') }}" class="btn btn-success rounded-pill px-4">Donasi Sekarang</a>
          @else
            <div class="dropdown">
              <a class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" href="#" role="button"
                data-bs-toggle="dropdown">
                <img
                  src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama) }}&background=198754&color=fff&size=32"
                  class="rounded-circle me-2">
                <span class="fw-medium">{{ Auth::user()->nama }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li><a class="dropdown-item" href="{{ route('user.settings') }}"><i class="bi bi-person me-2"></i>Profil &
                    Pengaturan</a></li>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li>
                  <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger"><i
                        class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                  </form>
                </li>
              </ul>
            </div>
          @endguest
        </div>
      </div>
    </div>
  </nav>
  <!-- NAVBAR END -->

  <!-- CONTENT START-->
  <main class="flex-grow-1">
    @if(session('success'))
      <div class="container mt-4">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      </div>
    @endif
    @if(session('error'))
      <div class="container mt-4">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      </div>
    @endif
    @yield('content')
  </main>

  <!-- FOOTER START -->
  <footer class="footer mt-auto py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <h5 class="text-white fw-bold mb-3">BarangBaik</h5>
          <p class="small">Wujudkan Harapan Baru, Sayangi Bumi. Platform donasi barang terpercaya untuk membantu saudara
            kita yang terkena bencana.</p>
        </div>
        <div class="col-md-4 col-lg-2 ms-lg-auto">
          <h6 class="text-white fw-bold mb-3">Tautan Cepat</h6>
          <ul class="list-unstyled small">
            <li class="mb-2"><a href="/" class="text-decoration-none text-reset">Beranda</a></li>
            <li class="mb-2"><a href="/about" class="text-decoration-none text-reset">Tentang Kami</a></li>
            <li class="mb-2"><a href="/bencana" class="text-decoration-none text-reset">Info Bencana</a></li>
          </ul>
        </div>
        <div class="col-md-4 col-lg-3">
          <h6 class="text-white fw-bold mb-3">Kontak Kami</h6>
          <ul class="list-unstyled small">
            <li class="mb-2 text-reset"><i class="bi bi-geo-alt me-2"></i> Jl. Kebenaran No. 123, Jakarta</li>
            <li class="mb-2 text-reset"><i class="bi bi-envelope me-2"></i> info@barangbaik.id</li>
            <li class="mb-2 text-reset"><i class="bi bi-telephone me-2"></i> +62 812-3456-7890</li>
          </ul>
        </div>
      </div>
      <hr class="my-4 opacity-10">
      <div class="text-center small py-2">
        &copy; {{ date('Y') }} BarangBaik. Seluruh hak cipta dilindungi.
      </div>
    </div>
  </footer>
  <!-- FOOTER END -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>