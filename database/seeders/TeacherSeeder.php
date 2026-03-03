<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Teacher One',
            'email' => 'teacher1@tnhs.com',
            'role' => 'teacher',
            'password' => Hash::make('teacher123')
        ]);

        User::create([
            'name' => 'Teacher Two',
            'email' => 'teacher2@tnhs.com',
            'role' => 'teacher',
            'password' => Hash::make('teacher123')
        ]);
    }
}