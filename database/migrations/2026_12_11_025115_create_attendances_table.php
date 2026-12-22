<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Staff member
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Attendance date
            $table->date('attendance_date');

            // Check-in and check-out times
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();

            // Attendance status
            $table->string('status')->default('present');

            // Admin notes
            $table->text('notes')->nullable();

            // Admin who recorded or updated attendance
            $table->foreignId('marked_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // One record per staff member per day
            $table->unique(
                ['user_id', 'attendance_date'],
                'unique_staff_attendance_per_day'
            );

            $table->index(['attendance_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
