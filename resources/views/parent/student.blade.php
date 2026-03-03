<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $student->first_name }} {{ $student->last_name }} - Attendance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
<div class="min-h-screen mx-auto max-w-5xl px-4 py-8">
    <h1 class="mb-2 text-2xl font-bold">
        Attendance for {{ $student->first_name }} {{ $student->last_name }}
    </h1>

    <p class="mb-4 text-sm text-gray-600">
        Linked parent: {{ $parent->first_name }} {{ $parent->last_name }}
    </p>

    <a href="{{ route('parent.dashboard') }}" class="mb-4 inline-block text-sm text-blue-600 hover:underline">
        ← Back to Parent Dashboard
    </a>

    @if($attendance->isEmpty())
        <p class="text-gray-600">No attendance records found yet.</p>
    @else
        <table class="min-w-full overflow-hidden rounded bg-white shadow">
            <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Date</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Section</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Status</th>
                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-700">Remarks</th>
            </tr>
            </thead>
            <tbody>
            @foreach($attendance as $record)
                <tr class="border-t">
                    <td class="px-4 py-2 text-sm">
                        {{ $record->attendance_date->format('F d, Y') }}
                    </td>
                    <td class="px-4 py-2 text-sm">
                        {{ $record->section->section_name ?? '-' }}
                    </td>
                    <td class="px-4 py-2 text-sm">
                        {{ $record->status }}
                    </td>
                    <td class="px-4 py-2 text-sm">
                        {{ $record->remarks }}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
</body>
</html>

