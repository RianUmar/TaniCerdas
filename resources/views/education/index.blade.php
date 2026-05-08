@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="fw-bold text-success mb-1"><i class="bi bi-book me-2"></i>Pusat Edukasi Pertanian</h2>
        <p class="text-muted">Panduan dan informasi seputar pertanian untuk meningkatkan hasil panen Anda.</p>
    </div>
</div>

{{-- Filter Kategori --}}
<div class="mb-4 d-flex flex-wrap gap-2">
    <a href="{{ route('education.index') }}" class="btn btn-sm {{ !request('category') ? 'btn-success' : 'btn-outline-success' }}">Semua</a>
    @foreach($categories as $cat)
        <a href="{{ route('education.index', ['category' => $cat]) }}" class="btn btn-sm {{ request('category') == $cat ? 'btn-success' : 'btn-outline-success' }}">{{ $cat }}</a>
    @endforeach
</div>

@if($articles->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-journal-x fs-1 text-muted"></i>
        <p class="text-muted mt-3">Belum ada artikel edukasi tersedia.</p>
    </div>
@else
<div class="row g-4">
    @foreach($articles as $article)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm" style="border-radius:12px;transition:transform .2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="card-body p-4">
                <span class="badge bg-success bg-opacity-10 text-success mb-2">{{ $article->category }}</span>
                <h5 class="fw-bold mb-2">{{ $article->title }}</h5>
                <p class="text-muted small mb-3">{{ Str::limit($article->summary, 100) }}</p>
            </div>
            <div class="card-footer bg-transparent border-0 px-4 pb-4">
                <a href="{{ route('education.show', $article) }}" class="btn btn-success btn-sm w-100">
                    Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection
