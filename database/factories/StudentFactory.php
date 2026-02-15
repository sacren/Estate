<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Enhanced factory for creating Student model instances
 * Provides flexible methods to generate various types of student data
 * for testing and seeding purposes with more realistic distributions
 */
class StudentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Student::class;

    /**
     * Define the model's default state.
     * Creates a realistic student record with all required fields.
     *
     * @return array
     */
    public function definition()
    {
        $firstName = $this->faker->firstName();
        $lastName = $this->faker->lastName();
        
        return [
            'student_id' => $this->faker->unique()->bothify('STU####'),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'date_of_birth' => $this->faker->dateTimeBetween('-18 years', '-5 years')->format('Y-m-d'),
            'grade_level' => $this->faker->randomElement([
                'Kindergarten', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 
                'Grade 5', 'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 
                'Grade 10', 'Grade 11', 'Grade 12'
            ]),
            'section' => $this->faker->randomElement(['A', 'B', 'C', 'D', 'E', null]),
            'email' => strtolower($firstName . '.' . $lastName . '@example.com'),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'is_active' => $this->faker->boolean(95), // 95% chance of being active
        ];
    }

    /**
     * Configure the factory to have a state for elementary students.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function elementary()
    {
        return $this->state(function (array $attributes) {
            return [
                'grade_level' => $this->faker->randomElement(['Kindergarten', 'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5']),
            ];
        });
    }

    /**
     * Configure the factory to have a state for middle school students.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function middleSchool()
    {
        return $this->state(function (array $attributes) {
            return [
                'grade_level' => $this->faker->randomElement(['Grade 6', 'Grade 7', 'Grade 8']),
            ];
        });
    }

    /**
     * Configure the factory to have a state for high school students.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function highSchool()
    {
        return $this->state(function (array $attributes) {
            return [
                'grade_level' => $this->faker->randomElement(['Grade 9', 'Grade 10', 'Grade 11', 'Grade 12']),
            ];
        });
    }

    /**
     * Configure the factory to have a state for inactive students.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function inactive()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }

    /**
     * Configure the factory to have a state for students with contact information.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function withContactInfo()
    {
        return $this->state(function (array $attributes) {
            return [
                'email' => $this->faker->unique()->safeEmail(),
                'phone' => $this->faker->phoneNumber(),
                'address' => $this->faker->address(),
            ];
        });
    }
}