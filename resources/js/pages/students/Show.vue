<script setup lang="ts">
import { Link, Head } from '@inertiajs/vue3';
import { ArrowLeft, User, Mail, Phone, MapPin, Calendar } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { route } from '@/routes';
import { type BreadcrumbItem, type Student, type AttendanceStatistics } from '@/types';

interface Props {
    student: Student;
    statistics: AttendanceStatistics;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Students',
        href: route('students.index'),
    },
    {
        title: props.student.first_name + ' ' + props.student.last_name,
        href: route('students.show', props.student.id),
    },
];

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

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
}
</script>

<template>
    <Head :title="student.first_name + ' ' + student.last_name" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <!-- Back Button -->
            <div class="flex items-center gap-2">
                <Link :href="route('students.index')">
                    <Button variant="outline" size="sm">
                        <ArrowLeft class="mr-2 h-4 w-4" />
                        Back to Students
                    </Button>
                </Link>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <!-- Student Profile Card -->
                <Card class="md:col-span-1">
                    <CardHeader>
                        <CardTitle>Student Profile</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="flex items-center justify-center">
                            <div class="flex h-24 w-24 items-center justify-center rounded-full bg-primary text-2xl font-bold text-primary-foreground">
                                {{ student.first_name.charAt(0) }}{{ student.last_name.charAt(0) }}
                            </div>
                        </div>
                        <div class="text-center">
                            <h3 class="text-lg font-semibold">
                                {{ student.first_name }} {{ student.last_name }}
                            </h3>
                            <p class="text-sm text-muted-foreground">{{ student.student_id }}</p>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2">
                                <User class="h-4 w-4 text-muted-foreground" />
                                <span>{{ student.grade_level }}{{ student.section ? ' - Section ' + student.section : '' }}</span>
                            </div>
                            <div v-if="student.date_of_birth" class="flex items-center gap-2">
                                <Calendar class="h-4 w-4 text-muted-foreground" />
                                <span>DOB: {{ formatDate(student.date_of_birth) }}</span>
                            </div>
                            <div v-if="student.email" class="flex items-center gap-2">
                                <Mail class="h-4 w-4 text-muted-foreground" />
                                <span>{{ student.email }}</span>
                            </div>
                            <div v-if="student.phone" class="flex items-center gap-2">
                                <Phone class="h-4 w-4 text-muted-foreground" />
                                <span>{{ student.phone }}</span>
                            </div>
                            <div v-if="student.address" class="flex items-center gap-2">
                                <MapPin class="h-4 w-4 text-muted-foreground" />
                                <span class="line-clamp-2">{{ student.address }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <Link :href="route('students.edit', student.id)" class="flex-1">
                                <Button class="w-full">Edit</Button>
                            </Link>
                            <Link
                                :href="route('students.destroy', student.id)"
                                method="delete"
                                as="button"
                                class="flex-1"
                            >
                                <Button variant="destructive" class="w-full">Delete</Button>
                            </Link>
                        </div>
                    </CardContent>
                </Card>

                <!-- Statistics Card -->
                <Card class="md:col-span-2">
                    <CardHeader>
                        <CardTitle>Attendance Statistics</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <!-- Stats Grid -->
                        <div class="mb-6 grid gap-4 md:grid-cols-5">
                            <div class="rounded-lg border bg-card p-4 text-center">
                                <div class="text-2xl font-bold">{{ statistics.total_days }}</div>
                                <div class="text-sm text-muted-foreground">Total Days</div>
                            </div>
                            <div class="rounded-lg border bg-card p-4 text-center">
                                <div class="text-2xl font-bold text-green-600">{{ statistics.present }}</div>
                                <div class="text-sm text-muted-foreground">Present</div>
                            </div>
                            <div class="rounded-lg border bg-card p-4 text-center">
                                <div class="text-2xl font-bold text-red-600">{{ statistics.absent }}</div>
                                <div class="text-sm text-muted-foreground">Absent</div>
                            </div>
                            <div class="rounded-lg border bg-card p-4 text-center">
                                <div class="text-2xl font-bold text-orange-600">{{ statistics.late }}</div>
                                <div class="text-sm text-muted-foreground">Late</div>
                            </div>
                            <div class="rounded-lg border bg-card p-4 text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ statistics.excused }}</div>
                                <div class="text-sm text-muted-foreground">Excused</div>
                            </div>
                        </div>

                        <!-- Attendance Percentage -->
                        <div class="mb-6 rounded-lg border bg-card p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-medium">Attendance Rate</div>
                                    <div class="text-2xl font-bold">{{ statistics.percentage }}%</div>
                                </div>
                                <div class="h-20 w-20">
                                    <svg class="h-full w-full -rotate-90" viewBox="0 0 36 36">
                                        <path
                                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                            fill="none"
                                            stroke="#e2e8f0"
                                            stroke-width="3"
                                        />
                                        <path
                                            d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="3"
                                            :class="statistics.percentage >= 90 ? 'text-green-500' : statistics.percentage >= 75 ? 'text-yellow-500' : 'text-red-500'"
                                            :stroke-dasharray="statistics.percentage + ', 100'"
                                        />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Attendance Records -->
                        <div>
                            <h4 class="mb-2 text-sm font-medium">Recent Attendance Records</h4>
                            <div class="rounded-md border">
                                <Table>
                                    <TableHeader>
                                        <TableRow>
                                            <TableHead>Date</TableHead>
                                            <TableHead>Status</TableHead>
                                            <TableHead>Notes</TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <TableRow
                                            v-for="record in student.attendance_records"
                                            :key="record.id"
                                        >
                                            <TableCell>{{ formatDate(record.date) }}</TableCell>
                                            <TableCell>
                                                <div class="flex items-center gap-2">
                                                    <span
                                                        class="inline-block h-2 w-2 rounded-full"
                                                        :class="getStatusColor(record.status)"
                                                    />
                                                    {{ getStatusLabel(record.status) }}
                                                </div>
                                            </TableCell>
                                            <TableCell>{{ record.notes || '-' }}</TableCell>
                                        </TableRow>
                                        <TableRow v-if="!student.attendance_records || student.attendance_records.length === 0">
                                            <TableCell colspan="3" class="text-center py-4 text-muted-foreground">
                                                No attendance records found
                                            </TableCell>
                                        </TableRow>
                                    </TableBody>
                                </Table>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
