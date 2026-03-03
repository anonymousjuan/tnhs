@extends('layouts.app')

@section('title', 'My Classes')

@section('content')
<div class="container mt-4">



    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" style="color:#6b1f1f;">My Classes</h3>

        <div>
            <a href="{{ route('classes.create') }}" 
               class="btn text-white px-4 me-2"
               style="background-color: #6b1f1f;">
                + Add New Class
            </a>

            <a href="{{ route('students.index') }}" 
               class="btn btn-outline-dark px-4">
                View Students Class
            </a>
        </div>
    </div>


    <!-- Classes List -->
    @foreach($classes as $grade => $groupedClasses)
    <div class="card mb-4 shadow-sm border-0 rounded-3">

        <div class="card-header text-white fw-semibold text-center"
             style="background-color: #6b1f1f;">
            Grade {{ $grade }}
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 text-center"
                       style="table-layout: fixed; width:100%;">
                    <thead style="background-color: #8b2c2c; color: #fff;">
                        <tr>
                            <th style="width:30%;">Section</th>
                            <th style="width:25%;">Number of Students</th>
                            <th style="width:45%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groupedClasses as $class)
                        <tr>
                            <td class="align-middle fw-semibold">
                                {{ $class->section }}
                            </td>

                            <td class="align-middle">
                                {{ $class->students()->count() }}
                            </td>

                            <td class="align-middle">
                                <a href="{{ route('attendance.index', $class->id) }}"
                                   class="btn btn-sm text-white me-2"
                                   style="background-color: #6b1f1f; min-width:110px;">
                                    Attendance
                                </a>

                                <a href="{{ route('students.create', ['class_id' => $class->id]) }}"
                                   class="btn btn-sm text-white"
                                   style="background-color: #8b2c2c; min-width:110px;">
                                    Add Student
                                </a>
                            </td>
                        </tr>
                        @endforeach

                        @if($groupedClasses->isEmpty())
                        <tr>
                            <td colspan="3" class="py-4 text-muted">
                                No sections available.
                            </td>
                        </tr>
                        @endif

                    </tbody>
                </table>
            </div>
        </div>

    </div>
    @endforeach

</div>
@endsection