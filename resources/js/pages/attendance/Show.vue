<script setup lang="ts">
import { Link, Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type AttendanceRecord, type AttendanceSummary } from '@/types';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { Calendar, ChevronRight, Pencil } from 'lucide-vue-next';
import { route } from '@/routes';

interface Props {
    selectedDate: string;
    attendanceRecords: AttendanceRecord[];
    groupedByGrade: Record<string, AttendanceRecord[]>;
    summary: AttendanceSummary;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Attendance',
        href: route('attendance.show', props.selectedDate),
    },
];

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
}

function getStatusColor(status: string): string {
    const colors: Record<string, string> = {
        present: 'bg-green-500',
        absent: 'bg-red-500',
        late: 'bg-orange-500',
        excused: 'bg-blue-500',
    };
    return colors[status] || 'bg-gray-500';
}

function getStatusLabel(status: string): string {
    const labels: Record<string, string> = {
        present: 'Present',
        absent: 'Absent',
        late: 'Late',
        excused: 'Excused',
    };
    return labels[status] || status;
}

const openGrades = ref<Record<string, boolean>>({});
</script>

<template>
    <Head title="Attendance for {{ selectedDate }}" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <Calendar class="h-5 w-5 text-muted-foreground" />
                                <CardTitle>{{ formatDate(selectedDate) }}</CardTitle>
                            </div>
                            <p class="text-sm text-muted-foreground">
                                Attendance summary for this date
                            </p>
                        </div>
                        <Link :href="route('attendance.create', selectedDate)">
                            <Button>
                                <Pencil class="mr-2 h-4 w-4" />
                                Edit Attendance
                            </Button>
                        </Link>
                    </div>
                </CardHeader>
                <CardContent>
                    <!-- Summary Stats -->
                    <div class="mb-6 grid gap-4 md:grid-cols-6">
                        <div class="rounded-lg border bg-card p-4 text-center">
                            <div class="text-2xl font-bold">{{ summary.total_students }}</div>
                            <div class="text-sm text-muted-foreground">Total Students</div>
                        </div>
                        <div class="rounded-lg border bg-card p-4 text-center">
                            <div class="text-2xl font-bold">{{ summary.marked }}</div>
                            <div class="text-sm text-muted-foreground">Marked</div>
                        </div>
                        <div class="rounded-lg border bg-card p-4 text-center">
                            <div class="text-2xl font-bold text-green-600">{{ summary.present }}</div>
                            <div class="text-sm text-muted-foreground">Present</div>
                        </div>
                        <div class="rounded-lg border bg-card p-4 text-center">
                            <div class="text-2xl font-bold text-red-600">{{ summary.absent }}</div>
                            <div class="text-sm text-muted-foreground">Absent</div>
                        </div>
                        <div class="rounded-lg border bg-card p-4 text-center">
                            <div class="text-2xl font-bold text-orange-600">{{ summary.late }}</div>
                            <div class="text-sm text-muted-foreground">Late</div>
                        </div>
                        <div class="rounded-lg border bg-card p-4 text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ summary.excused }}</div>
                            <div class="text-sm text-muted-foreground">Excused</div>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-6 rounded-lg border bg-card p-4">
                        <div class="mb-2 flex items-center justify-between">
                            <span class="text-sm font-medium">Marked: {{ summary.marked }} / {{ summary.total_students }}</span>
                            <span class="text-sm text-muted-foreground">{{ summary.percentage }}% present rate</span>
                        </div>
                        <div class="h-4 w-full overflow-hidden rounded-full bg-muted">
                            <div
                                class="h-full bg-green-500 transition-all"
                                :style="{ width: summary.percentage + '%' }"
                            />
                        </div>
                    </div>

                    <!-- Attendance by Grade -->
                    <div class="space-y-4">
                        <h3 class="font-semibold">Attendance by Grade</h3>
                        <Collapsible
                            v-for="(records, grade) in groupedByGrade"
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
                                    <Badge variant="secondary">{{ records.length }} students</Badge>
                                </div>
                            </CollapsibleTrigger>
                            <CollapsibleContent class="p-4 pt-0">
                                <div class="rounded-md border">
                                    <Table>
                                        <TableHeader>
                                            <TableRow>
                                                <TableHead>Student</TableHead>
                                                <TableHead>Student ID</TableHead>
                                                <TableHead>Status</TableHead>
                                                <TableHead>Notes</TableHead>
                                            </TableRow>
                                        </TableHeader>
                                        <TableBody>
                                            <TableRow
                                                v-for="record in records"
                                                :key="record.id"
                                            >
                                                <TableCell>
                                                    {{ record.student?.first_name }} {{ record.student?.last_name }}
                                                </TableCell>
                                                <TableCell class="font-medium">
                                                    {{ record.student?.student_id }}
                                                </TableCell>
                                                <TableCell>
                                                    <div class="flex items-center gap-2">
                                                        <span
                                                            class="h-2 w-2 rounded-full"
                                                            :class="getStatusColor(record.status)"
                                                        />
                                                        {{ getStatusLabel(record.status) }}
                                                    </div>
                                                </TableCell>
                                                <TableCell>{{ record.notes || '-' }}</TableCell>
                                            </TableRow>
                                        </TableBody>
                                    </Table>
                                </div>
                            </CollapsibleContent>
                        </Collapsible>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
