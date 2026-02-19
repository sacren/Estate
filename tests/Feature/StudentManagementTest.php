<?php

use App\Models\Student;
use App\Models\User;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

describe('Student Management', function () {

    beforeEach(function () {
        $this->user = User::factory()->create();
    });

    it('redirects guests from student pages', function () {
        $this->get(route('students.index'))
            ->assertRedirect(route('login'));
    });

    it('displays students list to authenticated users', function () {
        Student::factory()->count(5)->create();

        $this->actingAs($this->user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('students/Index')
                ->has('students.data', 5)
            );
    });

    it('filters students by search term', function () {
        Student::factory()->create(['first_name' => 'John', 'last_name' => 'Smith']);
        Student::factory()->create(['first_name' => 'Jane', 'last_name' => 'Doe']);

        $this->actingAs($this->user)
            ->get(route('students.index', ['search' => 'John']))
            ->assertInertia(fn ($page) => $page
                ->where('students.data.0.first_name', 'John')
                ->has('students.data', 1)
            );
    });

    it('filters students by grade level', function () {
        Student::factory()->create(['grade_level' => 'Grade 5']);
        Student::factory()->create(['grade_level' => 'Grade 6']);

        $this->actingAs($this->user)
            ->get(route('students.index', ['grade_level' => 'Grade 5']))
            ->assertInertia(fn ($page) => $page
                ->where('students.data.0.grade_level', 'Grade 5')
                ->has('students.data', 1)
            );
    });

    it('filters students by section', function () {
        Student::factory()->create(['section' => 'A']);
        Student::factory()->create(['section' => 'B']);

        $this->actingAs($this->user)
            ->get(route('students.index', ['section' => 'A']))
            ->assertInertia(fn ($page) => $page
                ->where('students.data.0.section', 'A')
                ->has('students.data', 1)
            );
    });

    it('filters students by active status', function () {
        Student::factory()->create(['is_active' => true]);
        Student::factory()->create(['is_active' => false]);

        $this->actingAs($this->user)
            ->get(route('students.index', ['is_active' => true]))
            ->assertInertia(fn ($page) => $page
                ->where('students.data.0.is_active', true)
                ->has('students.data', 1)
            );
    });

    it('displays single student details', function () {
        $student = Student::factory()->create();

        $this->actingAs($this->user)
            ->get(route('students.show', $student))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('students/Show')
                ->where('student.id', $student->id)
                ->has('statistics')
            );
    });

    it('displays create student form', function () {
        $this->actingAs($this->user)
            ->get(route('students.create'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('students/Create')
                ->has('gradeLevels')
                ->has('sections')
            );
    });

    it('creates a new student', function () {
        $studentData = [
            'student_id' => 'STU99999',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'date_of_birth' => '2015-05-15',
            'grade_level' => 'Grade 5',
            'section' => 'A',
            'email' => 'test.student@example.com',
            'phone' => '+1-555-0199',
            'address' => '123 Test St',
            'is_active' => true,
        ];

        $this->actingAs($this->user)
            ->post(route('students.store'), $studentData)
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'student_id' => 'STU99999',
            'first_name' => 'Test',
            'last_name' => 'Student',
        ]);
    });

    it('validates student creation', function () {
        $this->actingAs($this->user)
            ->post(route('students.store'), [])
            ->assertSessionHasErrors(['student_id', 'first_name', 'last_name', 'grade_level']);
    });

    it('prevents duplicate student IDs', function () {
        Student::factory()->create(['student_id' => 'STU00001']);

        $this->actingAs($this->user)
            ->post(route('students.store'), [
                'student_id' => 'STU00001',
                'first_name' => 'Duplicate',
                'last_name' => 'Student',
                'grade_level' => 'Grade 5',
            ])
            ->assertSessionHasErrors('student_id');
    });

    it('displays edit student form', function () {
        $student = Student::factory()->create();

        $this->actingAs($this->user)
            ->get(route('students.edit', $student))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('students/Edit')
                ->where('student.id', $student->id)
            );
    });

    it('updates a student', function () {
        $student = Student::factory()->create();

        $this->actingAs($this->user)
            ->put(route('students.update', $student), [
                'student_id' => $student->student_id,
                'first_name' => 'Updated',
                'last_name' => 'Name',
                'grade_level' => 'Grade 6',
            ])
            ->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'first_name' => 'Updated',
            'last_name' => 'Name',
        ]);
    });

    it('deletes a student', function () {
        $student = Student::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    });

    it('cascades delete to attendance records', function () {
        $student = Student::factory()->create();
        $student->attendanceRecords()->create([
            'date' => now()->toDateString(),
            'status' => 'present',
        ]);

        $this->actingAs($this->user)
            ->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertDatabaseMissing('attendance_records', ['student_id' => $student->id]);
    });
});
