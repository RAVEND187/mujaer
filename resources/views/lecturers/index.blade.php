@extends('layouts.app')

@section('title', 'Lecturers')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Lecturers</h1>
    <a href="{{ route('lecturers.create') }}" class="btn btn-primary">Tambah Lecturer</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($lecturers as $lecturer)
        <tr>
            <td>{{ $lecturer->id }}</td>
            <td>{{ $lecturer->name }}</td>
            <td>{{ $lecturer->email }}</td>
            <td>
                <a href="{{ route('lecturers.show', $lecturer) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('lecturers.edit', $lecturer) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('lecturers.destroy', $lecturer) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No lecturers found.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
