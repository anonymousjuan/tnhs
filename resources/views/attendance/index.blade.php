@extends('layouts.app')

@section('content')
<div class="container my-4">

    <h2 class="mb-4 text-center" style="color: #800000;">Attendance Dashboard</h2>

   

    {{-- Mark Attendance Table --}}
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header text-white" style="background-color: #800000;">
            <h5 class="mb-0">Mark Attendance</h5>
        </div>
        <div class="card-body p-0 table-responsive" style="max-height: 400px; overflow-y: auto;">
            <table class="table table-hover table-bordered mb-0">
                <thead class="text-center text-white" style="background-color: #800000; position: sticky; top: 0; z-index: 5;">
                    <tr>
                        <th>Student #</th>
                        <th>Full Name</th>
                        <th>Class</th>
                        <th>Parent Name</th>
                        <th>Parent Email</th>
                        <th>Contact</th>
                        <th>Mark</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td class="text-center">{{ $student->student_number }}</td>
                        <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
                        <td class="text-center">{{ $student->class?->grade_level ?? '' }} - {{ $student->class?->section ?? '' }}</td>
                        <td>{{ $student->parent?->name ?? 'N/A' }}</td>
                        <td>{{ $student->parent?->email ?? 'N/A' }}</td>
                        <td>{{ $student->parent?->contact_number ?? 'N/A' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <form action="{{ route('attendance.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <input type="hidden" name="status" value="present">
                                    <button class="btn btn-sm text-white" style="background-color: #800000;">Present</button>
                                </form>
                                <form action="{{ route('attendance.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <input type="hidden" name="status" value="absent">
                                    <button class="btn btn-sm text-white" style="background-color: #800000;">Absent</button>
                                </form>
                                <form action="{{ route('attendance.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                    <input type="hidden" name="status" value="late">
                                    <button class="btn btn-sm text-dark" style="background-color: #FFC107;">Late</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Today's Attendance --}}
    <div class="card shadow-sm border-0">
        <div class="card-header text-white" style="background-color: #800000;">
            <h5 class="mb-0">Today's Attendance ({{ now()->format('M d, Y') }})</h5>
        </div>
        <div class="card-body p-0 table-responsive" style="max-height: 400px; overflow-y: auto;">
            <table class="table table-hover table-bordered mb-0">
                <thead class="text-center text-white" style="background-color: #800000; position: sticky; top: 0; z-index: 5;">
                    <tr>
                        <th>Student #</th>
                        <th>Full Name</th>
                        <th>Class</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr class="text-center">
                        <td>{{ $student->student_number }}</td>
                        <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
                        <td>{{ $student->class?->grade_level ?? '' }} - {{ $student->class?->section ?? '' }}</td>
                        <td>
                            @php $status = $attendances[$student->id]->status ?? null; @endphp
                            @if($status)
                                <span class="badge 
                                    @if($status=='present') bg-success
                                    @elseif($status=='absent') bg-danger
                                    @elseif($status=='late') bg-warning text-dark
                                    @endif">
                                    {{ strtoupper($status) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Optional custom CSS --}}
<style>
    .card-header {
        font-weight: bold;
    }
    .position-sticky {
        z-index: 5;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(128,0,0,0.1);
    }
</style>
@endsection