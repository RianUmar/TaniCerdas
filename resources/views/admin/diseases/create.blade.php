@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-success"></i>Tambah Data Penyakit</h5>
                <a href="{{ route('admin.diseases.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form action="{{ route('admin.diseases.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Penyakit <small class="text-muted fw-normal">(harus sesuai output AI)</small></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Tanaman</label>
                        <input type="text" name="plant_type" class="form-control" value="{{ old('plant_type') }}" placeholder="Contoh: Padi, Jagung, Tomat" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gejala</label>
                        <textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Solusi Penanganan</label>
                        <textarea name="solution" class="form-control" rows="3" required>{{ old('solution') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-save me-2"></i>Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
