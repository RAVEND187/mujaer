@extends('layouts.app')

@section('title', 'PDF Material Details')

@section('content')
<h1>PDF Material Details</h1>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $pdfMaterial->title ?: 'No title' }}</h5>
        <p class="card-text"><strong>Course Offering:</strong> {{ $pdfMaterial->courseOffering->course->title }}</p>
        <p class="card-text"><strong>File:</strong> <a href="{{ Storage::url($pdfMaterial->file_url) }}" target="_blank">Download PDF</a></p>
        <p class="card-text"><strong>Uploaded At:</strong> {{ $pdfMaterial->uploaded_at->format('d M Y m:i') }}</p>
    </div>
</div>

<a href="{{ route('pdf_materials.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
