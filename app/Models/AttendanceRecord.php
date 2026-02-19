<?php

namespace App\Models;

use App\Enums\AttendanceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Essential AttendanceRecord model for the attendance system
 * Links students to their attendance status on specific dates
 */
class AttendanceRecord extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_id',
        'date',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'status' => AttendanceStatus::class,
    ];

    /**
     * Get the student associated with this attendance record.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
