@extends('layouts.app')

@section('title', 'Study Programs')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Study Programs</h3>
                <a href="{{ route('study_programs.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Study Program
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama Program</th>
                                <th>Kode</th>
                                <th>Department</th>
                                <th>Tingkat</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studyPrograms as $program)
                                <tr>
                                    <td>{{ $program->name }}</td>
                                    <td><span class="badge bg-secondary">{{ $program->code }}</span></td>
                                    <td>
                                        <span class="badge bg-info">{{ $program->department->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if($program->degree_level == 'Bachelor')
                                            <span class="badge bg-success">Sarjana</span>
                                        @elseif($program->degree_level == 'Master')
                                            <span class="badge bg-warning">Magister</span>
                                        @elseif($program->degree_level == 'Doctorate')
                                            <span class="badge bg-danger">Doktor</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $program->degree_level }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $program->description ?: '-' }}</td>
                                    <td>
                                        <a href="{{ route('study_programs.show', $program) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                        <a href="{{ route('study_programs.edit', $program) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('study_programs.destroy', $program) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus study program ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada study program yang terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center">
                    {{ $studyPrograms->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
