@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0"><i class="bi bi-bug me-2 text-success"></i>Kelola Penyakit Tanaman</h2>
    <a href="{{ route('admin.diseases.create') }}" class="btn btn-success"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama Penyakit</th>
                    <th>Jenis Tanaman</th>
                    <th>Gejala</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($diseases as $index => $disease)
                <tr>
                    <td class="ps-4">{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $disease->name }}</td>
                    <td><span class="badge bg-success bg-opacity-10 text-success">{{ $disease->plant_type }}</span></td>
                    <td class="text-muted small">{{ Str::limit($disease->description, 60) }}</td>
                    <td class="text-center">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('admin.diseases.edit', $disease->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.diseases.destroy', $disease->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data penyakit.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
