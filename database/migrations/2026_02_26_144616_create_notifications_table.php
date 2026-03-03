<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained();
        $table->foreignId('parent_id')->constrained('parents');
        $table->foreignId('attendance_id')->constrained('attendance_records');
        $table->enum('channel', ['SMS', 'Email', 'App']);
        $table->text('message');
        $table->enum('status', ['Pending', 'Sent', 'Failed'])->default('Pending');
        $table->timestamp('sent_at')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
