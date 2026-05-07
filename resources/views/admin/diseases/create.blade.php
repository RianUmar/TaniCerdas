@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Tambah Data Penyakit Baru</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.diseases.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Nama Penyakit</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jenis Tanaman (Misal: Jagung, Padi)</label>
                        <input type="text" name="plant_type" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Gejala (Deskripsi)</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Solusi Penanganan</label>
                        <textarea name="solution" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection