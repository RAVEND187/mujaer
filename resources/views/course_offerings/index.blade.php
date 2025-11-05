@extends('layouts.app')

@section('title', 'Course Offerings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Course Offerings</h1>
    <a href="{{ route('course_offerings.create') }}" class="btn btn-primary">Tambah Course Offering</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Course</th>
            <th>Semester</th>
            <th>Class Code</th>
            <th>Lecturer</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($courseOfferings as $offering)
        <tr>
            <td>{{ $offering->id }}</td>
            <td>{{ $offering->course->title }}</td>
            <td>{{ $offering->semester }}</td>
            <td>{{ $offering->class_code }}</td>
            <td>{{ $offering->lecturer ? $offering->lecturer->name : 'Not assigned' }}</td>
            <td>
                <a href="{{ route('course_offerings.show', $offering) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('course_offerings.edit', $offering) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('course_offerings.destroy', $offering) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">No course offerings found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
