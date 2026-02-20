<script setup lang="ts">
import { router, Head } from '@inertiajs/vue3';
import { FileDown, Filter } from 'lucide-vue-next';
import { ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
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
import { type BreadcrumbItem, type AttendanceReportEntry } from '@/types';

interface Props {
    reportData: AttendanceReportEntry[];
    filters: {
        date_from: string;
        date_to: string;
        grade_level?: string;
        section?: string;
        student_id?: string;
    };
    gradeLevels: string[];
    sections: string[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Attendance Report',
        href: route('attendance.report'),
    },
];

const dateFrom = ref(props.filters.date_from);
const dateTo = ref(props.filters.date_to);
const gradeLevel = ref(props.filters.grade_level ?? 'all');
const section = ref(props.filters.section ?? 'all');
const studentId = ref(props.filters.student_id ?? '');

function filterReport() {
    router.get(route('attendance.report'), {
        date_from: dateFrom.value || null,
        date_to: dateTo.value || null,
        grade_level: gradeLevel.value === 'all' ? null : gradeLevel.value,
        section: section.value === 'all' ? null : section.value,
        student_id: studentId.value || null,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    dateFrom.value = new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];
    dateTo.value = new Date().toISOString().split('T')[0];
    gradeLevel.value = 'all';
    section.value = 'all';
    studentId.value = '';
    filterReport();
}

function getPercentageColor(percentage: number | null): string {
    if (percentage === null) return 'text-muted-foreground';
    if (percentage >= 90) return 'text-green-600';
    if (percentage >= 75) return 'text-yellow-600';
    return 'text-red-600';
}
</script>

<template>
    <Head title="Attendance Report" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <div>
                            <CardTitle>Attendance Report</CardTitle>
                            <p class="text-sm text-muted-foreground">
                                View and analyze attendance data
                            </p>
                        </div>
                        <Button variant="outline">
                            <FileDown class="mr-2 h-4 w-4" />
                            Export CSV
                        </Button>
                    </div>
                </CardHeader>
                <CardContent>
                    <!-- Filters -->
                    <div class="mb-6 rounded-lg border bg-muted/50 p-4">
                        <div class="mb-4 flex items-center gap-2">
                            <Filter class="h-4 w-4 text-muted-foreground" />
                            <span class="font-medium">Filters</span>
                        </div>
                        <div class="grid gap-4 md:grid-cols-5">
                            <div class="space-y-2">
                                <Label for="date_from">From Date</Label>
                                <Input
                                    id="date_from"
                                    v-model="dateFrom"
                                    type="date"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="date_to">To Date</Label>
                                <Input
                                    id="date_to"
                                    v-model="dateTo"
                                    type="date"
                                />
                            </div>
                            <div class="space-y-2">
                                <Label for="grade_level">Grade Level</Label>
                                <Select v-model="gradeLevel">
                                    <SelectTrigger>
                                        <SelectValue placeholder="All Grades" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="all">All Grades</SelectItem>
                                        <SelectItem
                                            v-for="level in gradeLevels"
                                            :key="level"
                                            :value="level"
                                        >
                                            {{ level }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div class="space-y-2">
                                <Label for="section">Section</Label>
                                <Select v-model="section">
                                    <SelectTrigger>
                                        <SelectValue placeholder="All Sections" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="all">All Sections</SelectItem>
                                        <SelectItem
                                            v-for="sec in sections"
                                            :key="sec"
                                            :value="sec"
                                        >
                                            {{ sec }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div class="flex items-end gap-2">
                                <Button @click="filterReport" class="flex-1">
                                    Apply Filters
                                </Button>
                                <Button @click="resetFilters" variant="outline">
                                    Reset
                                </Button>
                            </div>
                        </div>
                    </div>

                    <!-- Summary Stats -->
                    <div v-if="reportData.length > 0" class="mb-6 grid gap-4 md:grid-cols-4">
                        <div class="rounded-lg border bg-card p-4">
                            <div class="text-sm text-muted-foreground">Total Students</div>
                            <div class="text-2xl font-bold">{{ reportData.length }}</div>
                        </div>
                        <div class="rounded-lg border bg-card p-4">
                            <div class="text-sm text-muted-foreground">Avg. Attendance</div>
                            <div class="text-2xl font-bold">
                                {{ Math.round(reportData.reduce((acc, r) => acc + (r.attendance_percentage || 0), 0) / reportData.length) }}%
                            </div>
                        </div>
                    </div>

                    <!-- Report Table -->
                    <div class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Student ID</TableHead>
                                    <TableHead>Name</TableHead>
                                    <TableHead>Grade</TableHead>
                                    <TableHead>Section</TableHead>
                                    <TableHead class="text-center">Present</TableHead>
                                    <TableHead class="text-center">Absent</TableHead>
                                    <TableHead class="text-center">Late</TableHead>
                                    <TableHead class="text-center">Excused</TableHead>
                                    <TableHead class="text-center">Total Days</TableHead>
                                    <TableHead class="text-center">Attendance %</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="student in reportData"
                                    :key="student.id"
                                >
                                    <TableCell class="font-medium">{{ student.student_id }}</TableCell>
                                    <TableCell>{{ student.full_name }}</TableCell>
                                    <TableCell>{{ student.grade_level }}</TableCell>
                                    <TableCell>{{ student.section || '-' }}</TableCell>
                                    <TableCell class="text-center">
                                        <Badge variant="default" class="bg-green-500">
                                            {{ student.present }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell class="text-center">
                                        <Badge variant="destructive">{{ student.absent }}</Badge>
                                    </TableCell>
                                    <TableCell class="text-center">
                                        <Badge class="bg-orange-500">{{ student.late }}</Badge>
                                    </TableCell>
                                    <TableCell class="text-center">
                                        <Badge class="bg-blue-500">{{ student.excused }}</Badge>
                                    </TableCell>
                                    <TableCell class="text-center">{{ student.total_days }}</TableCell>
                                    <TableCell class="text-center">
                                        <span
                                            v-if="student.attendance_percentage !== null"
                                            :class="getPercentageColor(student.attendance_percentage)"
                                            class="font-semibold"
                                        >
                                            {{ student.attendance_percentage }}%
                                        </span>
                                        <span v-else class="text-muted-foreground">-</span>
                                    </TableCell>
                                </TableRow>
                                <TableRow v-if="reportData.length === 0">
                                    <TableCell colspan="10" class="text-center py-8 text-muted-foreground">
                                        No attendance data found for the selected filters
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
