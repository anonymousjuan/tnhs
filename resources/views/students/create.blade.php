@extends('layouts.app')

@section('content')

<h3>Add Student</h3>

<form method="POST" action="{{ route('students.store') }}">
    @csrf

    <div class="mb-3">
        <label>Student Number</label>
        <input type="text" name="student_number" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>First Name</label>
        <input type="text" name="first_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Middle Name</label>
        <input type="text" name="middle_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Last Name</label>
        <input type="text" name="last_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Class</label>
        <select name="class_id" class="form-control" required>
            <option value="">Select Class</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}">{{ $class->grade_level }} - {{ $class->section }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Parent Name</label>
        <input type="text" name="parent_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Parent Email</label>
        <input type="email" name="parent_email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Parent Contact</label>
        <input type="text" name="parent_contact_number" class="form-control" required>
    </div>

    <button class="btn btn-primary">Save Student</button>
</form>

@endsection