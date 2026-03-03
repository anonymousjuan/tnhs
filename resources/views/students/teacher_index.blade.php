@extends('layouts.app')

@section('title', 'My Students by Class')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4 text-center" style="color:#6b1f1f;">My Students by Class</h3>

    <div class="row g-4">
        @forelse($classStudentCounts as $data)
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body text-center d-flex flex-column justify-content-center" 
                         style="background-color: #f4f0f0;">

                        <h5 class="card-title mb-3" 
                            style="color:#6b1f1f; font-weight:600;">
                            Grade {{ $data['class']->grade_level }} - {{ $data['class']->section }}
                        </h5>

                        <p class="card-text fs-5 text-dark mb-3">
                            {{ $data['student_count'] }} 
                            Student{{ $data['student_count'] != 1 ? 's' : '' }}
                        </p>

                        <a href="{{ route('students.class', $data['class']->id) }}" 
                           class="btn btn-outline-dark btn-sm mt-auto">
                           View Students
                        </a>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning">
                    No classes created yet.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection