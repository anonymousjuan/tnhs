<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id', 'status', 'date', 'class_id'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}