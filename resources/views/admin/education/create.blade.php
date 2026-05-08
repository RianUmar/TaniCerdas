@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Artikel Edukasi</h5>
                <a href="{{ route('admin.education.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form action="{{ route('admin.education.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Artikel</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Contoh: Pemupukan, Hama, Irigasi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ringkasan</label>
                        <textarea name="summary" class="form-control" rows="2" required>{{ old('summary') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Isi Artikel</label>
                        <textarea name="content" class="form-control" rows="10" required>{{ old('content') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-save me-2"></i>Simpan Artikel</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
