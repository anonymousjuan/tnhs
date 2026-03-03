@extends('layouts.app')

@section('title', 'Students in Class')

@section('content')
<div class="container mt-4">
    <h3 class="mb-3" style="color: #800000;">Grade {{ $class->grade_level }} - {{ $class->section }} Students</h3>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    <table class="table table-bordered table-hover">
        <thead style="background-color:#800000; color:#fff;" class="text-center">
            <tr>
                <th>Student #</th>
                <th>Name</th>
                <th>Parent Name</th>
                <th>Parent Email</th>
                <th>Parent Contact</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr class="text-center">
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
                    <td>{{ $student->parent->name ?? 'N/A' }}</td>
                    <td>{{ $student->parent->email ?? 'N/A' }}</td>
                    <td>{{ $student->parent->contact_number ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-light">View</a>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No students yet in this class.</td>
                    
                </tr>
                
            @endforelse
        </tbody>
    </table>
</div>
@endsection