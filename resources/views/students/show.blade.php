@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3" style="color: #800000;">Student Details</h3>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</h5>
            <p><strong>Student Number:</strong> {{ $student->student_number }}</p>
            <p><strong>Class:</strong> Grade {{ $student->class->grade_level }} - {{ $student->class->section }}</p>

            <h5 class="mt-3" style="color: #800000;">Parent Information</h5>
            <p><strong>Name:</strong> {{ $student->parent->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $student->parent->email ?? 'N/A' }}</p>
            <p><strong>Contact:</strong> {{ $student->parent->contact_number ?? 'N/A' }}</p>

            <a href="{{ route('students.class', $student->class_id) }}" class="btn btn-secondary">Back to Class Students</a>
        </div>
    </div>
</div>
@endsection