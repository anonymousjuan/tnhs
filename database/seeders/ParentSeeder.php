<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ParentModel; // if your model is Parent, rename to avoid conflict with PHP keyword

class ParentSeeder extends Seeder
{
    public function run(): void
    {
        ParentModel::create([
            'father_name' => 'Juan Javier',
            'mother_name' => 'Maria Javier',
            'contact_number' => '09123456789',
            'email' => 'parent1@tnhs.com'
        ]);

        ParentModel::create([
            'father_name' => 'Pedro Santos',
            'mother_name' => 'Ana Santos',
            'contact_number' => '09987654321',
            'email' => 'parent2@tnhs.com'
        ]);
    }
}