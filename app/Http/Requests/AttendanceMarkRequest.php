<?php

namespace App\Http\Requests;

use App\Enums\AttendanceStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

/**
 * Form request for validating attendance marking
 * Handles validation for bulk attendance submission
 */
class AttendanceMarkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date', 'date_format:Y-m-d'],
            'attendance' => ['required', 'array', 'min:1'],
            'attendance.*.student_id' => ['required', 'exists:students,id'],
            'attendance.*.status' => ['required', new Enum(AttendanceStatus::class)],
            'attendance.*.notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.required' => 'Please select a date.',
            'date.date' => 'Please enter a valid date.',
            'date.date_format' => 'Date must be in YYYY-MM-DD format.',
            'attendance.required' => 'At least one student attendance record is required.',
            'attendance.array' => 'Attendance data must be an array.',
            'attendance.min' => 'At least one student attendance record is required.',
            'attendance.*.student_id.required' => 'Student ID is required.',
            'attendance.*.student_id.exists' => 'The selected student does not exist.',
            'attendance.*.status.required' => 'Please select an attendance status.',
            'attendance.*.status.in' => 'Invalid attendance status selected.',
            'attendance.*.notes.max' => 'Notes cannot exceed 500 characters.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'date' => 'attendance date',
            'attendance' => 'attendance records',
            'attendance.*.student_id' => 'student',
            'attendance.*.status' => 'attendance status',
            'attendance.*.notes' => 'notes',
        ];
    }
}
