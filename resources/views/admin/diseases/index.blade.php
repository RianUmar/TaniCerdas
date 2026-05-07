@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Katalog Penyakit Tanaman</h2>
    <a href="{{ route('admin.diseases.create') }}" class="btn btn-primary">Tambah Data</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Penyakit</th>
                    <th>Jenis Tanaman</th>
                    <th>Gejala</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($diseases as $index => $disease)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $disease->name }}</td>
                    <td>{{ $disease->plant_type }}</td>
                    <td>{{ Str::limit($disease->description, 50) }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.diseases.edit', $disease->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.diseases.destroy', $disease->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                
                @if($diseases->isEmpty())
                <tr>
                    <td colspan="5" class="text-center">Belum ada data penyakit.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection