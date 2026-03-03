<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\ClassModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MONTHLY REPORT
    |--------------------------------------------------------------------------
    */
    public function monthlyReport($month)
    {
        $year = now()->year;
        $monthNum = Carbon::parse($month)->month;
        $user = Auth::user();

        $classId = request('class_id');

        // Get classes for sidebar
        if ($user->role === 'teacher') {
            $classes = ClassModel::where('teacher_id', $user->id)->get();
            $studentsQuery = Student::whereHas('class', function($q) use ($user) {
                $q->where('teacher_id', $user->id);
            });
        } else {
            $classes = ClassModel::all();
            $studentsQuery = Student::query();
        }

        // Filter by selected class
        if ($classId) {
            $studentsQuery->where('class_id', $classId);
        }

        $students = $studentsQuery->get();

        // Get attendance records
        $attendancesRaw = Attendance::whereYear('date', $year)
            ->whereMonth('date', $monthNum)
            ->whereIn('student_id', $students->pluck('id'))
            ->get();

        // Group summary
        $summary = [];

        foreach ($students as $student) {
            $summary[$student->id] = [
                'student' => $student,
                'present' => 0,
                'absent'  => 0,
                'late'    => 0,
            ];
        }

        foreach ($attendancesRaw as $att) {
            if (isset($summary[$att->student_id])) {
                $summary[$att->student_id][$att->status]++;
            }
        }

        // Generate days for buttons
        $daysInMonth = Carbon::createFromDate($year, $monthNum, 1)->daysInMonth;
        $days = [];

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $days[] = Carbon::createFromDate($year, $monthNum, $d)->toDateString();
        }

        return view('reports.monthly', compact(
            'month',
            'year',
            'days',
            'summary',
            'classes',
            'classId'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DAILY REPORT
    |--------------------------------------------------------------------------
    */
    public function dailyReport($date)
    {
        $user = Auth::user();
        $dateCarbon = Carbon::parse($date);
        $classId = request('class_id');

        // Sidebar classes
        if ($user->role === 'teacher') {
            $classes = ClassModel::where('teacher_id', $user->id)->get();
            $studentsQuery = Student::whereHas('class', function($q) use ($user) {
                $q->where('teacher_id', $user->id);
            });
        } else {
            $classes = ClassModel::all();
            $studentsQuery = Student::query();
        }

        if ($classId) {
            $studentsQuery->where('class_id', $classId);
        }

        $students = $studentsQuery->get();

        $attendances = Attendance::whereDate('date', $date)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('reports.daily', compact(
            'date',
            'students',
            'attendances',
            'classes',
            'classId'
        ));
    }
}