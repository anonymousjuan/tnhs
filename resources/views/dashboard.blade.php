@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h3>Welcome, {{ auth()->user()->name }}!</h3>
<p>Your role: <strong>{{ auth()->user()->role }}</strong></p>

<!-- Summary Cards -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
            <h5>Students</h5>
            <p>{{ $totalStudents }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
            <h5>Parents</h5>
            <p>{{ $totalParents }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
            <h5>Classes</h5>
            <p>{{ $totalClasses }}</p>
        </div>
    </div>
</div>

<!-- Student List Header -->
<div class="mt-5 d-flex justify-content-between align-items-center">
    <h4>Student List</h4>
    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'teacher')
        <a href="{{ route('students.create') }}" class="btn btn-success">Add Student</a>
    @endif
</div>

<!-- Student Table -->
<table class="table table-bordered mt-2">
    <thead class="table-primary">
        <tr>
            <th>#</th>
            <th>Student Number</th>
            <th>Full Name</th>
            <th>Class</th>
            <th>Parent Name</th>
            <th>Parent Email</th>
            <th>Parent Contact</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->student_number }}</td>
                <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
                <td>
                    @if($student->class)
                        {{ $student->class->grade_level }} - {{ $student->class->section }}
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $student->parent->name ?? 'N/A' }}</td>
                <td>{{ $student->parent->email ?? 'N/A' }}</td>
                <td>{{ $student->parent->contact_number ?? 'N/A' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">No students found.</td>
            </tr>
        @endforelse
    </tbody>
</table>



@endsection