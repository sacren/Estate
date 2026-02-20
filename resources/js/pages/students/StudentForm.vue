<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { route } from '@/routes';
import { type StudentFormData } from '@/types';

interface Props {
    student?: StudentFormData;
    gradeLevels: string[];
    sections: string[];
    isEdit?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isEdit: false,
});

const form = ref<StudentFormData>({
    student_id: props.student?.student_id ?? '',
    first_name: props.student?.first_name ?? '',
    last_name: props.student?.last_name ?? '',
    date_of_birth: props.student?.date_of_birth ?? undefined,
    grade_level: props.student?.grade_level ?? '',
    section: props.student?.section ?? undefined,
    email: props.student?.email ?? undefined,
    phone: props.student?.phone ?? undefined,
    address: props.student?.address ?? undefined,
    is_active: props.student?.is_active ?? true,
});

const errors = ref<Record<string, string>>({});

function submit() {
    const url = props.isEdit
        ? route('students.update', props.student?.id ?? 0)
        : route('students.store');

    const method = props.isEdit ? 'put' : 'post';

    router[method](url, form.value, {
        onError: (errs) => {
            errors.value = errs as Record<string, string>;
        },
    });
}
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>{{ isEdit ? 'Edit Student' : 'Create New Student' }}</CardTitle>
            <CardDescription>
                {{ isEdit ? 'Update student information' : 'Fill in the details to add a new student' }}
            </CardDescription>
        </CardHeader>
        <CardContent>
            <form @submit.prevent="submit" class="space-y-6">
                <div class="grid gap-4 md:grid-cols-2">
                    <!-- Student ID -->
                    <div class="space-y-2">
                        <Label for="student_id">Student ID *</Label>
                        <Input
                            id="student_id"
                            v-model="form.student_id"
                            :class="{ 'border-red-500': errors.student_id }"
                            placeholder="e.g., STU00001"
                        />
                        <p v-if="errors.student_id" class="text-sm text-red-500">{{ errors.student_id }}</p>
                    </div>

                    <!-- First Name -->
                    <div class="space-y-2">
                        <Label for="first_name">First Name *</Label>
                        <Input
                            id="first_name"
                            v-model="form.first_name"
                            :class="{ 'border-red-500': errors.first_name }"
                            placeholder="e.g., John"
                        />
                        <p v-if="errors.first_name" class="text-sm text-red-500">{{ errors.first_name }}</p>
                    </div>

                    <!-- Last Name -->
                    <div class="space-y-2">
                        <Label for="last_name">Last Name *</Label>
                        <Input
                            id="last_name"
                            v-model="form.last_name"
                            :class="{ 'border-red-500': errors.last_name }"
                            placeholder="e.g., Smith"
                        />
                        <p v-if="errors.last_name" class="text-sm text-red-500">{{ errors.last_name }}</p>
                    </div>

                    <!-- Date of Birth -->
                    <div class="space-y-2">
                        <Label for="date_of_birth">Date of Birth</Label>
                        <Input
                            id="date_of_birth"
                            v-model="form.date_of_birth"
                            type="date"
                            :class="{ 'border-red-500': errors.date_of_birth }"
                        />
                        <p v-if="errors.date_of_birth" class="text-sm text-red-500">{{ errors.date_of_birth }}</p>
                    </div>

                    <!-- Grade Level -->
                    <div class="space-y-2">
                        <Label for="grade_level">Grade Level *</Label>
                        <Select v-model="form.grade_level">
                            <SelectTrigger :class="{ 'border-red-500': errors.grade_level }">
                                <SelectValue placeholder="Select grade level" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="level in gradeLevels"
                                    :key="level"
                                    :value="level"
                                >
                                    {{ level }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <p v-if="errors.grade_level" class="text-sm text-red-500">{{ errors.grade_level }}</p>
                    </div>

                    <!-- Section -->
                    <div class="space-y-2">
                        <Label for="section">Section</Label>
                        <Select v-model="form.section">
                            <SelectTrigger>
                                <SelectValue placeholder="Select section" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="none">No Section</SelectItem>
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

                    <!-- Email -->
                    <div class="space-y-2">
                        <Label for="email">Email</Label>
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            :class="{ 'border-red-500': errors.email }"
                            placeholder="e.g., john@example.com"
                        />
                        <p v-if="errors.email" class="text-sm text-red-500">{{ errors.email }}</p>
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <Label for="phone">Phone</Label>
                        <Input
                            id="phone"
                            v-model="form.phone"
                            :class="{ 'border-red-500': errors.phone }"
                            placeholder="e.g., +1-555-0100"
                        />
                        <p v-if="errors.phone" class="text-sm text-red-500">{{ errors.phone }}</p>
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-2">
                    <Label for="address">Address</Label>
                    <Input
                        id="address"
                        v-model="form.address"
                        :class="{ 'border-red-500': errors.address }"
                        placeholder="e.g., 123 Main St, Anytown, USA"
                    />
                    <p v-if="errors.address" class="text-sm text-red-500">{{ errors.address }}</p>
                </div>

                <!-- Is Active -->
                <div class="flex items-center space-x-2">
                    <input
                        id="is_active"
                        v-model="form.is_active"
                        type="checkbox"
                        class="h-4 w-4 rounded border-gray-300"
                    />
                    <Label for="is_active">Active Student</Label>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2">
                    <Button type="submit">
                        {{ isEdit ? 'Update Student' : 'Create Student' }}
                    </Button>
                    <Link :href="route('students.index')">
                        <Button type="button" variant="outline">Cancel</Button>
                    </Link>
                </div>
            </form>
        </CardContent>
    </Card>
</template>
