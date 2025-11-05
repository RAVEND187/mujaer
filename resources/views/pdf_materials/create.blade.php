@extends('layouts.app')

@section('title', 'Create PDF Material')

@section('content')
<h1>Create PDF Material</h1>

<form action="{{ route('pdf_materials.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="offering_id" class="form-label">Course Offering</label>
        <select class="form-control" id="offering_id" name="offering_id" required>
            <option value="">Select Course Offering</option>
            @foreach($courseOfferings as $offering)
                <option value="{{ $offering->id }}">{{ $offering->course->title }} - {{ $offering->semester }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title">
    </div>
    <div class="mb-3">
        <label for="file" class="form-label">PDF File</label>
        <input type="file" class="form-control" id="file" name="file" accept=".pdf" required>
    </div>
    <button type="submit" class="btn btn-primary">Upload</button>
    <a href="{{ route('pdf_materials.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
