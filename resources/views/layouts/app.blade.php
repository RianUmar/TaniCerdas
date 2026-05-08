<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaniCerdas - Deteksi Penyakit Tanaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f0f7f0; font-family: 'Segoe UI', sans-serif; }
        .navbar-brand { font-weight: 700; font-size: 1.4rem; letter-spacing: -0.5px; }
        .navbar-brand span { color: #a8e6a3; }
        .navbar { box-shadow: 0 2px 8px rgba(0,0,0,.15); }
        .nav-link.active { font-weight: 600; background: rgba(255,255,255,.15); border-radius: 6px; }
        .card { border: none; border-radius: 12px; }
        .btn-success { background: #2d8a4e; border-color: #2d8a4e; }
        .btn-success:hover { background: #236b3d; border-color: #236b3d; }
        footer { background: #1a3a2a; color: #a8c8b0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                🌿 Tani<span>Cerdas</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('education.*') ? 'active' : '' }}" href="{{ route('education.index') }}">
                            <i class="bi bi-book me-1"></i>Edukasi
                        </a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('scan.*') ? 'active' : '' }}" href="{{ route('scan.index') }}">
                            <i class="bi bi-camera me-1"></i>AI Scanner
                        </a>
                    </li>
                    @if(auth()->user()->role === 'admin')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-gear me-1"></i>Admin
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.diseases.index') }}"><i class="bi bi-bug me-2"></i>Kelola Penyakit</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.education.index') }}"><i class="bi bi-journal-text me-2"></i>Kelola Edukasi</a></li>
                        </ul>
                    </li>
                    @endif
                    @endauth
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="text-white-50 small"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-light text-success fw-semibold">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0 small">© {{ date('Y') }} TaniCerdas — Kelompok 1</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
