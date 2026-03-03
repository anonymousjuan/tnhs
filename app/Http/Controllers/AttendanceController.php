<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\AttendanceNotification;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Show students for attendance marking
     */
    public function index($classId = null)
    {
        $user = auth()->user();

        if ($user->role === 'teacher') {
            // If classId is given, filter by that class and verify ownership
            if ($classId) {
                $class = ClassModel::where('id', $classId)
                    ->where('teacher_id', $user->id)
                    ->firstOrFail();

                $students = Student::with(['class', 'parent'])
                    ->where('class_id', $class->id)
                    ->get();
            } else {
                // Show all classes for teacher if no classId selected
                $students = Student::with(['class', 'parent'])
                    ->whereHas('class', function($q) use ($user) {
                        $q->where('teacher_id', $user->id);
                    })->get();
            }
        } else {
            // Admin sees all students
            $students = Student::with(['class', 'parent'])->get();
        }

        // Get today's attendance for quick display
        $attendances = Attendance::whereDate('date', Carbon::today())
            ->get()
            ->keyBy('student_id');

        return view('attendance.index', compact('students', 'attendances'));
    }

    /**
     * Store attendance record
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'status' => 'required|in:present,absent,late',
        ]);

        $studentId = $request->student_id;
        $status = $request->status;

        // Check if already marked today
        $alreadyMarked = Attendance::where('student_id', $studentId)
            ->whereDate('date', Carbon::today())
            ->exists();

        if ($alreadyMarked) {
            return back()->with('error', 'Attendance already marked today.');
        }

        // Get student's class for extra security
        $student = Student::with('parent', 'class')->findOrFail($studentId);

        if (auth()->user()->role === 'teacher') {
            // Ensure teacher owns the class
            if ($student->class->teacher_id !== auth()->id()) {
                abort(403, "You cannot mark attendance for this student.");
            }
        }

        // Store attendance
        $attendance = Attendance::create([
            'student_id' => $studentId,
            'status' => $status,
            'date' => Carbon::today(),
        ]);

        // Send email notification to parent if exists
        if ($student->parent?->email) {
            Mail::to($student->parent->email)
                ->send(new AttendanceNotification($student, $status));
        }

        return back()->with('success', "Attendance for {$student->first_name} {$student->middle_name} {$student->last_name} marked as {$status}.");
    }
}