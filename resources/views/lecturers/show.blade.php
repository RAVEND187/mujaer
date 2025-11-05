@extends('layouts.app')

@section('title', 'Lecturer Details')

@section('content')
<h1>Lecturer Details</h1>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $lecturer->name }}</h5>
        <p class="card-text"><strong>Email:</strong> {{ $lecturer->email }}</p>
        <p class="card-text"><strong>Created At:</strong> {{ $lecturer->created_at->format('d M Y') }}</p>
    </div>
</div>

<a href="{{ route('lecturers.index') }}" class="btn btn-secondary mt-3">Back to List</a>
@endsection
