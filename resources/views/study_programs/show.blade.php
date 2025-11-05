@extends('layouts.app')

@section('title', 'Detail Study Program')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Detail Study Program: {{ $studyProgram->name }}</h3>
                <a href="{{ route('study_programs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Study Program</label>
                            <p class="form-control-plaintext">{{ $studyProgram->name }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kode Study Program</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-primary fs-6">{{ $studyProgram->code }}</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Department</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info">{{ $studyProgram->department->name ?? 'N/A' }}</span>
                                @if($studyProgram->department)
                                    <small class="text-muted">({{ $studyProgram->department->code }})</small>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tingkat Pendidikan</label>
                            <p class="form-control-plaintext">
                                @if($studyProgram->degree_level == 'Bachelor')
                                    <span class="badge bg-success">Sarjana</span>
                                @elseif($studyProgram->degree_level == 'Master')
                                    <span class="badge bg-warning">Magister</span>
                                @elseif($studyProgram->degree_level == 'Doctorate')
                                    <span class="badge bg-danger">Doktor</span>
                                @else
                                    <span class="badge bg-secondary">{{ $studyProgram->degree_level ?: 'Tidak ditentukan' }}</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi</label>
                            <p class="form-control-plaintext">{{ $studyProgram->description ?: 'Tidak ada deskripsi' }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dibuat Pada</label>
                            <p class="form-control-plaintext">{{ $studyProgram->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Diupdate Pada</label>
                            <p class="form-control-plaintext">{{ $studyProgram->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('study_programs.edit', $studyProgram) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Study Program
                </a>
                <form action="{{ route('study_programs.destroy', $studyProgram) }}" method="POST" class="d-inline float-end">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus study program ini?')">
                        <i class="fas fa-trash"></i> Hapus Study Program
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
