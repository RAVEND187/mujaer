@extends('layouts.app')

@section('title', 'Detail Department')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Detail Department: {{ $department->name }}</h3>
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Department</label>
                            <p class="form-control-plaintext">{{ $department->name }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kode Department</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-primary fs-6">{{ $department->code }}</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <p class="form-control-plaintext">{{ $department->description ?: 'Tidak ada deskripsi' }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dibuat Pada</label>
                            <p class="form-control-plaintext">{{ $department->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Diupdate Pada</label>
                            <p class="form-control-plaintext">{{ $department->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('departments.edit', $department) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Department
                </a>
                <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline float-end">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus department ini?')">
                        <i class="fas fa-trash"></i> Hapus Department
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
