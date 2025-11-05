@extends('layouts.app')

@section('title', 'Edit PDF Material')

@section('content')
<h1>Edit PDF Material</h1>

<form action="{{ route('pdf_materials.update', $pdfMaterial) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="offering_id" class="form-label">Course Offering</label>
        <select class="form-control" id="offering_id" name="offering_id" required>
            <option value="">Select Course Offering</option>
            @foreach($courseOfferings as $offering)
                <option value="{{ $offering->id }}" {{ $pdfMaterial->offering_id == $offering->id ? 'selected' : '' }}>{{ $offering->course->title }} - {{ $offering->semester }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ $pdfMaterial->title }}">
    </div>
    <div class="mb-3">
        <label for="file" class="form-label">PDF File (Leave empty to keep current file)</label>
        <input type="file" class="form-control" id="file" name="file" accept=".pdf">
        @if($pdfMaterial->file_url)
            <small class="form-text text-muted">Current file: <a href="{{ Storage::url($pdfMaterial->file_url) }}" target="_blank">{{ basename($pdfMaterial->file_url) }}</a></small>
        @endif
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('pdf_materials.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
