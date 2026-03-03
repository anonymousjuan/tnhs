<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ParentModel;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Admin dashboard
     */
    public function adminDashboard()
    {
        // Admin sees everything
        $totalStudents = Student::count();
        $totalParents  = ParentModel::count();
        $totalClasses  = ClassModel::count();
        $students      = Student::with(['parent','class'])->get();

        return view('dashboard_admin', compact(
            'totalStudents',
            'totalParents',
            'totalClasses',
            'students'
        ));
    }

    /**
     * Teacher dashboard
     */
    public function teacherDashboard()
    {
        $teacherId = Auth::id(); // current logged-in teacher

        // Only students created by this teacher
        $students = Student::with(['parent','class'])
                    ->where('teacher_id', $teacherId)
                    ->get();

        $totalStudents = $students->count();
        $totalParents  = $students->pluck('parent_id')->unique()->count();
        $totalClasses  = $students->pluck('class_id')->unique()->count();

        return view('dashboard_teacher', compact(
            'totalStudents',
            'totalParents',
            'totalClasses',
            'students'
        ));

        return view('dashboard_admin', compact(
            'totalStudents',
            'totalParents',
            'totalClasses',
            'students'
        ));
    }
}