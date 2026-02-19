<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

/**
 * Enhanced seeder to populate the students table with diverse sample data
 * Creates realistic student records for testing and demonstration purposes
 * Includes various grade levels, sections, and active/inactive statuses
 */
class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds to populate the students table.
     * Creates a mix of sample students with different characteristics.
     *
     * @return void
     */
    public function run()
    {
        // Create some specific sample students for testing
        $this->createSampleStudents();

        // Create students organized by grade level to ensure good distribution
        $this->createStudentsByGradeLevel();

        // Create additional random students to reach desired count
        $this->createRandomStudents();
    }

    /**
     * Create specific sample students for testing and demonstration.
     * These are predictable records that can be used for consistent testing.
     *
     * @return void
     */
    private function createSampleStudents()
    {
        $sampleStudents = [
            [
                'student_id' => 'STU00001',
                'first_name' => 'John',
                'last_name' => 'Smith',
                'date_of_birth' => '2012-05-15',
                'grade_level' => 'Grade 5',
                'section' => 'A',
                'email' => 'john.smith@example.com',
                'phone' => '+1-555-0101',
                'address' => '123 Main St, Anytown, USA',
            ],
            [
                'student_id' => 'STU00002',
                'first_name' => 'Emma',
                'last_name' => 'Johnson',
                'date_of_birth' => '2013-02-28',
                'grade_level' => 'Grade 4',
                'section' => 'B',
                'email' => 'emma.johnson@example.com',
                'phone' => '+1-555-0102',
                'address' => '456 Oak Ave, Anytown, USA',
            ],
            [
                'student_id' => 'STU00003',
                'first_name' => 'Michael',
                'last_name' => 'Brown',
                'date_of_birth' => '2011-11-10',
                'grade_level' => 'Grade 6',
                'section' => 'A',
                'email' => 'michael.brown@example.com',
                'phone' => '+1-555-0103',
                'address' => '789 Pine Rd, Anytown, USA',
            ],
            [
                'student_id' => 'STU00004',
                'first_name' => 'Sophia',
                'last_name' => 'Williams',
                'date_of_birth' => '2012-08-22',
                'grade_level' => 'Grade 5',
                'section' => 'C',
                'email' => 'sophia.williams@example.com',
                'phone' => '+1-555-0104',
                'address' => '321 Elm St, Anytown, USA',
            ],
            [
                'student_id' => 'STU00005',
                'first_name' => 'David',
                'last_name' => 'Jones',
                'date_of_birth' => '2010-03-15',
                'grade_level' => 'Grade 7',
                'section' => 'B',
                'email' => 'david.jones@example.com',
                'phone' => '+1-555-0105',
                'address' => '654 Maple Dr, Anytown, USA',
            ],
        ];

        foreach ($sampleStudents as $studentData) {
            Student::factory()->create($studentData);
        }
    }

    /**
     * Create students organized by grade level to ensure good distribution.
     *
     * @return void
     */
    private function createStudentsByGradeLevel()
    {
        // Create 5 students for each grade level
        $gradeLevels = [
            'Kindergarten', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4',
            'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9',
            'Grade 10', 'Grade 11', 'Grade 12',
        ];

        foreach ($gradeLevels as $gradeLevel) {
            Student::factory()
                ->count(5)
                ->create(['grade_level' => $gradeLevel]);
        }
    }

    /**
     * Create additional random students to reach the desired total count.
     *
     * @return void
     */
    private function createRandomStudents()
    {
        // Create remaining students to reach 100 total
        $currentCount = Student::count();
        $remainingCount = max(0, 100 - $currentCount);

        if ($remainingCount > 0) {
            Student::factory()
                ->count($remainingCount)
                ->create();
        }
    }
}
