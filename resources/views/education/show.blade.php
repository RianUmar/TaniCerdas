@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ route('education.index') }}" class="btn btn-sm btn-outline-secondary mb-4">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Edukasi
        </a>
        <div class="card shadow-sm" style="border-radius:14px;">
            <div class="card-body p-4 p-md-5">
                <span class="badge bg-success bg-opacity-10 text-success mb-3">{{ $article->category }}</span>
                <h1 class="fw-bold mb-3" style="font-size:1.8rem;color:#1a3a2a;">{{ $article->title }}</h1>
                <p class="text-muted border-start border-success border-3 ps-3 mb-4">{{ $article->summary }}</p>
                <hr>
                <div class="article-content mt-4" style="line-height:1.8;color:#333;">
                    {!! nl2br(e($article->content)) !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
