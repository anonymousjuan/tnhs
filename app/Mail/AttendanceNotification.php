<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class AttendanceNotification extends Mailable
{
    public $student;
    public $status;

    public function __construct($student, $status)
    {
        $this->student = $student;
        $this->status = $status;
    }

    public function build()
    {
        return $this->subject('Attendance Notification')
                    ->view('emails.attendance');
    }
}