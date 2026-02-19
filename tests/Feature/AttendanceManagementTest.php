<?php

use App\Enums\AttendanceStatus;
use App\Models\AttendanceRecord;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

describe('Attendance Management', function () {

    beforeEach(function () {
        $this->user = User::factory()->create();
        $this->students = Student::factory()->count(3)->create();
    });

    it('redirects guests from attendance pages', function () {
        $this->get(route('attendance.create'))
            ->assertRedirect(route('login'));
    });

    it('displays attendance mark page to authenticated users', function () {
        $this->actingAs($this->user)
            ->get(route('attendance.create'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('attendance/Mark')
                ->has('students', 3)
                ->has('existingRecords')
            );
    });

    it('passes selected date to mark page', function () {
        $date = Carbon::today()->toDateString();

        $this->actingAs($this->user)
            ->get(route('attendance.create'))
            ->assertInertia(fn ($page) => $page
                ->where('selectedDate', $date)
            );
    });

    it('saves attendance for multiple students', function () {
        $attendanceData = $this->students->map(fn ($student) => [
            'student_id' => $student->id,
            'status' => 'present',
            'notes' => null,
        ])->toArray();

        $this->actingAs($this->user)
            ->post(route('attendance.store'), [
                'date' => Carbon::today()->toDateString(),
                'attendance' => $attendanceData,
            ])
            ->assertRedirect();

        $this->assertDatabaseCount('attendance_records', 3);
    });

    it('validates attendance submission', function () {
        $this->actingAs($this->user)
            ->post(route('attendance.store'), [])
            ->assertSessionHasErrors(['date', 'attendance']);
    });

    it('validates attendance status using enum', function () {
        $this->actingAs($this->user)
            ->post(route('attendance.store'), [
                'date' => Carbon::today()->toDateString(),
                'attendance' => [
                    [
                        'student_id' => $this->students[0]->id,
                        'status' => 'invalid_status',
                    ],
                ],
            ])
            ->assertSessionHasErrors('attendance.0.status');
    });

    it('updates existing attendance record', function () {
        $student = $this->students[0];
        $date = Carbon::today()->toDateString();

        AttendanceRecord::create([
            'student_id' => $student->id,
            'date' => $date,
            'status' => 'absent',
        ]);

        $this->actingAs($this->user)
            ->post(route('attendance.store'), [
                'date' => $date,
                'attendance' => [
                    [
                        'student_id' => $student->id,
                        'status' => 'present',
                        'notes' => 'Updated status',
                    ],
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('attendance_records', [
            'student_id' => $student->id,
            'date' => $date,
            'status' => 'present',
        ]);
    });

    it('stores attendance with enum status', function () {
        $student = $this->students[0];
        $date = Carbon::today()->toDateString();

        $this->actingAs($this->user)
            ->post(route('attendance.store'), [
                'date' => $date,
                'attendance' => [
                    [
                        'student_id' => $student->id,
                        'status' => AttendanceStatus::LATE->value,
                        'notes' => 'Traffic delay',
                    ],
                ],
            ])
            ->assertRedirect();

        $record = AttendanceRecord::first();
        expect($record->status)->toBe(AttendanceStatus::LATE);
    });

    it('displays attendance for specific date', function () {
        $date = Carbon::today()->toDateString();

        AttendanceRecord::create([
            'student_id' => $this->students[0]->id,
            'date' => $date,
            'status' => 'present',
        ]);

        $this->actingAs($this->user)
            ->get(route('attendance.show', $date))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('attendance/Show')
                ->where('selectedDate', $date)
                ->has('attendanceRecords', 1)
                ->has('summary')
            );
    });

    it('calculates attendance summary correctly', function () {
        $date = Carbon::today()->toDateString();

        AttendanceRecord::create([
            'student_id' => $this->students[0]->id,
            'date' => $date,
            'status' => 'present',
        ]);
        AttendanceRecord::create([
            'student_id' => $this->students[1]->id,
            'date' => $date,
            'status' => 'absent',
        ]);
        AttendanceRecord::create([
            'student_id' => $this->students[2]->id,
            'date' => $date,
            'status' => 'late',
        ]);

        $this->actingAs($this->user)
            ->get(route('attendance.show', $date))
            ->assertInertia(fn ($page) => $page
                ->where('summary.present', 1)
                ->where('summary.absent', 1)
                ->where('summary.late', 1)
                ->where('summary.excused', 0)
                ->where('summary.marked', 3)
            );
    });

    it('displays attendance report page', function () {
        $this->actingAs($this->user)
            ->get(route('attendance.report'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('attendance/Report')
                ->has('reportData')
                ->has('gradeLevels')
                ->has('sections')
            );
    });

    it('filters attendance report by date range', function () {
        $student = $this->students[0];
        $yesterday = Carbon::yesterday()->toDateString();
        $today = Carbon::today()->toDateString();

        // Create record for yesterday
        AttendanceRecord::create([
            'student_id' => $student->id,
            'date' => $yesterday,
            'status' => 'present',
        ]);

        // Create record for today
        AttendanceRecord::create([
            'student_id' => $student->id,
            'date' => $today,
            'status' => 'absent',
        ]);

        $this->actingAs($this->user)
            ->get(route('attendance.report', [
                'date_from' => $yesterday,
                'date_to' => $yesterday,
            ]))
            ->assertInertia(fn ($page) => $page
                ->where('filters.date_from', $yesterday)
                ->where('filters.date_to', $yesterday)
            );
    });

    it('filters attendance report by grade level', function () {
        Student::factory()->create(['grade_level' => 'Grade 5']);
        Student::factory()->create(['grade_level' => 'Grade 6']);

        $this->actingAs($this->user)
            ->get(route('attendance.report', ['grade_level' => 'Grade 5']))
            ->assertInertia(fn ($page) => $page
                ->where('filters.grade_level', 'Grade 5')
            );
    });

    it('filters attendance report by section', function () {
        Student::factory()->create(['section' => 'A']);
        Student::factory()->create(['section' => 'B']);

        $this->actingAs($this->user)
            ->get(route('attendance.report', ['section' => 'A']))
            ->assertInertia(fn ($page) => $page
                ->where('filters.section', 'A')
            );
    });

    it('calculates attendance percentage correctly', function () {
        $student = $this->students[0];
        $today = Carbon::today();

        // 4 present, 1 absent = 80%
        for ($i = 0; $i < 4; $i++) {
            AttendanceRecord::create([
                'student_id' => $student->id,
                'date' => $today->copy()->subDays($i)->toDateString(),
                'status' => 'present',
            ]);
        }
        AttendanceRecord::create([
            'student_id' => $student->id,
            'date' => $today->copy()->subDays(5)->toDateString(),
            'status' => 'absent',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('attendance.report', [
                'date_from' => $today->copy()->subDays(10)->toDateString(),
                'date_to' => $today->toDateString(),
            ]))
            ->assertInertia(fn ($page) => $page
                ->has('reportData')
            );

        // Find the student in the report data
        $reportData = $response->viewData('page')['props']['reportData'];
        $studentReport = collect($reportData)->firstWhere('id', $student->id);

        expect($studentReport['attendance_percentage'])->toBe(80.0);
    });
});
