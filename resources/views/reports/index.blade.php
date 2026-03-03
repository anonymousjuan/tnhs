@extends('layouts.app')

@section('content')
<h3>Attendance Reports</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Student</th>
            <th>Total Days</th>
            <th>Absent</th>
            <th>Late</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reports as $report)
        <tr>
            <td>{{ $report->student->first_name }} {{ $report->student->last_name }}</td>
            <td>{{ $report->total_days }}</td>
            <td>{{ $report->total_absent }}</td>
            <td>{{ $report->total_late }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection