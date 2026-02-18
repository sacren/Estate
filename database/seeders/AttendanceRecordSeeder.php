<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Models\AttendanceRecord;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Enhanced seeder to populate the attendance_records table with realistic data
 * Creates attendance records for students across multiple days with various statuses
 * Ensures good distribution of attendance statuses and realistic patterns
 */
class AttendanceRecordSeeder extends Seeder
{
    /**
     * Run the database seeds to populate the attendance_records table.
     * Creates attendance records for students across a period of time.
     *
     * @return void
     */
    public function run()
    {
        // Get all students
        $students = Student::all();

        if ($students->isEmpty()) {
            $this->command->info('No students found. Creating sample students first...');
            $this->call(StudentSeeder::class);
            $students = Student::all();
        }

        // Create attendance records for the past 21 days (3 weeks)
        $this->createAttendanceForPastDays($students, 21);

        // Create attendance records for the upcoming 7 days
        $this->createAttendanceForFutureDays($students, 7);
    }

    /**
     * Create attendance records for the past number of days.
     *
     * @param \Illuminate\Database\Eloquent\Collection $students Collection of students
     * @param int $days Number of past days to create records for
     * @return void
     */
    private function createAttendanceForPastDays($students, $days)
    {
        for ($i = $days; $i >= 1; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            $this->createAttendanceForDate($students, $date);
        }
    }

    /**
     * Create attendance records for the future number of days.
     *
     * @param \Illuminate\Database\Eloquent\Collection $students Collection of students
     * @param int $days Number of future days to create records for
     * @return void
     */
    private function createAttendanceForFutureDays($students, $days)
    {
        for ($i = 1; $i <= $days; $i++) {
            $date = Carbon::today()->addDays($i)->toDateString();
            $this->createAttendanceForDate($students, $date);
        }
    }

    /**
     * Create attendance records for all students on a specific date.
     *
     * @param \Illuminate\Database\Eloquent\Collection $students Collection of students
     * @param string $date Date in Y-m-d format
     * @return void
     */
    private function createAttendanceForDate($students, $date)
    {
        // Skip weekends for more realistic attendance
        $carbonDate = Carbon::parse($date);
        $dayOfWeek = $carbonDate->dayOfWeek;
        if ($dayOfWeek == 0 || $dayOfWeek == 6) { // Sunday or Saturday
            return;
        }

        foreach ($students as $student) {
            // Check if this combination already exists for this date
            $existingRecord = AttendanceRecord::where('student_id', $student->id)
                ->where('date', $date)
                ->first();

            if (!$existingRecord) {
                // Create attendance record with weighted probability
                $status = $this->getRandomStatus();
                $attendanceRecord = AttendanceRecord::factory()->create([
                    'student_id' => $student->id,
                    'date' => $date,
                    'status' => $status,
                ]);

                // Add notes for some records to make data more realistic
                if (in_array($status, [AttendanceStatus::ABSENT, AttendanceStatus::LATE, AttendanceStatus::EXCUSED])) {
                    $attendanceRecord->update([
                        'notes' => $this->getRandomNote($status)
                    ]);
                }
            }
        }
    }

    /**
     * Get a random attendance status with weighted probability.
     * More likely to be present than other statuses.
     *
     * @return AttendanceStatus
     */
    private function getRandomStatus(): AttendanceStatus
    {
        // Weighted probabilities for more realistic attendance patterns
        $rand = rand(1, 100);

        if ($rand <= 75) {
            return AttendanceStatus::PRESENT;
        } elseif ($rand <= 90) {
            return AttendanceStatus::ABSENT;
        } elseif ($rand <= 98) {
            return AttendanceStatus::LATE;
        } else {
            return AttendanceStatus::EXCUSED;
        }
    }

    /**
     * Generate a random note based on the attendance status.
     *
     * @param AttendanceStatus $status The attendance status
     * @return string|null
     */
    private function getRandomNote(AttendanceStatus $status): ?string
    {
        $notes = match ($status) {
            AttendanceStatus::ABSENT => [
                'Sick with flu',
                'Family emergency',
                'Doctor appointment',
                'Personal reasons',
                'Quarantine due to illness',
                'Family vacation',
                'Religious observance',
                'Transportation issues'
            ],
            AttendanceStatus::LATE => [
                'Traffic delay',
                'Missed bus',
                'Family emergency',
                'Overslept',
                'Weather conditions',
                'Doctor appointment running late',
                'Family responsibilities'
            ],
            AttendanceStatus::EXCUSED => [
                'Pre-approved absence',
                'School event',
                'Medical appointment',
                'Family vacation',
                'Religious observance',
                'Court appearance',
                'Family emergency'
            ],
            default => null
        };

        return $notes ? $notes[array_rand($notes)] : null;
    }
}
