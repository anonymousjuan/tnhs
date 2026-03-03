<?php
namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Notification;

class AttendanceNotifier
{
    public function notifyParents(AttendanceRecord $record): void
    {
        $student = $record->student;

        foreach ($student->parents as $parent) {
            $message = "TNHS Notice: Your child, {$student->first_name} {$student->last_name}, "
                ."is marked {$record->status} on {$record->attendance_date->format('M d, Y')} "
                ."in section {$record->section->section_name}.";

            Notification::create([
                'student_id' => $student->id,
                'parent_id' => $parent->id,
                'attendance_id' => $record->id,
                'channel' => 'SMS', // or Email/App
                'message' => $message,
                'status' => 'Pending',
            ]);

            // TODO: integrate with actual SMS/email API here
        }
    }
}