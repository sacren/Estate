<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Controller for managing student records
 * Handles CRUD operations and student listing with filters
 */
class StudentController extends Controller
{
    /**
     * Display a listing of students with optional filters.
     *
     * @param StudentRequest $request
     * @return Response
     */
    public function index(StudentRequest $request): Response
    {
        $query = Student::query()->with('attendanceRecords');

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'ilike', "%{$search}%")
                    ->orWhere('last_name', 'ilike', "%{$search}%")
                    ->orWhere('student_id', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        // Apply grade level filter
        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        // Apply section filter
        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }

        // Apply active status filter
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Get distinct grade levels and sections for filters
        $gradeLevels = Student::distinct()->pluck('grade_level')->sort()->values();
        $sections = Student::distinct()->pluck('section')->filter()->sort()->values();

        // Paginate results
        $students = $query->orderBy('last_name', 'asc')
            ->orderBy('first_name', 'asc')
            ->paginate(25)
            ->withQueryString();

        return Inertia::render('students/Index', [
            'students' => $students,
            'filters' => [
                'search' => $request->search,
                'grade_level' => $request->grade_level,
                'section' => $request->section,
                'is_active' => $request->boolean('is_active'),
            ],
            'gradeLevels' => $gradeLevels,
            'sections' => $sections,
        ]);
    }

    /**
     * Display the specified student with attendance history.
     *
     * @param Student $student
     * @return Response
     */
    public function show(Student $student): Response
    {
        // Load recent attendance records (last 30 days)
        $student->load([
            'attendanceRecords' => function ($query) {
                $query->orderBy('date', 'desc')
                    ->limit(30);
            }
        ]);

        // Calculate attendance statistics
        $allAttendanceRecords = $student->attendanceRecords;
        $totalDays = $allAttendanceRecords->count();
        $presentCount = $allAttendanceRecords->where('status', 'present')->count();
        $absentCount = $allAttendanceRecords->where('status', 'absent')->count();
        $lateCount = $allAttendanceRecords->where('status', 'late')->count();
        $excusedCount = $allAttendanceRecords->where('status', 'excused')->count();
        $attendancePercentage = $totalDays > 0
            ? round((($presentCount + $lateCount) / $totalDays) * 100, 2)
            : 0;

        return Inertia::render('students/Show', [
            'student' => $student,
            'statistics' => [
                'total_days' => $totalDays,
                'present' => $presentCount,
                'absent' => $absentCount,
                'late' => $lateCount,
                'excused' => $excusedCount,
                'percentage' => $attendancePercentage,
            ],
        ]);
    }

    /**
     * Show the form for creating a new student.
     *
     * @return Response
     */
    public function create(): Response
    {
        $gradeLevels = $this->getDefaultGradeLevels();
        $sections = $this->getDefaultSections();

        return Inertia::render('students/Create', [
            'gradeLevels' => $gradeLevels,
            'sections' => $sections,
        ]);
    }

    /**
     * Store a newly created student in storage.
     *
     * @param StudentRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StudentRequest $request): \Illuminate\Http\RedirectResponse
    {
        Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    /**
     * Show the form for editing the specified student.
     *
     * @param Student $student
     * @return Response
     */
    public function edit(Student $student): Response
    {
        $gradeLevels = $this->getDefaultGradeLevels();
        $sections = $this->getDefaultSections();

        return Inertia::render('students/Edit', [
            'student' => $student,
            'gradeLevels' => $gradeLevels,
            'sections' => $sections,
        ]);
    }

    /**
     * Update the specified student in storage.
     *
     * @param StudentRequest $request
     * @param Student $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(StudentRequest $request, Student $student): \Illuminate\Http\RedirectResponse
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from storage.
     *
     * @param Student $student
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Student $student): \Illuminate\Http\RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    /**
     * Get default grade levels for dropdown options.
     *
     * @return array
     */
    private function getDefaultGradeLevels(): array
    {
        return [
            'Kindergarten',
            'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5',
            'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10',
            'Grade 11', 'Grade 12',
        ];
    }

    /**
     * Get default sections for dropdown options.
     *
     * @return array
     */
    private function getDefaultSections(): array
    {
        return ['A', 'B', 'C', 'D', 'E'];
    }
}
