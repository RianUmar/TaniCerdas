@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        @if($errors->any())
            <div class="alert alert-danger shadow-sm rounded-3">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        @if(isset($ai_class))
            <div class="card shadow-sm border-0 mb-4" style="border-radius:14px;">
                <div class="card-body text-center p-4">
                    <h5 class="text-muted mb-3 fw-semibold">Hasil Pemindaian</h5>
                    <img src="{{ $image_url }}" alt="Scan Tanaman" class="img-fluid rounded-3 shadow mb-4" style="max-height:300px;border:4px solid #fff;">

                    <div class="alert border-0 py-3 mb-0" style="background:linear-gradient(135deg,#d4edda,#c3e6cb);border-radius:12px;">
                        <h5 class="fw-bold text-success mb-1">✅ Analisis Selesai!</h5>
                        <p class="mb-1 fs-5 text-dark">Terdeteksi: <strong>{{ str_replace('_', ' ', $ai_class) }}</strong></p>
                        <small class="text-muted">Tingkat Keyakinan: <strong>{{ $confidence }}%</strong></small>
                    </div>
                </div>
            </div>

            @if($disease_data)
                <div class="card shadow-sm border-0 mb-4" style="border-radius:14px;border-left:5px solid #2d8a4e !important;">
                    <div class="card-header bg-white py-3 border-0" style="border-radius:14px 14px 0 0;">
                        <h5 class="mb-0 fw-bold text-success"><i class="bi bi-clipboard2-pulse me-2"></i>Detail & Penanganan</h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="p-3 rounded-3" style="background:#f8f9fa;">
                                    <div class="text-muted small fw-semibold text-uppercase mb-1">Jenis Tanaman</div>
                                    <div class="fw-semibold">{{ $disease_data->plant_type }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 rounded-3" style="background:#f8f9fa;">
                                    <div class="text-muted small fw-semibold text-uppercase mb-1">Gejala</div>
                                    <div>{{ $disease_data->description }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 rounded-3 border-start border-4 border-success" style="background:#f0f7f0;">
                                    <div class="text-muted small fw-semibold text-uppercase mb-1">💊 Solusi Penanganan</div>
                                    <div>{{ $disease_data->solution }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning shadow-sm rounded-3 mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Informasi detail untuk <strong>{{ $ai_class }}</strong> belum tersedia. Silakan hubungi Admin.
                </div>
            @endif
        @endif

        <div class="card shadow-sm border-0" style="border-radius:14px;">
            <div class="card-header py-3 border-0 text-white" style="background:linear-gradient(135deg,#1a5c32,#2d8a4e);border-radius:14px 14px 0 0;">
                <h5 class="mb-0"><i class="bi bi-camera me-2"></i>Cek Kesehatan Tanaman</h5>
            </div>
            <div class="card-body p-4 text-center">
                <p class="text-muted mb-4">Upload foto daun tanaman untuk mendeteksi penyakit secara otomatis menggunakan AI.</p>
                <form action="{{ route('scan.analyze') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="mb-4">
                        <input class="form-control form-control-lg" type="file" name="plant_image" id="plant_image" accept="image/*" required>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Format: JPG, JPEG, PNG (Maks 2MB)</div>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm" id="btnSubmit">
                        <span id="btnText"><i class="bi bi-search me-2"></i>Analisis Sekarang</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
    document.getElementById('uploadForm').onsubmit = function() {
        const btn = document.getElementById('btnSubmit');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sedang Menganalisis...';
    };
</script>
@endsection
