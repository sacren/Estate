import type { AttendanceRecord } from './attendance';

export interface Student {
    id: number;
    student_id: string;
    first_name: string;
    last_name: string;
    date_of_birth: string | null;
    grade_level: string;
    section: string | null;
    email: string | null;
    phone: string | null;
    address: string | null;
    is_active: boolean;
    created_at: string;
    updated_at: string;
    full_name?: string;
    attendance_records?: AttendanceRecord[];
}

export interface StudentFormData {
    id?: number;
    student_id: string;
    first_name: string;
    last_name: string;
    date_of_birth?: string;
    grade_level: string;
    section?: string;
    email?: string;
    phone?: string;
    address?: string;
    is_active?: boolean;
}
