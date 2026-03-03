<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // USERS
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('role')->default('teacher'); // admin or teacher
                $table->string('password');
                $table->timestamps();
            });
        }

        // PARENTS
        if (!Schema::hasTable('parents')) {
            Schema::create('parents', function (Blueprint $table) {
                $table->id();
                $table->string('father_name')->nullable();
                $table->string('mother_name')->nullable();
                $table->string('contact_number');
                $table->string('email')->nullable();
                $table->timestamps();
            });
        }

        // CLASSES
        if (!Schema::hasTable('classes')) {
            Schema::create('classes', function (Blueprint $table) {
                $table->id();
                $table->string('grade_level');
                $table->string('section');
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();
            });
        }

        // STUDENTS
        if (!Schema::hasTable('students')) {
            Schema::create('students', function (Blueprint $table) {
                $table->id();
                $table->string('student_number')->unique();
                $table->string('first_name');
                $table->string('last_name');
                $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
                $table->foreignId('parent_id')->constrained('parents')->cascadeOnDelete();
                $table->timestamps();
            });
        }

        // ATTENDANCES
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
                $table->date('date');
                $table->enum('status', ['present', 'absent', 'late']);
                $table->timestamps();
            });
        }

        // CACHE (for CACHE_DRIVER=database)
        if (!Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table) {
                $table->string('key')->primary();
                $table->text('value');
                $table->integer('expiration');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('students');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('parents');
        Schema::dropIfExists('users');
    }
};