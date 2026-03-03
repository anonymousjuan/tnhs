@extends('layouts.app')

@section('title', 'Students List')

@section('content')
<div class="container-fluid mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color:#6b1f1f;">Students List</h3>
        <a href="{{ route('students.create') }}" 
           class="btn text-white px-4"
           style="background-color:#6b1f1f;">
            + Add Student
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Card -->
    <div class="card shadow border-0 rounded-3">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead style="background-color:#6b1f1f; color:white;">
                        <tr class="text-center">
                            <th>Student Name</th>
                            <th>Class</th>
                            <th>Parent Name</th>
                            <th>Parent Email</th>
                            <th>Parent Contact</th>
                            <th width="20%">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                        <tr class="text-center align-middle">

                            <!-- Student Name -->
                            <td class="fw-semibold">
                                {{ $student->first_name }}
                                {{ $student->middle_name }}
                                {{ $student->last_name }}
                            </td>

                            <!-- Class -->
                            <td>
                                {{ $student->class->grade ?? '' }}
                                {{ $student->class->section ?? 'N/A' }}
                            </td>

                            <!-- Parent Info -->
                            <td>{{ $student->parent->name ?? 'N/A' }}</td>
                            <td>{{ $student->parent->email ?? 'N/A' }}</td>
                            <td>{{ $student->parent->contact_number ?? 'N/A' }}</td>

                            <!-- Actions -->
                            <td>
                                <a href="{{ route('students.show', $student->id) }}"
                                   class="btn btn-sm btn-outline-dark mb-1">
                                    View
                                </a>

                                <a href="{{ route('students.edit', $student->id) }}"
                                   class="btn btn-sm text-white mb-1"
                                   style="background-color:#8b2c2c;">
                                    Edit
                                </a>

                                <form action="{{ route('students.destroy', $student->id) }}"
                                      method="POST"
                                      style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger mb-1"
                                            onclick="return confirm('Are you sure you want to delete this student?')">
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No students found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection