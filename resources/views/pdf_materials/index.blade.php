@extends('layouts.app')

@section('title', 'PDF Materials')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>PDF Materials</h1>
    <a href="{{ route('pdf_materials.create') }}" class="btn btn-primary">Tambah PDF Material</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Course Offering</th>
            <th>File</th>
            <th>Uploaded At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pdfMaterials as $material)
        <tr>
            <td>{{ $material->id }}</td>
            <td>{{ $material->title ?: 'No title' }}</td>
            <td>{{ $material->courseOffering->course->title }}</td>
            <td><a href="{{ Storage::url($material->file_url) }}" target="_blank">Download</a></td>
            <td>{{ \Carbon\Carbon::parse($material->uploaded_at)->format('d M Y') }}</td>
            <td>
                <a href="{{ route('pdf_materials.show', $material) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('pdf_materials.edit', $material) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('pdf_materials.destroy', $material) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">No PDF materials found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
