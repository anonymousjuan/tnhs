<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Student;
use App\Models\Attendance;

class AutoAttendance extends Command
{
    // Command name
    protected $signature = 'attendance:auto';

    protected $description = 'Automatically mark students as absent if not marked today';

    public function handle()
    {
        $today = now()->toDateString();

        $students = Student::all();

        foreach ($students as $student) {

            // Check if student already has attendance today
            $exists = Attendance::where('student_id', $student->id)
                ->whereDate('date', $today)
                ->exists();

            if (!$exists) {
                Attendance::create([
                    'student_id' => $student->id,
                    'date' => now(),
                    'status' => 'absent', // default auto-mark
                ]);
            }
        }

        $this->info('Auto attendance completed for today.');
    }
}