@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between">
                <h4 class="mb-0">Edit Data Penyakit</h4>
                <a href="{{ route('admin.diseases.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.diseases.update', $disease->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label>Nama Penyakit (Harus sesuai Output AI)</label>
                        <input type="text" name="name" class="form-control" value="{{ $disease->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Jenis Tanaman</label>
                        <input type="text" name="plant_type" class="form-control" value="{{ $disease->plant_type }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Gejala</label>
                        <textarea name="description" class="form-control" rows="3" required>{{ $disease->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label>Solusi Penanganan</label>
                        <textarea name="solution" class="form-control" rows="3" required>{{ $disease->solution }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Perbarui Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection