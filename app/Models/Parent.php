<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    protected $table = 'parents';
    protected $fillable = ['father_name','mother_name','contact_number','email'];

    public function students()
    {
        return $this->hasMany(Student::class, 'parent_id');
    }
}