<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaniCerdas - Deteksi Penyakit Tanaman dengan AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        .hero {
            background:
                linear-gradient(135deg, rgba(26,92,50,.75) 0%, rgba(45,138,78,.68) 50%, rgba(58,173,99,.58) 100%),
                url('{{ asset('images/hero.jpg') }}') center center / cover no-repeat;
            min-height: 90vh;
            display: flex;
            align-items: center;
        }
        .hero-badge { background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.3); border-radius: 50px; display: inline-block; padding: 6px 16px; font-size: .85rem; color: #fff; margin-bottom: 1.5rem; }
        .hero h1 { font-size: 3rem; font-weight: 800; color: #fff; line-height: 1.15; }
        .hero h1 span { color: #a8e6a3; }
        .hero p { color: rgba(255,255,255,.85); font-size: 1.15rem; }
        .hero-card { background: rgba(255,255,255,.1); backdrop-filter: blur(7px); border: 1px solid rgba(255,255,255,.2); border-radius: 16px; padding: 2rem; color: #fff; }
        .feature-icon { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1rem; }
        .section-title { font-weight: 700; font-size: 2rem; color: #1a3a2a; }
        .step-number { width: 40px; height: 40px; background: #2d8a4e; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; flex-shrink: 0; }
        .navbar-brand { font-weight: 700; font-size: 1.4rem; }
        .navbar-brand span { color: #a8e6a3; }
        footer { background: #1a3a2a; color: #a8c8b0; }
    </style>
</head>
<body style="background:#f0f7f0;">

<nav class="navbar navbar-expand-lg navbar-dark bg-transparent position-absolute w-100" style="z-index:10;">
    <div class="container">
        <a class="navbar-brand" href="#">🌿 Tani<span>Cerdas</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navTop">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navTop">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link text-white" href="{{ route('education.index') }}"><i class="bi bi-book me-1"></i>Edukasi</a></li>
            </ul>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('scan.index') }}" class="btn btn-light text-success fw-semibold btn-sm">Buka Aplikasi</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-light text-success fw-semibold btn-sm">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">🤖 Didukung Kecerdasan Buatan</div>
                <h1>Deteksi Penyakit <span>Tanaman</span> Lebih Cepat & Akurat</h1>
                <p class="my-4">TaniCerdas membantu petani mendeteksi penyakit tanaman hanya dengan foto daun. Dapatkan diagnosis instan dan solusi penanganan yang tepat.</p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('scan.index') }}" class="btn btn-light text-success fw-bold px-4 py-2">
                            <i class="bi bi-camera me-2"></i>Mulai Scan Sekarang
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-light text-success fw-bold px-4 py-2">
                            <i class="bi bi-person-plus me-2"></i>Daftar Gratis
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light px-4 py-2">Sudah Punya Akun</a>
                    @endauth
                    <a href="{{ route('education.index') }}" class="btn btn-outline-light px-4 py-2">
                        <i class="bi bi-book me-2"></i>Baca Edukasi
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div style="width:48px;height:48px;background:rgba(255,255,255,.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">🔬</div>
                        <div>
                            <div class="fw-bold">Analisis AI Selesai</div>
                            <div style="font-size:.85rem;opacity:.75;">Tingkat keyakinan: 94.7%</div>
                        </div>
                    </div>
                    <div style="background:rgba(255,255,255,.15);border-radius:10px;padding:1rem;margin-bottom:.75rem;">
                        <div style="font-size:.8rem;opacity:.7;text-transform:uppercase;letter-spacing:.5px;">Terdeteksi</div>
                        <div class="fw-bold fs-5">Bacterial Leaf Blight</div>
                        <div style="font-size:.85rem;opacity:.8;">Tanaman: Padi</div>
                    </div>
                    <div style="background:rgba(255,255,255,.1);border-radius:10px;padding:1rem;">
                        <div style="font-size:.8rem;opacity:.7;text-transform:uppercase;letter-spacing:.5px;">Solusi</div>
                        <div style="font-size:.9rem;opacity:.9;">Gunakan fungisida berbahan aktif tembaga dan pastikan drainase lahan baik.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fitur -->
<section class="py-5" style="background:#fff;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Fitur Unggulan TaniCerdas</h2>
            <p class="text-muted">Semua yang Anda butuhkan untuk menjaga kesehatan tanaman</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 p-4 shadow-sm">
                    <div class="feature-icon bg-success bg-opacity-10 text-success">🔬</div>
                    <h5 class="fw-bold">Deteksi AI Instan</h5>
                    <p class="text-muted mb-0">Upload foto daun dan dapatkan hasil diagnosis penyakit dalam hitungan detik menggunakan model AI terlatih.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 shadow-sm">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary">📚</div>
                    <h5 class="fw-bold">Pusat Edukasi Pertanian</h5>
                    <p class="text-muted mb-0">Akses ratusan artikel panduan pertanian: pemupukan, pengendalian hama, irigasi, dan teknik budidaya modern.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 p-4 shadow-sm">
                    <div class="feature-icon bg-warning bg-opacity-10 text-warning">💊</div>
                    <h5 class="fw-bold">Solusi Penanganan</h5>
                    <p class="text-muted mb-0">Setiap deteksi penyakit dilengkapi dengan rekomendasi solusi penanganan yang praktis dan mudah diterapkan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cara Kerja -->
<section class="py-5" style="background:#f0f7f0;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Cara Menggunakan TaniCerdas</h2>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach([['Daftar Akun','Buat akun gratis dalam 1 menit.','bi-person-plus'],['Foto Daun','Ambil foto daun tanaman yang terlihat sakit.','bi-camera'],['Upload & Analisis','Upload foto dan biarkan AI bekerja.','bi-cloud-upload'],['Dapatkan Hasil','Terima diagnosis dan solusi penanganan.','bi-check-circle']] as $i => $step)
            <div class="col-6 col-md-3 text-center">
                <div class="step-number mx-auto mb-3">{{ $i+1 }}</div>
                <i class="bi {{ $step[2] }} fs-2 text-success mb-2 d-block"></i>
                <h6 class="fw-bold">{{ $step[0] }}</h6>
                <p class="text-muted small mb-0">{{ $step[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background:linear-gradient(135deg,#1a5c32,#2d8a4e);">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Mulai Lindungi Tanaman Anda Sekarang</h2>
        <p class="mb-4 opacity-75">Gratis untuk semua petani Indonesia</p>
        @guest
        <a href="{{ route('register') }}" class="btn btn-light text-success fw-bold px-5 py-2 me-3">Daftar Gratis</a>
        <a href="{{ route('education.index') }}" class="btn btn-outline-light px-5 py-2">Baca Edukasi</a>
        @else
        <a href="{{ route('scan.index') }}" class="btn btn-light text-success fw-bold px-5 py-2">Mulai Scan</a>
        @endguest
    </div>
</section>

<footer class="py-4">
    <div class="container text-center">
        <p class="mb-0 small">© {{ date('Y') }} TaniCerdas — Deteksi Penyakit Tanaman dengan AI</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
