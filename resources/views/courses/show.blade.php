@extends('layouts.app')

@section('title', 'Detail Course')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Detail Course: {{ $course->title }}</h3>
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Mata Kuliah</label>
                            <p class="form-control-plaintext">{{ $course->title }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kode Mata Kuliah</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-primary fs-6">{{ $course->code }}</span>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Study Program</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info">{{ $course->studyProgram->name ?? 'N/A' }}</span>
                                @if($course->studyProgram)
                                    <small class="text-muted">({{ $course->studyProgram->code }})</small>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dibuat Pada</label>
                            <p class="form-control-plaintext">{{ $course->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Diupdate Pada</label>
                            <p class="form-control-plaintext">{{ $course->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Course
                </a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline float-end">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus course ini?')">
                        <i class="fas fa-trash"></i> Hapus Course
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
