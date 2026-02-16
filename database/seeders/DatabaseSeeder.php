<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Enhanced main database seeder that orchestrates all other seeders
 * Ensures proper order of execution for all seeders in the system
 * Provides a complete dataset for the attendance system
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with all necessary data.
     * Executes all essential seeders in the proper order.
     *
     * @return void
     */
    public function run(): void
    {
        $this->command->info('Starting database seeding process...');

        // Create a test user for development
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->command->info('Seeding students...');
        $this->call(StudentSeeder::class);

        $this->command->info('Seeding attendance records...');
        $this->call(AttendanceRecordSeeder::class);

        $this->command->info('Database seeding completed successfully!');
        $this->command->info('Total users created: ' . User::count());
        $this->command->info('Total students created: ' . \App\Models\Student::count());
        $this->command->info('Total attendance records created: ' . \App\Models\AttendanceRecord::count());
    }
}
