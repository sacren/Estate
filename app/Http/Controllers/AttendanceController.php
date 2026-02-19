<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceMarkRequest;
use App\Models\AttendanceRecord;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller for managing attendance records
 * Handles marking attendance and generating reports
 */
class AttendanceController extends Controller
{
    /**
     * Show the form for marking attendance on a specific date.
     *
     * @param string|null $date
     * @return Response
     */
    public function create(?string $date = null): Response
    {
        // Default to today if no date provided
        $selectedDate = $date ? Carbon::parse($date) : Carbon::today();

        // Get all active students ordered by grade and name
        $students = Student::where('is_active', true)
            ->orderBy('grade_level')
            ->orderBy('section')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        // Get existing attendance records for the selected date
        $existingRecords = AttendanceRecord::where('date', $selectedDate->toDateString())
            ->get()
            ->keyBy('student_id');

        // Group students by grade level for organized display
        $groupedStudents = $students->groupBy('grade_level');

        return Inertia::render('attendance/Mark', [
            'selectedDate' => $selectedDate->toDateString(),
            'students' => $students,
            'groupedStudents' => $groupedStudents,
            'existingRecords' => $existingRecords,
        ]);
    }

    /**
     * Store attendance records for multiple students.
     *
     * @param AttendanceMarkRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(AttendanceMarkRequest $request): \Illuminate\Http\RedirectResponse
    {
        $date = Carbon::parse($request->date)->toDateString();
        $attendanceData = $request->attendance;

        DB::transaction(function () use ($date, $attendanceData) {
            foreach ($attendanceData as $record) {
                AttendanceRecord::updateOrCreate(
                    [
                        'student_id' => $record['student_id'],
                        'date' => $date,
                    ],
                    [
                        'status' => $record['status'],
                        'notes' => $record['notes'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('attendance.show', ['date' => $date])
            ->with('success', 'Attendance saved successfully for ' . count($attendanceData) . ' students.');
    }

    /**
     * Display attendance records for a specific date.
     *
     * @param string $date
     * @return Response
     */
    public function show(string $date): Response
    {
        $selectedDate = Carbon::parse($date);

        // Get attendance records for the date with student info
        $attendanceRecords = AttendanceRecord::where('date', $selectedDate->toDateString())
            ->with('student')
            ->get()
            ->sortBy(function ($record) {
                return $record->student->last_name;
            })
            ->values();

        // Calculate summary statistics
        $totalStudents = Student::where('is_active', true)->count();
        $markedCount = $attendanceRecords->count();
        $presentCount = $attendanceRecords->where('status', 'present')->count();
        $absentCount = $attendanceRecords->where('status', 'absent')->count();
        $lateCount = $attendanceRecords->where('status', 'late')->count();
        $excusedCount = $attendanceRecords->where('status', 'excused')->count();
        $percentage = $markedCount > 0 ? round(($presentCount / $markedCount) * 100, 2) : 0;

        // Group by grade level
        $groupedByGrade = $attendanceRecords->groupBy(function ($record) {
            return $record->student->grade_level;
        });

        return Inertia::render('attendance/Show', [
            'selectedDate' => $selectedDate->toDateString(),
            'attendanceRecords' => $attendanceRecords,
            'groupedByGrade' => $groupedByGrade,
            'summary' => [
                'total_students' => $totalStudents,
                'marked' => $markedCount,
                'present' => $presentCount,
                'absent' => $absentCount,
                'late' => $lateCount,
                'excused' => $excusedCount,
                'percentage' => $percentage,
            ],
        ]);
    }

    /**
     * Generate attendance report with filters.
     *
     * @param Request $request
     * @return Response
     */
    public function report(Request $request): Response
    {
        // Default date range: last 30 days
        $dateFrom = $request->input('date_from', Carbon::today()->subDays(30)->toDateString());
        $dateTo = $request->input('date_to', Carbon::today()->toDateString());

        // Build query for students
        $query = Student::query()
            ->where('is_active', true)
            ->with(['attendanceRecords' => function ($q) use ($dateFrom, $dateTo) {
                $q->whereBetween('date', [$dateFrom, $dateTo]);
            }]);

        // Apply grade level filter
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        // Apply section filter
        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }

        // Apply student search
        if ($request->filled('student_id')) {
            $query->where('student_id', 'ilike', '%' . $request->student_id . '%');
        }

        $students = $query->orderBy('grade_level')
            ->orderBy('section')
            ->orderBy('last_name')
            ->get();

        // Calculate attendance statistics for each student
        $reportData = $students->map(function ($student) {
            $records = $student->attendanceRecords;
            $totalDays = $records->count();
            $presentCount = $records->where('status', 'present')->count();
            $absentCount = $records->where('status', 'absent')->count();
            $lateCount = $records->where('status', 'late')->count();
            $excusedCount = $records->where('status', 'excused')->count();
            $attendancePercentage = $totalDays > 0
                ? round((($presentCount + $lateCount) / $totalDays) * 100, 2)
                : null;

            return [
                'id' => $student->id,
                'student_id' => $student->student_id,
                'first_name' => $student->first_name,
                'last_name' => $student->last_name,
                'full_name' => $student->fullName(),
                'grade_level' => $student->grade_level,
                'section' => $student->section,
                'total_days' => $totalDays,
                'present' => $presentCount,
                'absent' => $absentCount,
                'late' => $lateCount,
                'excused' => $excusedCount,
                'attendance_percentage' => $attendancePercentage,
            ];
        });

        // Get filter options
        $gradeLevels = Student::distinct()->pluck('grade_level')->sort()->values();
        $sections = Student::distinct()->pluck('section')->filter()->sort()->values();

        return Inertia::render('attendance/Report', [
            'reportData' => $reportData,
            'filters' => [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'grade_level' => $request->grade_level,
                'section' => $request->section,
                'student_id' => $request->student_id,
            ],
            'gradeLevels' => $gradeLevels,
            'sections' => $sections,
        ]);
    }
}
