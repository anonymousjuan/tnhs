@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Attendance</h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('attendance.store') }}" method="POST">
        @csrf

        <!-- Hidden input for attendance status -->
        <input type="hidden" name="status" id="statusInput">

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Student #</th>
                    <th>Full Name</th>
                    <th>Class</th>
                    <th>Parents</th>
                    <th width="250">Mark Attendance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $student->student_number }}</td>
                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                    <td>
                        {{ $student->class->grade_level ?? '' }} -
                        {{ $student->class->section ?? '' }}
                    </td>
                    <td>
                        {{ $student->parent->father_name ?? '' }} /
                        {{ $student->parent->mother_name ?? '' }}
                        <br>
                        Email: {{ $student->parent->email ?? 'No Email' }}
                    </td>

                    <td>
                        @if(isset($attendances[$student->id]))
                            {{-- Show marked badge --}}
                            <span class="badge
                                @if($attendances[$student->id]->status == 'present') bg-success
                                @elseif($attendances[$student->id]->status == 'absent') bg-danger
                                @elseif($attendances[$student->id]->status == 'late') bg-warning text-dark
                                @endif
                            ">
                                MARKED: {{ strtoupper($attendances[$student->id]->status) }}
                            </span>
                        @else
                            <!-- Present -->
                            <button type="submit"
                                    name="student_id"
                                    value="{{ $student->id }}"
                                    onclick="setStatus('present')"
                                    class="btn btn-success btn-sm mb-1">
                                Present
                            </button>

                            <!-- Absent -->
                            <button type="submit"
                                    name="student_id"
                                    value="{{ $student->id }}"
                                    onclick="setStatus('absent')"
                                    class="btn btn-danger btn-sm mb-1">
                                Absent
                            </button>

                            <!-- Late -->
                            <button type="submit"
                                    name="student_id"
                                    value="{{ $student->id }}"
                                    onclick="setStatus('late')"
                                    class="btn btn-warning btn-sm mb-1">
                                Late
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No students found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </form>
</div>

{{-- JS to set hidden status input --}}
<script>
    function setStatus(status) {
        document.getElementById('statusInput').value = status;
    }
</script>
@endsection