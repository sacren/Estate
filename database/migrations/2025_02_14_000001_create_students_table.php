<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Essential migration for the student attendance system
 * Creates the students table with all necessary fields and constraints
 * This is the foundational migration that other tables depend on
 */
return new class extends Migration
{
    /**
     * Run the migrations to create the students table.
     * This table stores core information about students in the system.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id', 20)->unique()->comment('Unique identifier assigned by school');
            $table->string('first_name', 100)->comment('Student\'s first name');
            $table->string('last_name', 100)->comment('Student\'s last name');
            $table->date('date_of_birth')->nullable()->comment('Student\'s date of birth');
            $table->string('grade_level', 50)->comment('Current grade level of the student');
            $table->string('section', 10)->nullable()->comment('Class section (e.g., A, B, C)');
            $table->string('email', 255)->nullable()->unique()->comment('Student\'s email address');
            $table->string('phone', 20)->nullable()->comment('Student\'s phone number');
            $table->text('address')->nullable()->comment('Student\'s home address');
            $table->boolean('is_active')->default(true)->comment('Whether the student is currently active in the system');
            $table->timestamps();
            
            // Add indexes for common queries
            $table->index(['is_active']);
            $table->index(['grade_level']);
            $table->index(['first_name', 'last_name']);
            $table->index(['student_id']);
        });
    }

    /**
     * Reverse the migrations to drop the students table.
     * This removes the students table and all associated data.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
};