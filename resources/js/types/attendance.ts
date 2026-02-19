export interface AttendanceRecord {
    id: number;
    student_id: number;
    date: string;
    status: AttendanceStatus;
    notes: string | null;
    created_at: string;
    updated_at: string;
    student?: Student;
}

export type AttendanceStatus = 'present' | 'absent' | 'late' | 'excused';

export interface AttendanceMark {
    student_id: number;
    status: AttendanceStatus;
    notes?: string | null;
}

export interface AttendanceReportEntry {
    id: number;
    student_id: string;
    first_name: string;
    last_name: string;
    full_name: string;
    grade_level: string;
    section: string | null;
    total_days: number;
    present: number;
    absent: number;
    late: number;
    excused: number;
    attendance_percentage: number | null;
}

export interface AttendanceSummary {
    total_students: number;
    marked: number;
    present: number;
    absent: number;
    late: number;
    excused: number;
    percentage: number;
}

export interface AttendanceStatistics {
    total_days: number;
    present: number;
    absent: number;
    late: number;
    excused: number;
    percentage: number;
}
