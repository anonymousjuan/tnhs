<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    // List all classes for teacher grouped by grade and section
    public function index()
    {
        $classes = ClassModel::where('teacher_id', Auth::id())
            ->orderBy('grade_level')
            ->orderBy('section')
            ->get()
            ->groupBy('grade_level'); // grouped by grade

        return view('classes.teacher', compact('classes'));
    }

    // Show create class form
    public function create()
    {
        return view('classes.create');
    }

    // Store a new class
    public function store(Request $request)
{
    $request->validate([
        'grade_level' => 'required|string|max:255',
        'section' => 'required|string|max:255',
    ]);

    ClassModel::create([
        'grade_level' => $request->grade_level,
        'section' => $request->section,
        'teacher_id' => auth()->id(), // 🔥 VERY IMPORTANT
    ]);

    return redirect()->route('classes.index')
                     ->with('success', 'Class created successfully.');
}
}