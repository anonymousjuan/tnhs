<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name','email','role','password'];
    protected $hidden = ['password','remember_token'];

    public function classes()
{
    return $this->hasMany(\App\Models\ClassModel::class, 'teacher_id');
}
}