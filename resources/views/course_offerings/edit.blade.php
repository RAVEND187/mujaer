@extends('layouts.app')

@section('title', 'Edit Course Offering')

@section('content')
<h1>Edit Course Offering</h1>

<form action="{{ route('course_offerings.update', $courseOffering) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="course_id" class="form-label">Course</label>
        <select class="form-control" id="course_id" name="course_id" required>
            <option value="">Select Course</option>
            @foreach($courses as $course)
                <option value="{{ $course->id }}" {{ $courseOffering->course_id == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="semester" class="form-label">Semester</label>
        <input type="text" class="form-control" id="semester" name="semester" value="{{ $courseOffering->semester }}" required>
    </div>
    <div class="mb-3">
        <label for="class_code" class="form-label">Class Code</label>
        <input type="text" class="form-control" id="class_code" name="class_code" value="{{ $courseOffering->class_code }}" required>
    </div>
    <div class="mb-3">
        <label for="lecturer_id" class="form-label">Lecturer</label>
        <select class="form-control" id="lecturer_id" name="lecturer_id">
            <option value="">Select Lecturer (Optional)</option>
            @foreach($lecturers as $lecturer)
                <option value="{{ $lecturer->id }}" {{ $courseOffering->lecturer_id == $lecturer->id ? 'selected' : '' }}>{{ $lecturer->name }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('course_offerings.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
