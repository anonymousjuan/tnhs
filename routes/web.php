<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    return view('auth.login');
})->name('home');

// Login Form
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Login Process
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('dashboard.admin');
        } elseif ($role === 'teacher') {
            return redirect()->route('dashboard.teacher');
        }
    }

    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ]);
});

// Register
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {

        Route::get('/dashboard/admin', [DashboardController::class, 'adminDashboard'])
            ->name('dashboard.admin');

        Route::resource('students', StudentController::class);
        Route::resource('parents', ParentController::class);
        Route::resource('classes', ClassController::class);
    });


    /*
    |--------------------------------------------------------------------------
    | TEACHER ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:teacher'])->group(function () {

        Route::get('/dashboard/teacher', [DashboardController::class, 'teacherDashboard'])
            ->name('dashboard.teacher');

        // Teacher Students
        Route::get('/students', [StudentController::class, 'teacherIndex'])
            ->name('students.index');

        Route::get('/students/create', [StudentController::class, 'create'])
            ->name('students.create');

        Route::post('/students', [StudentController::class, 'store'])
            ->name('students.store');

        // Teacher Classes
        Route::get('/classes', [ClassController::class, 'index'])
            ->name('classes.index');

        Route::get('/classes/create', [ClassController::class, 'create'])
            ->name('classes.create');

        Route::post('/classes', [ClassController::class, 'store'])
            ->name('classes.store');

        // Attendance
        Route::get('/attendance/{classId}', [AttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::post('/attendance/store', [AttendanceController::class, 'store'])
            ->name('attendance.store');

            // Edit/Update
    Route::get('students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('students/{student}', [StudentController::class, 'update'])->name('students.update');

    // Show
    Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');

    // Delete
    Route::delete('students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

    // View students in a specific class (teacher-only)
Route::get('/students/class/{class}', [StudentController::class, 'classStudents'])
->name('students.class');
});

    });
    


    /*
    |--------------------------------------------------------------------------
    | REPORTS (FOR BOTH ADMIN & TEACHER)
    |--------------------------------------------------------------------------
    */
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/{month}', [ReportController::class, 'monthlyReport'])
        ->name('reports.monthly');

    Route::get('/reports/day/{date}', [ReportController::class, 'dailyReport'])
        ->name('reports.daily');


    /*
    |--------------------------------------------------------------------------
    | GENERIC DASHBOARD REDIRECT
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', function () {

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if ($user->role === 'teacher') {
            return redirect()->route('dashboard.teacher');
        }

        abort(403);

    })->name('dashboard');

    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');

    Route::get('/account', [AccountController::class, 'edit'])->name('account.manage');
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'edit'])->name('account.manage');
    Route::post('/account', [AccountController::class, 'update'])->name('account.update');

});

