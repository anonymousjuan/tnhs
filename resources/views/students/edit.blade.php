@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="container my-4">
    <h3 class="mb-4 text-center" style="color: #800000;">Edit Student</h3>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('students.update', $student->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Student Number --}}
                        <div class="mb-3">
                            <label for="student_number" class="form-label">Student Number</label>
                            <input type="text" class="form-control" id="student_number" name="student_number" 
                                   value="{{ old('student_number', $student->student_number) }}" required>
                        </div>

                        {{-- First Name --}}
                        <div class="mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                   value="{{ old('first_name', $student->first_name) }}" required>
                        </div>

                        {{-- Middle Name --}}
                        <div class="mb-3">
                            <label for="middle_name" class="form-label">Middle Name</label>
                            <input type="text" class="form-control" id="middle_name" name="middle_name" 
                                   value="{{ old('middle_name', $student->middle_name) }}">
                        </div>

                        {{-- Last Name --}}
                        <div class="mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="{{ old('last_name', $student->last_name) }}" required>
                        </div>

                        {{-- Class --}}
                        <div class="mb-3">
                            <label for="class_id" class="form-label">Class</label>
                            <select class="form-select" id="class_id" name="class_id" required>
                                @foreach ($classes as $class)
                                    <option value="{{ $class->id }}" 
                                        {{ $class->id == old('class_id', $student->class_id) ? 'selected' : '' }}>
                                        Grade {{ $class->grade_level }} - {{ $class->section }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <hr>

                        {{-- Parent Info --}}
                        <h5 class="mb-3">Parent Information</h5>

                        <div class="mb-3">
                            <label for="parent_name" class="form-label">Parent Name</label>
                            <input type="text" class="form-control" id="parent_name" name="parent_name" 
                                   value="{{ old('parent_name', $student->parent?->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="parent_email" class="form-label">Parent Email</label>
                            <input type="email" class="form-control" id="parent_email" name="parent_email" 
                                   value="{{ old('parent_email', $student->parent?->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="parent_contact_number" class="form-label">Parent Contact Number</label>
                            <input type="text" class="form-control" id="parent_contact_number" name="parent_contact_number" 
                                   value="{{ old('parent_contact_number', $student->parent?->contact_number) }}" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn" style="background-color: #800000; color: #fff;">
        Update Student
    </button>
</div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection