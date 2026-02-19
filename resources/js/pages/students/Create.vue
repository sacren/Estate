<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { route } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import StudentForm from './StudentForm.vue';

interface Props {
    gradeLevels: string[];
    sections: string[];
}

defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Students',
        href: route('students.index'),
    },
    {
        title: 'Create Student',
        href: route('students.create'),
    },
];
</script>

<template>
    <Head title="Create Student" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <StudentForm :grade-levels="gradeLevels" :sections="sections" />
        </div>
    </AppLayout>
</template>
