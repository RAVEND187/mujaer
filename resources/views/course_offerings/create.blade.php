@extends('layouts.app')

@section('title', 'Create Course Offering')

@section('content')
<h1>Create Course Offering</h1>

<form action="{{ route('course_offerings.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="course_id" class="form-label">Course</label>
        <select class="form-control" id="course_id" name="course_id" required>
            <option value="">Select Course</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}">{{ $course->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="semester" class="form-label">Semester</label>
        <input type="text" class="form-control" id="semester" name="semester" required>
    </div>
    <div class="mb-3">
        <label for="class_code" class="form-label">Class Code</label>
        <input type="text" class="form-control" id="class_code" name="class_code" required>
    </div>
    <div class="mb-3">
        <label for="lecturer_id" class="form-label">Lecturer</label>
        <select class="form-control" id="lecturer_id" name="lecturer_id">
            <option value="">Select Lecturer (Optional)</option>
            @foreach($lecturers as $lecturer)
                <option value="{{ $lecturer->id }}">{{ $lecturer->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Create</button>
    <a href="{{ route('course_offerings.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
