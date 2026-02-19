<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type Student } from '@/types';
import StudentForm from './StudentForm.vue';
import { route } from '@/routes';

interface Props {
    student: Student;
    gradeLevels: string[];
    sections: string[];
}

defineProps<Props>();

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
    {
        title: 'Edit',
        href: route('students.edit', props.student.id),
    },
];
</script>

<template>
    <Head title="Edit Student" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <StudentForm
                :student="student"
                :grade-levels="gradeLevels"
                :sections="sections"
                is-edit
            />
        </div>
    </AppLayout>
</template>
