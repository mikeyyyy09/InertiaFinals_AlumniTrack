<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { inject } from 'vue';

const route = inject('route');

const props = defineProps({
    alumnus: Object,
    meta: Object,
});

const form = useForm({
    student_id: props.alumnus.student_id,
    first_name: props.alumnus.first_name,
    last_name: props.alumnus.last_name,
    email: props.alumnus.email,
    phone: props.alumnus.phone || '',
    date_of_birth: props.alumnus.date_of_birth ? (props.alumnus.date_of_birth.includes('T') ? props.alumnus.date_of_birth.split('T')[0] : props.alumnus.date_of_birth) : '',
    graduation_year: props.alumnus.graduation_year,
    degree_program: props.alumnus.degree_program,
    current_company: props.alumnus.current_company || '',
    job_title: props.alumnus.job_title || '',
    bio: props.alumnus.bio || '',
    linkedin_url: props.alumnus.linkedin_url || '',
    location: props.alumnus.location || '',
    employment_status: props.alumnus.employment_status,
    is_public: props.alumnus.is_public,
});

const submit = () => {
    form.put(route('alumni.update', props.alumnus.id));
};

const programs = ['Computer Science', 'Business Administration', 'Engineering', 'Psychology', 'Medicine', 'Law'];
const employmentStatuses = [
    { value: 'employed', label: 'Employed' },
    { value: 'self_employed', label: 'Self Employed' },
    { value: 'unemployed', label: 'Unemployed' },
    { value: 'studying', label: 'Studying' },
    { value: 'other', label: 'Other' },
];
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center mb-6">
                    <Link :href="route('alumni.show', alumnus.id)" class="text-indigo-600 hover:text-indigo-900 mr-2">
                        &larr; Back to Profile
                    </Link>
                </div>
                <h1 class="text-2xl font-semibold text-gray-900">Edit Alumni Profile</h1>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <form @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Student ID</label>
                                <input
                                    v-model="form.student_id"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.student_id }"
                                />
                                <p v-if="form.errors.student_id" class="mt-1 text-sm text-red-600">{{ form.errors.student_id }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.email }"
                                />
                                <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">First Name</label>
                                <input
                                    v-model="form.first_name"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.first_name }"
                                />
                                <p v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">{{ form.errors.first_name }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Last Name</label>
                                <input
                                    v-model="form.last_name"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.last_name }"
                                />
                                <p v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">{{ form.errors.last_name }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone</label>
                                <input
                                    v-model="form.phone"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.phone }"
                                />
                                <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input
                                    v-model="form.date_of_birth"
                                    type="date"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.date_of_birth }"
                                />
                                <p v-if="form.errors.date_of_birth" class="mt-1 text-sm text-red-600">{{ form.errors.date_of_birth }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Graduation Year</label>
                                <input
                                    v-model="form.graduation_year"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.graduation_year }"
                                />
                                <p v-if="form.errors.graduation_year" class="mt-1 text-sm text-red-600">{{ form.errors.graduation_year }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Degree Program</label>
                                <select
                                    v-model="form.degree_program"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.degree_program }"
                                >
                                    <option v-for="prog in programs" :key="prog" :value="prog">{{ prog }}</option>
                                </select>
                                <p v-if="form.errors.degree_program" class="mt-1 text-sm text-red-600">{{ form.errors.degree_program }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Current Company</label>
                                <input
                                    v-model="form.current_company"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.current_company }"
                                />
                                <p v-if="form.errors.current_company" class="mt-1 text-sm text-red-600">{{ form.errors.current_company }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Job Title</label>
                                <input
                                    v-model="form.job_title"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.job_title }"
                                />
                                <p v-if="form.errors.job_title" class="mt-1 text-sm text-red-600">{{ form.errors.job_title }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">LinkedIn URL</label>
                                <input
                                    v-model="form.linkedin_url"
                                    type="url"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.linkedin_url }"
                                />
                                <p v-if="form.errors.linkedin_url" class="mt-1 text-sm text-red-600">{{ form.errors.linkedin_url }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Location</label>
                                <input
                                    v-model="form.location"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.location }"
                                />
                                <p v-if="form.errors.location" class="mt-1 text-sm text-red-600">{{ form.errors.location }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Employment Status</label>
                                <select
                                    v-model="form.employment_status"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.employment_status }"
                                >
                                    <option v-for="status in employmentStatuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                                </select>
                                <p v-if="form.errors.employment_status" class="mt-1 text-sm text-red-600">{{ form.errors.employment_status }}</p>
                            </div>

                            <div class="flex items-center">
                                <input
                                    v-model="form.is_public"
                                    type="checkbox"
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                />
                                <label class="ml-2 block text-sm text-gray-900">Public Profile</label>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Bio</label>
                                <textarea
                                    v-model="form.bio"
                                    rows="4"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.bio }"
                                ></textarea>
                                <p v-if="form.errors.bio" class="mt-1 text-sm text-red-600">{{ form.errors.bio }}</p>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <Link :href="route('alumni.show', alumnus.id)" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                            >
                                {{ form.processing ? 'Saving...' : 'Save Changes' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
