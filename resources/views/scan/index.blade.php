@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        @if($errors->any())
            <div class="alert alert-danger shadow-sm">
                <strong>Waduh!</strong> {{ $errors->first() }}
            </div>
        @endif

        @if(isset($ai_class))
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center">
                    <h5 class="text-muted mb-3">Hasil Pemindaian</h5>
                    
                    <div class="mb-4">
                        <img src="{{ $image_url }}" alt="Scan Tanaman" class="img-fluid rounded shadow-sm" style="max-height: 350px; border: 5px solid #fff;">
                    </div>
                    
                    <div class="alert alert-success border-0 py-3">
                        <h4 class="alert-heading fw-bold">✅ Analisis Selesai!</h4>
                        <p class="mb-0 fs-5">
                            Sistem mendeteksi: <strong>{{ str_replace('_', ' ', $ai_class) }}</strong>
                        </p>
                        <small class="text-dark opacity-75">Tingkat Keyakinan: {{ $confidence }}%</small>
                    </div>
                </div>
            </div>

            @if($disease_data)
                <div class="card shadow-sm border-0 border-start border-success border-5 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 text-success fw-bold">Detail & Penanganan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="fw-bold text-muted small text-uppercase">Jenis Tanaman</label>
                            <p class="fs-5">{{ $disease_data->plant_type }}</p>
                        </div>
                        <hr class="opacity-25">
                        <div class="mb-3">
                            <label class="fw-bold text-muted small text-uppercase">Gejala</label>
                            <p>{{ $disease_data->description }}</p>
                        </div>
                        <hr class="opacity-25">
                        <div class="mb-0">
                            <label class="fw-bold text-muted small text-uppercase">Solusi Penanganan</label>
                            <div class="p-3 bg-light rounded border-start border-3 border-primary">
                                {{ $disease_data->solution }}
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning shadow-sm">
                    <i class="bi bi-exclamation-triangle"></i> 
                    Informasi detail untuk <strong>{{ $ai_class }}</strong> belum tersedia di database. 
                    Silakan hubungi Admin.
                </div>
            @endif
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white py-3">
                <h4 class="mb-0 h5">Cek Kesehatan Tanaman Baru</h4>
            </div>
            <div class="card-body p-4 text-center">
                <p class="text-muted">Ambil foto daun tanaman atau unggah dari galeri untuk mulai mendeteksi penyakit secara otomatis.</p>
                
                <form action="{{ route('scan.analyze') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="mb-4">
                        <input class="form-control form-control-lg" type="file" name="plant_image" id="plant_image" accept="image/*" required>
                        <div class="form-text mt-2">Format yang didukung: JPG, JPEG, PNG (Maks 2MB)</div>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm" id="btnSubmit">
                        <span id="btnText">Analisis Sekarang</span>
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
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sedang Menganalisis...';
    };
</script>
@endsection