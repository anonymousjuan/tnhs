@extends('layouts.app')

{{-- Compute month from date --}}
@php
    $carbonDate = \Carbon\Carbon::parse($date);
    $monthName = $carbonDate->format('F'); // e.g., March
@endphp

@section('title', "Attendance Report - $monthName {$carbonDate->year}")

@section('content')
<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-3 col-lg-2 bg-light border-end p-3 d-flex flex-column" style="height: 100vh;">
        <h5 class="mb-3">Filter by Class</h5>

        <div class="flex-grow-1 overflow-auto">
            <ul class="list-group mb-4">
                <li class="list-group-item {{ !$classId ? 'active' : '' }}">
                    <a href="{{ route('reports.daily', $date) }}"
                       class="text-decoration-none {{ !$classId ? 'text-white' : '' }}">
                        All Classes
                    </a>
                </li>

                @foreach($classes as $class)
                    <li class="list-group-item {{ $classId == $class->id ? 'active' : '' }}">
                        <a href="{{ route('reports.daily', $date) }}?class_id={{ $class->id }}"
                           class="text-decoration-none {{ $classId == $class->id ? 'text-white' : '' }}">
                            Grade {{ $class->grade_level }} - {{ $class->section }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Monthly / Daily toggle --}}
        <div class="mb-3">
            <a href="{{ route('reports.monthly', $monthName) }}{{ $classId ? '?class_id='.$classId : '' }}"
               class="btn btn-primary btn-sm w-100 mb-1">📊 Monthly</a>
            <a href="{{ route('reports.daily', $date) }}{{ $classId ? '?class_id='.$classId : '' }}"
               class="btn btn-success btn-sm w-100">📅 Daily</a>
        </div>

        {{-- Back to Dashboard --}}
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm mt-auto w-100">&larr; Back to Dashboard</a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-9 col-lg-10 p-4">

        {{-- Day Buttons for the month --}}
        @php
            $daysInMonth = $carbonDate->daysInMonth;
            $year = $carbonDate->year;
            $month = $carbonDate->month;
        @endphp

        <div class="mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <strong>Select Date:</strong>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        @for($day = 1; $day <= $daysInMonth; $day++)
                            @php
                                $fullDate = \Carbon\Carbon::create($year, $month, $day)->toDateString();
                            @endphp

                            <a href="{{ route('reports.daily', $fullDate) }}{{ $classId ? '?class_id='.$classId : '' }}"
                               class="btn btn-sm {{ $date == $fullDate ? 'btn-success' : 'btn-outline-primary' }}">
                                {{ $day }}
                            </a>
                        @endfor
                    </div>
                </div>
            </div>
        </div>

    {{-- Page Title --}}
<h3>Attendance Report - {{ $carbonDate->format('l, F d, Y') }}</h3>

{{-- Attendance Table Card --}}
<div class="card shadow mt-3">
    <div class="card-body">

        {{-- Search Box --}}
        <div class="mb-3">
            <input type="text" id="studentSearch" class="form-control" placeholder="Search Student...">
        </div>

        {{-- Scrollable Table --}}
        <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
            <table class="table table-bordered mt-2" id="attendanceTable">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Student</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr class="text-center">
                            <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
                            <td>
                                @if(isset($attendances[$student->id]))
                                    <span class="badge 
                                        @if($attendances[$student->id]->status == 'present') bg-success
                                        @elseif($attendances[$student->id]->status == 'absent') bg-danger
                                        @elseif($attendances[$student->id]->status == 'late') bg-warning text-dark
                                        @endif">
                                        {{ strtoupper($attendances[$student->id]->status) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Search Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('studentSearch');
        const table = document.getElementById('attendanceTable');
        const rows = table.getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function () {
            const filter = searchInput.value.toLowerCase();

            for (let i = 1; i < rows.length; i++) { // skip header row
                const studentCell = rows[i].getElementsByTagName('td')[0];
                if (studentCell) {
                    const text = studentCell.textContent || studentCell.innerText;
                    rows[i].style.display = text.toLowerCase().includes(filter) ? '' : 'none';
                }
            }
        });
    });
</script>

</div>
</div>
@endsection