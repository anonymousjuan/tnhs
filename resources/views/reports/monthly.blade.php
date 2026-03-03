@extends('layouts.app')

@section('title', "Attendance Report - $month $year")

@section('content')
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 bg-light border-end p-3 d-flex flex-column" style="height: 100vh;">
            <h3 class="mb-3" style="color:#800000;">MY CLASS</h3>

            <div class="flex-grow-1 overflow-auto">
                <ul class="list-group mb-4">
                    
                    @foreach($classes as $class)
    <li class="list-group-item {{ $classId == $class->id ? 'active' : '' }}">
        <a href="{{ route('reports.monthly', $month) }}?class_id={{ $class->id }}"
           class="text-decoration-none {{ $classId == $class->id ? 'text-white' : '' }}"
           style="color: #800000;">
            Grade {{ $class->grade_level }} - {{ $class->section }}
        </a>
    </li>
@endforeach
                </ul>
            </div>

            {{-- Monthly / Daily toggle --}}
            <div class="mb-3">
                <a href="{{ route('reports.monthly', $month) }}{{ $classId ? '?class_id='.$classId : '' }}"
                   class="btn btn-sm w-100 mb-1 text-white" style="background-color:#800000;">📊 Monthly</a>
                <a href="{{ route('reports.daily', \Carbon\Carbon::today()->toDateString()) }}{{ $classId ? '?class_id='.$classId : '' }}"
                   class="btn btn-sm w-100 text-white" style="background-color:#a52a2a;">📅 Daily</a>
            </div>

            {{-- Back to Dashboard --}}
            <a href="{{ route('dashboard') }}" class="btn btn-sm mt-auto w-100 text-white" style="background-color:#800000;">
                &larr; Back to Dashboard
            </a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0" style="color:#800000;">Attendance Report - {{ $month }} {{ $year }}</h3>
            </div>

            <div class="card shadow">
                <div class="card-body">

                    {{-- Search Box --}}
                    <div class="mb-3">
                        <input type="text" id="monthlySearch" class="form-control" placeholder="Search Student...">
                    </div>

                    {{-- Scrollable Table --}}
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-bordered mb-0" id="monthlyTable">
                            <thead class="text-center" style="background-color:#800000; color:white;">
                                <tr>
                                    <th>Student</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Late</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($summary as $data)
                                    <tr class="text-center">
                                        <td>{{ $data['student']->first_name }} {{ $data['student']->middle_name }} {{ $data['student']->last_name }}</td>
                                        <td><span class="badge px-3" style="background-color:#006400; color:white;">{{ $data['present'] }}</span></td>
                                        <td><span class="badge px-3" style="background-color:#800000; color:white;">{{ $data['absent'] }}</span></td>
                                        <td><span class="badge px-3" style="background-color:#a52a2a; color:white;">{{ $data['late'] }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

{{-- Search Script --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('monthlySearch');
        const table = document.getElementById('monthlyTable');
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

@endsection