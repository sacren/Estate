<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Essential migration for the student attendance system
 * Creates the attendance_records table with all necessary fields and constraints
 * This table links students to their attendance status on specific dates
 */
return new class extends Migration
{
    /**
     * Run the migrations to create the attendance_records table.
     * This table stores individual attendance records for students.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                  ->constrained()
                  ->onDelete('cascade')
                  ->comment('Reference to the student');
            $table->date('date')->comment('Date of the attendance record');
            $table->enum('status', ['present', 'absent', 'late', 'excused'])
                  ->default('present')
                  ->comment('Attendance status for the day');
            $table->text('notes')->nullable()->comment('Additional notes about attendance');
            $table->timestamps();
            
            // Ensure unique constraint to prevent duplicate records for same student on same date
            $table->unique(['student_id', 'date'], 'unique_student_date');
            
            // Add indexes for common queries
            $table->index(['date']);
            $table->index(['status']);
            $table->index(['student_id']);
            $table->index(['student_id', 'date']);
        });
    }

    /**
     * Reverse the migrations to drop the attendance_records table.
     * This removes the attendance_records table and all associated data.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attendance_records');
    }
};