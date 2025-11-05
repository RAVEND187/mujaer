@extends('adminlte::page')

@section('title', 'Student Details')

@section('content_header')
    <h1>Student Details</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $student->name }}</h3>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary float-right">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <td>{{ $student->name }}</td>
                        </tr>
                        <tr>
                            <th>Student ID</th>
                            <td>{{ $student->student_id }}</td>
                        </tr>
                        <tr>
                            <th>Study Program</th>
                            <td>{{ $student->studyProgram->name ?? 'N/A' }} ({{ $student->studyProgram->degree_level ?? '' }})</td>
                        </tr>
                        <tr>
                            <th>Current Semester</th>
                            <td>{{ $student->current_semester }}</td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $student->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
