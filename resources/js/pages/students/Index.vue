<script setup lang="ts">
import { Link, router, Head } from '@inertiajs/vue3';
import { Search, UserPlus, Eye, Pencil, Trash2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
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
import { cn } from '@/lib/utils';
import { route } from '@/routes';
import { type BreadcrumbItem, type Student, type PaginatedData } from '@/types';

interface Props {
    students: PaginatedData<Student>;
    filters: {
        search?: string;
        grade_level?: string;
        section?: string;
        is_active?: boolean;
    };
    gradeLevels: string[];
    sections: string[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Students',
        href: route('students.index'),
    },
];

const search = ref(props.filters.search ?? '');
const gradeLevel = ref(props.filters.grade_level ?? 'all');
const section = ref(props.filters.section ?? 'all');
const isActive = ref(props.filters.is_active !== undefined ? String(props.filters.is_active) : 'all');

const debounceTimer = ref<NodeJS.Timeout | null>(null);

function filterStudents() {
    if (debounceTimer.value) {
        clearTimeout(debounceTimer.value);
    }

    debounceTimer.value = setTimeout(() => {
        router.get('/students', {
            search: search.value || null,
            grade_level: gradeLevel.value === 'all' ? null : gradeLevel.value,
            section: section.value === 'all' ? null : section.value,
            is_active: isActive.value === 'all' ? null : isActive.value === 'true',
        }, {
            preserveState: true,
            preserveScroll: true,
        });
    }, 300);
}

function changePage(page: number) {
    router.get('/students', {
        ...props.filters,
        page,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
}

function getStatusBadgeVariant(isActive: boolean): 'default' | 'secondary' {
    return isActive ? 'default' : 'secondary';
}

const statusLabels: Record<string, string> = {
    true: 'Active',
    false: 'Inactive',
};
</script>

<template>
    <Head title="Students" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <Card>
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle>Students</CardTitle>
                        <Link :href="route('students.create')">
                            <Button>
                                <UserPlus class="mr-2 h-4 w-4" />
                                Add Student
                            </Button>
                        </Link>
                    </div>
                </CardHeader>
                <CardContent>
                    <!-- Filters -->
                    <div class="mb-4 grid gap-4 md:grid-cols-4">
                        <div class="relative">
                            <Search class="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
                            <Input
                                v-model="search"
                                @update:model-value="filterStudents"
                                placeholder="Search students..."
                                class="pl-8"
                            />
                        </div>
                        <Select v-model="gradeLevel" @update:model-value="filterStudents">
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
                        <Select v-model="section" @update:model-value="filterStudents">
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
                        <Select v-model="isActive" @update:model-value="filterStudents">
                            <SelectTrigger>
                                <SelectValue placeholder="All Status" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">All Status</SelectItem>
                                <SelectItem value="true">Active</SelectItem>
                                <SelectItem value="false">Inactive</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <!-- Students Table -->
                    <div class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Student ID</TableHead>
                                    <TableHead>Name</TableHead>
                                    <TableHead>Grade</TableHead>
                                    <TableHead>Section</TableHead>
                                    <TableHead>Email</TableHead>
                                    <TableHead>Phone</TableHead>
                                    <TableHead>Status</TableHead>
                                    <TableHead class="text-right">Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="student in students.data"
                                    :key="student.id"
                                >
                                    <TableCell class="font-medium">{{ student.student_id }}</TableCell>
                                    <TableCell>{{ student.first_name }} {{ student.last_name }}</TableCell>
                                    <TableCell>{{ student.grade_level }}</TableCell>
                                    <TableCell>{{ student.section || '-' }}</TableCell>
                                    <TableCell>{{ student.email || '-' }}</TableCell>
                                    <TableCell>{{ student.phone || '-' }}</TableCell>
                                    <TableCell>
                                        <Badge :variant="getStatusBadgeVariant(student.is_active)">
                                            {{ statusLabels[String(student.is_active) as keyof typeof statusLabels] }}
                                        </Badge>
                                    </TableCell>
                                    <TableCell class="text-right">
                                        <div class="flex justify-end gap-2">
                                            <Link
                                                :href="route('students.show', student.id)"
                                                :title="'View ' + student.first_name"
                                            >
                                                <Button variant="ghost" size="icon">
                                                    <Eye class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                            <Link
                                                :href="route('students.edit', student.id)"
                                                :title="'Edit ' + student.first_name"
                                            >
                                                <Button variant="ghost" size="icon">
                                                    <Pencil class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                            <Link
                                                :href="route('students.destroy', student.id)"
                                                method="delete"
                                                as="button"
                                                :title="'Delete ' + student.first_name"
                                                class="text-destructive hover:text-destructive"
                                            >
                                                <Button variant="ghost" size="icon">
                                                    <Trash2 class="h-4 w-4" />
                                                </Button>
                                            </Link>
                                        </div>
                                    </TableCell>
                                </TableRow>
                                <TableRow v-if="students.data.length === 0">
                                    <TableCell colspan="8" class="text-center py-8 text-muted-foreground">
                                        No students found
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="students.last_page > 1" class="mt-4 flex items-center justify-between">
                        <div class="text-sm text-muted-foreground">
                            Showing {{ students.from }} to {{ students.to }} of {{ students.total }} results
                        </div>
                        <div class="flex items-center gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!students.prev_page_url"
                                @click="changePage(students.current_page - 1)"
                            >
                                Previous
                            </Button>
                            <div class="flex items-center gap-1">
                                <template v-for="page in Math.min(5, students.last_page)" :key="page">
                                    <Button
                                        v-if="page <= students.last_page"
                                        variant="outline"
                                        size="sm"
                                        :class="cn(page === students.current_page && 'bg-primary text-primary-foreground')"
                                        @click="changePage(page)"
                                    >
                                        {{ page }}
                                    </Button>
                                </template>
                            </div>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!students.next_page_url"
                                @click="changePage(students.current_page + 1)"
                            >
                                Next
                            </Button>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </AppLayout>
</template>
