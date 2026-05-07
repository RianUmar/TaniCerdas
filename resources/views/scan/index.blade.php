@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Deteksi Kesehatan Tanaman</h4>
            </div>
            <div class="card-body text-center">
                <p class="text-muted">Unggah foto daun tanaman Anda untuk dianalisis oleh sistem AI kami.</p>
                
                <form action="{{ route('scan.analyze') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <input class="form-control" type="file" name="plant_image" accept="image/png, image/jpeg" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Analisis Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection