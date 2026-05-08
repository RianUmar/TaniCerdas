<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TaniCerdas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f7f0; min-height: 100vh; }
        .auth-sidebar {
            background:
                linear-gradient(135deg, rgba(26,92,50,.75) 0%, rgba(45,138,78,.68) 50%, rgba(58,173,99,.58) 100%),
                url('/images/hero1.jpg') center center / cover no-repeat;
            min-height: 100vh;
        }
        .brand { font-weight: 800; font-size: 1.8rem; color: #fff; }
        .brand span { color: #a8e6a3; }
        .form-control:focus { border-color: #2d8a4e; box-shadow: 0 0 0 .2rem rgba(45,138,78,.2); }
        .btn-success { background: #2d8a4e; border-color: #2d8a4e; }
        .btn-success:hover { background: #236b3d; border-color: #236b3d; }
        .input-group-text { background: #f8f9fa; border-right: none; }
        .form-control { border-left: none; }
        .form-control:focus { border-left: none; }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">

        {{-- Sidebar Kiri --}}
        <div class="col-lg-5 auth-sidebar d-none d-lg-flex flex-column justify-content-between p-5">
            <div>
                <a href="{{ url('/') }}" class="text-decoration-none">
                    <div class="brand">🌿 Tani<span>Cerdas</span></div>
                </a>
                <p class="text-white-50 mt-2 small">Deteksi Penyakit Tanaman dengan AI</p>
            </div>
            <div>
                <div style="background:rgba(255,255,255,.1);border-radius:16px;backdrop-filter: blur(7px);padding:1.5rem;border:1px solid rgba(255,255,255,.2);">
                    <div class="text-white fw-semibold mb-2">🔬 Analisis AI Instan</div>
                    <p class="text-white-50 small mb-3">Upload foto daun dan dapatkan diagnosis penyakit dalam hitungan detik.</p>
                    <div class="text-white fw-semibold mb-2">📚 Pusat Edukasi Pertanian</div>
                    <p class="text-white-50 small mb-0">Akses panduan pertanian lengkap untuk meningkatkan hasil panen.</p>
                </div>
            </div>
            <p class="text-white-50 small mb-0">© {{ date('Y') }} TaniCerdas</p>
        </div>

        {{-- Form Kanan --}}
        <div class="col-lg-7 d-flex align-items-center justify-content-center p-4">
            <div style="width:100%;max-width:420px;">

                <div class="d-lg-none text-center mb-4">
                    <a href="{{ url('/') }}" class="text-decoration-none">
                        <span style="font-weight:800;font-size:1.6rem;color:#2d8a4e;">🌿 TaniCerdas</span>
                    </a>
                </div>

                <h2 class="fw-bold mb-1" style="color:#1a3a2a;">Selamat Datang!</h2>
                <p class="text-muted mb-4">Masuk ke akun TaniCerdas Anda</p>

                @if($errors->any())
                    <div class="alert alert-danger rounded-3 py-2 small">
                        <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>

                <hr class="my-4">

                <p class="text-center text-muted small mb-0">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Daftar Gratis</a>
                </p>
                <p class="text-center mt-2 mb-0">
                    <a href="{{ route('education.index') }}" class="text-muted small text-decoration-none">
                        <i class="bi bi-book me-1"></i>Lihat Edukasi Pertanian tanpa login
                    </a>
                </p>
            </div>
        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
