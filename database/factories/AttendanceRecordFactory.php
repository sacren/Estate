<?php

namespace Database\Factories;

use App\Models\AttendanceRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Enhanced factory for creating AttendanceRecord model instances
 * Provides flexible methods to generate various types of attendance records
 * for testing and seeding purposes with more realistic distributions
 */
class AttendanceRecordFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AttendanceRecord::class;

    /**
     * Define the model's default state.
     * Creates a realistic attendance record with all required fields.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'date' => $this->faker->date('Y-m-d', 'now'),
            'status' => $this->faker->randomElement(['present', 'absent', 'late', 'excused']),
            'notes' => $this->faker->optional(0.15)->sentence(), // 15% chance of having notes
        ];
    }

    /**
     * Configure the factory to have a state for present attendance.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function present()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'present',
            ];
        });
    }

    /**
     * Configure the factory to have a state for absent attendance.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function absent()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'absent',
            ];
        });
    }

    /**
     * Configure the factory to have a state for late attendance.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function late()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'late',
            ];
        });
    }

    /**
     * Configure the factory to have a state for excused absence.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function excused()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'excused',
            ];
        });
    }

    /**
     * Configure the factory to have a state for attendance with notes.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withNotes()
    {
        return $this->state(function (array $attributes) {
            return [
                'notes' => $this->faker->sentence(),
            ];
        });
    }

    /**
     * Configure the factory to have a state for attendance on a specific date.
     *
     * @param string $date Date in Y-m-d format
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function onDate(string $date)
    {
        return $this->state(function (array $attributes) use ($date) {
            return [
                'date' => $date,
            ];
        });
    }
}
