<script setup lang="ts">
import { Link, router, Head } from '@inertiajs/vue3';
import { Calendar, Save, CheckCircle2, ChevronRight } from 'lucide-vue-next';
import { ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { route } from '@/routes';
import { type BreadcrumbItem, type Student, type AttendanceRecord, type AttendanceStatus as AttendanceStatusType } from '@/types';

interface Props {
    selectedDate: string;
    students: Student[];
    groupedStudents: Record<string, Student[]>;
    existingRecords: Record<number, AttendanceRecord>;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Mark Attendance',
        href: route('attendance.create'),
    },
];

const selectedDate = ref(props.selectedDate);
const attendance = ref<Record<number, { status: AttendanceStatusType; notes: string }>>({});

// Initialize attendance from existing records
Object.entries(props.existingRecords).forEach(([studentId, record]) => {
    attendance.value[Number(studentId)] = {
        status: record.status,
        notes: record.notes ?? '',
    };
});

// Initialize missing students as present
props.students.forEach((student) => {
    if (!attendance.value[student.id]) {
        attendance.value[student.id] = {
            status: 'present',
            notes: '',
        };
    }
});

const statusOptions: { value: AttendanceStatusType; label: string; color: string }[] = [
    { value: 'present', label: 'Present', color: 'bg-green-500' },
    { value: 'absent', label: 'Absent', color: 'bg-red-500' },
    { value: 'late', label: 'Late', color: 'bg-orange-500' },
    { value: 'excused', label: 'Excused', color: 'bg-blue-500' },
];

const openGrades = ref<Record<string, boolean>>({});

function updateStatus(studentId: number, status: AttendanceStatusType) {
    if (!attendance.value[studentId]) {
        attendance.value[studentId] = { status, notes: '' };
    } else {
        attendance.value[studentId].status = status;
    }
}

function updateNotes(studentId: number, notes: string) {
    if (!attendance.value[studentId]) {
        attendance.value[studentId] = { status: 'present', notes };
    } else {
        attendance.value[studentId].notes = notes;
    }
}

function markAllPresent() {
    props.students.forEach((student) => {
        if (!attendance.value[student.id]) {
            attendance.value[student.id] = { status: 'present', notes: '' };
        } else {
            attendance.value[student.id].status = 'present';
        }
    });
}

function submit() {
    const attendanceData = props.students.map((student) => ({
        student_id: student.id,
        status: attendance.value[student.id]?.status ?? 'present',
        notes: attendance.value[student.id]?.notes ?? null,
    }));

    router.post(route('attendance.store'), {
        date: selectedDate.value,
        attendance: attendanceData,
    });
}
</script>

<template>
    <Head title="Mark Attendance" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>Mark Attendance</CardTitle>
                            <p class="text-sm text-muted-foreground">
                                Record attendance for all students
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Button variant="outline" @click="markAllPresent">
                                <CheckCircle2 class="mr-2 h-4 w-4" />
                                Mark All Present
                            </Button>
                            <Button @click="submit">
                                <Save class="mr-2 h-4 w-4" />
                                Save Attendance
                            </Button>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <!-- Date Selector -->
                    <div class="mb-6 flex items-center gap-4">
                        <Label htmlFor="attendance-date" class="font-medium">
                            <Calendar class="mr-2 inline h-4 w-4" />
                            Date:
                        </Label>
                        <input
                            id="attendance-date"
                            v-model="selectedDate"
                            type="date"
                            class="flex h-10 w-auto rounded-md border border-input bg-background px-3 py-2 text-sm"
                        />
                        <Link :href="route('attendance.show', selectedDate)">
                            <Button variant="outline" size="sm">
                                View This Date
                            </Button>
                        </Link>
                    </div>

                    <!-- Student List by Grade -->
                    <div class="space-y-4">
                        <Collapsible
                            v-for="(students, grade) in groupedStudents"
                            :key="grade"
                            v-model:open="openGrades[grade]"
                            class="rounded-lg border"
                        >
                            <CollapsibleTrigger class="flex w-full items-center justify-between p-4 hover:bg-muted/50">
                                <div class="flex items-center gap-2">
                                    <ChevronRight
                                        class="h-4 w-4 transition-transform"
                                        :class="openGrades[grade] ? 'rotate-90' : ''"
                                    />
                                    <span class="font-semibold">{{ grade }}</span>
                                    <Badge variant="secondary">{{ students.length }} students</Badge>
                                </div>
                            </CollapsibleTrigger>
                            <CollapsibleContent class="p-4 pt-0">
                                <div class="space-y-3">
                                    <div
                                        v-for="student in students"
                                        :key="student.id"
                                        class="flex items-center justify-between rounded-md border p-3"
                                    >
                                        <div class="flex-1">
                                            <div class="font-medium">
                                                {{ student.first_name }} {{ student.last_name }}
                                            </div>
                                            <div class="text-sm text-muted-foreground">
                                                {{ student.student_id }}
                                                <span v-if="student.section"> - Section {{ student.section }}</span>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <!-- Status Selector -->
                                            <div class="flex gap-1">
                                                <button
                                                    v-for="option in statusOptions"
                                                    :key="option.value"
                                                    @click="updateStatus(student.id, option.value)"
                                                    class="flex items-center gap-1 rounded-md border px-3 py-1.5 text-sm transition-colors hover:bg-muted"
                                                    :class="attendance[student.id]?.status === option.value ? 'bg-muted ring-2 ring-primary' : ''"
                                                >
                                                    <span
                                                        class="h-2 w-2 rounded-full"
                                                        :class="option.color"
                                                    />
                                                    {{ option.label }}
                                                </button>
                                            </div>

                                            <!-- Notes Input -->
                                            <input
                                                v-if="attendance[student.id]?.status !== 'present'"
                                                v-model="attendance[student.id].notes"
                                                @update:model-value="updateNotes(student.id, $event.target.value)"
                                                placeholder="Add notes..."
                                                class="w-48 rounded-md border border-input bg-background px-2 py-1 text-sm"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </CollapsibleContent>
                        </Collapsible>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
