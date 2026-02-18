<?php

namespace App\Enums;

/**
 * Attendance status enumeration
 * Defines the valid status values for attendance records
 */
enum AttendanceStatus: string
{
    case PRESENT = 'present';
    case ABSENT = 'absent';
    case LATE = 'late';
    case EXCUSED = 'excused';

    /**
     * Get the color associated with this status for UI display.
     *
     * @return string
     */
    public function color(): string
    {
        return match ($this) {
            self::PRESENT => 'green',
            self::ABSENT => 'red',
            self::LATE => 'orange',
            self::EXCUSED => 'blue',
        };
    }

    /**
     * Get the label for display purposes.
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PRESENT => 'Present',
            self::ABSENT => 'Absent',
            self::LATE => 'Late',
            self::EXCUSED => 'Excused',
        };
    }

    /**
     * Get all status options as an array for dropdowns.
     *
     * @return array
     */
    public static function asArray(): array
    {
        return [
            self::PRESENT->value => self::PRESENT->label(),
            self::ABSENT->value => self::ABSENT->label(),
            self::LATE->value => self::LATE->label(),
            self::EXCUSED->value => self::EXCUSED->label(),
        ];
    }
}
