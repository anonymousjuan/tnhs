<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\ParentModel;
use App\Models\ClassModel;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display a listing of all students (for admin).
     */
    public function index()
    {
        if(auth()->user()->role === 'teacher'){
            return redirect()->route('students.teacherIndex');
        }

        // Admin sees all students
        $students = Student::with(['parent', 'class'])->get();
        return view('students.index', compact('students'));
    }

    /**
     * Display a listing of students for the logged-in teacher.
     */
    public function teacherIndex()
{
    $teacherId = Auth::id();

    // Get teacher's classes
    $classes = ClassModel::where('teacher_id', $teacherId)->get();

    // Prepare array with student counts
    $classStudentCounts = $classes->map(function($class){
        $studentCount = $class->students()->count();
        return [
            'class' => $class,
            'student_count' => $studentCount,
        ];
    });

    return view('students.teacher_index', compact('classStudentCounts'));
}

    /**
     * Show students in a specific class.
     */
    public function classStudents(ClassModel $class)
    {
        // Teacher can only see their own classes
        if(auth()->user()->role === 'teacher' && $class->teacher_id !== auth()->id()){
            abort(403, 'Unauthorized access.');
        }

        // Students in this class
        $students = Student::with('parent')->where('class_id', $class->id)->get();

        return view('students.class_students', compact('class', 'students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        if (auth()->user()->role == 'teacher') {
            $classes = ClassModel::where('teacher_id', auth()->id())->get();
        } else {
            // Admin can see all
            $classes = ClassModel::all();
        }

        return view('students.create', compact('classes'));
    }

    /**
     * Store a newly created student and parent in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_number' => 'required|unique:students',
            'first_name'     => 'required',
            'middle_name'    => 'nullable',
            'last_name'      => 'required',
            'class_id'       => 'required|exists:classes,id',
            'parent_name'    => 'required',
            'parent_email'   => 'required|email',
            'parent_contact_number' => 'required|digits:11',
        ]);

        // Create parent
        $parent = ParentModel::create([
            'name'          => $request->parent_name,
            'email'         => $request->parent_email,
            'contact_number'=> $request->parent_contact_number,
        ]);

        // Create student linked to parent
        Student::create([
            'student_number' => $request->student_number,
            'first_name'     => $request->first_name,
            'middle_name'    => $request->middle_name,
            'last_name'      => $request->last_name,
            'class_id'       => $request->class_id,
            'teacher_id'     => Auth::user()->role === 'teacher' ? Auth::id() : null,
            'parent_id'      => $parent->id,
        ]);

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully.');
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student)
    {
        $student->load(['parent', 'class']);
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student)
    {
        // Teacher can only edit their own students
        if(auth()->user()->role === 'teacher' && $student->teacher_id !== auth()->id()){
            abort(403, 'Unauthorized access.');
        }

        $student->load('parent');
        $classes = ClassModel::all();
        return view('students.edit', compact('student', 'classes'));
    }

    /**
     * Update the specified student and parent in storage.
     */
    public function update(Request $request, Student $student)
    {
        // Teacher can only update their own students
        if(auth()->user()->role === 'teacher' && $student->teacher_id !== auth()->id()){
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'student_number' => 'required|unique:students,student_number,' . $student->id,
            'first_name'     => 'required',
            'middle_name'    => 'nullable',
            'last_name'      => 'required',
            'class_id'       => 'required|exists:classes,id',
            'parent_name'    => 'required',
            'parent_email'   => 'required|email',
            'parent_contact_number' => 'required|digits:11',
        ]);

        // Update parent
        $student->parent->update([
            'name'          => $request->parent_name,
            'email'         => $request->parent_email,
            'contact_number'=> $request->parent_contact_number,
        ]);

        // Update student
        $student->update([
            'student_number' => $request->student_number,
            'first_name'     => $request->first_name,
            'middle_name'    => $request->middle_name,
            'last_name'      => $request->last_name,
            'class_id'       => $request->class_id,
        ]);

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student (and optionally parent).
     */
    public function destroy(Student $student)
    {
        if(auth()->user()->role === 'teacher' && $student->teacher_id !== auth()->id()){
            abort(403, 'Unauthorized access.');
        }

        // Optional: delete parent too
        // $student->parent->delete();

        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully.');
    }
}