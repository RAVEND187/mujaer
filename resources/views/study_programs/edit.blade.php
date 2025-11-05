@extends('layouts.app')

@section('title', 'Edit Study Program')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">Edit Study Program: {{ $studyProgram->name }}</h3>
            </div>
            <form action="{{ route('study_programs.update', $studyProgram) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Study Program <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $studyProgram->name) }}" required placeholder="Masukkan nama study program">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="code" class="form-label">Kode Study Program <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $studyProgram->code) }}" required placeholder="Masukkan kode study program" style="text-transform: uppercase;">
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                        <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                            <option value="">Pilih Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id', $studyProgram->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }} ({{ $department->code }})
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="degree_level" class="form-label">Tingkat Pendidikan</label>
                        <select class="form-select @error('degree_level') is-invalid @enderror" id="degree_level" name="degree_level">
                            <option value="">Pilih Tingkat Pendidikan</option>
                            <option value="Bachelor" {{ old('degree_level', $studyProgram->degree_level) == 'Bachelor' ? 'selected' : '' }}>Sarjana (Bachelor)</option>
                            <option value="Master" {{ old('degree_level', $studyProgram->degree_level) == 'Master' ? 'selected' : '' }}>Magister (Master)</option>
                            <option value="Doctorate" {{ old('degree_level', $studyProgram->degree_level) == 'Doctorate' ? 'selected' : '' }}>Doktor (Doctorate)</option>
                        </select>
                        @error('degree_level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Masukkan deskripsi study program (opsional)">{{ old('description', $studyProgram->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Study Program
                    </button>
                    <a href="{{ route('study_programs.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
