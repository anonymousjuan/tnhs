<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    protected $table = 'parents';

    protected $fillable = [
        'name',
        'email',
        'contact_number'
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'parent_id');
    }
}