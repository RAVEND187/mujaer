@extends('layouts.app')

@section('title', 'Course Offering Details')

@section('content')
<h1>Course Offering Details</h1>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $courseOffering->course->title }}</h5>
        <p class="card-text"><strong>Semester:</strong> {{ $courseOffering->semester }}</p>
        <p class="card-text"><strong>Class Code:</strong> {{ $courseOffering->class_code }}</p>
        <p class="card-text"><strong>Lecturer:</strong> {{ $courseOffering->lecturer ? $courseOffering->lecturer->name : 'Not assigned' }}</p>
        <p class="card-text"><strong>Created At:</strong> {{ $courseOffering->created_at->format('d M Y') }}</p>
    </div>
</div>

<a href="{{ route('course_offerings.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
