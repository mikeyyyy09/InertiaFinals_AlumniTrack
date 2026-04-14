<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { inject } from 'vue';

const route = inject('route');

const props = defineProps({
    alumnus: Object,
    meta: Object,
});

const deleteAlumnus = () => {
    if (confirm('Are you sure you want to delete this alumni profile?')) {
        router.delete(route('alumni.destroy', props.alumnus.id));
    }
};

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-6">
                    <Link :href="route('alumni.index')" class="text-indigo-600 hover:text-indigo-900">
                        &larr; Back to Alumni
                    </Link>
                    <div class="flex space-x-2">
                        <Link
                            v-if="$page.props.auth.user?.is_admin || $page.props.auth.user?.id === alumnus.user_id"
                            :href="route('alumni.edit', alumnus.id)"
                            class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700"
                        >
                            Edit
                        </Link>
                        <button
                            v-if="$page.props.auth.user?.is_admin"
                            @click="deleteAlumnus"
                            class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="bg-indigo-600 px-6 py-8 sm:px-10">
                        <div class="sm:flex sm:items-center sm:justify-between">
                            <div class="sm:flex sm:space-x-5">
                                <div class="flex-shrink-0">
                                    <div class="mx-auto h-20 w-20 rounded-full bg-white flex items-center justify-center">
                                        <span class="text-2xl font-bold text-indigo-600">{{ alumnus.first_name[0] }}{{ alumnus.last_name[0] }}</span>
                                    </div>
                                </div>
                                <div class="mt-4 text-center sm:mt-0 sm:pt-1 sm:text-left">
                                    <p class="text-xl font-bold text-white sm:text-2xl">{{ alumnus.first_name }} {{ alumnus.last_name }}</p>
                                    <p class="text-sm font-medium text-indigo-100">{{ alumnus.degree_program }} Class of {{ alumnus.graduation_year }}</p>
                                </div>
                            </div>
                            <div class="mt-5 flex justify-center sm:mt-0">
                                <span :class="[
                                    alumnus.is_public ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800',
                                    'px-3 py-1 rounded-full text-sm font-medium'
                                ]">
                                    {{ alumnus.is_public ? 'Public' : 'Private' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-6 sm:px-10">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">Contact Information</h3>
                                <dl class="mt-4 space-y-4">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ alumnus.email }}</dd>
                                    </div>
                                    <div v-if="alumnus.phone">
                                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ alumnus.phone }}</dd>
                                    </div>
                                    <div v-if="alumnus.location">
                                        <dt class="text-sm font-medium text-gray-500">Location</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ alumnus.location }}</dd>
                                    </div>
                                    <div v-if="alumnus.linkedin_url">
                                        <dt class="text-sm font-medium text-gray-500">LinkedIn</dt>
                                        <dd class="mt-1 text-sm text-gray-900">
                                            <a :href="alumnus.linkedin_url" target="_blank" class="text-indigo-600 hover:text-indigo-900">View Profile &rarr;</a>
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            <div>
                                <h3 class="text-lg font-medium text-gray-900">Professional Information</h3>
                                <dl class="mt-4 space-y-4">
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Current Company</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ alumnus.current_company || 'Not provided' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Job Title</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ alumnus.job_title || 'Not provided' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Employment Status</dt>
                                        <dd class="mt-1 text-sm text-gray-900 capitalize">{{ alumnus.employment_status.replace('_', ' ') }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ formatDate(alumnus.date_of_birth) }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        <div v-if="alumnus.bio" class="mt-8">
                            <h3 class="text-lg font-medium text-gray-900">About</h3>
                            <p class="mt-2 text-sm text-gray-600">{{ alumnus.bio }}</p>
                        </div>

                        <div v-if="alumnus.engagements?.length > 0" class="mt-8">
                            <h3 class="text-lg font-medium text-gray-900">Recent Engagements</h3>
                            <div class="mt-4 overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900">Type</th>
                                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Title</th>
                                            <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 bg-white">
                                        <tr v-for="engagement in alumnus.engagements" :key="engagement.id">
                                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 capitalize">
                                                {{ engagement.type.replace('_', ' ') }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ engagement.title }}</td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ formatDate(engagement.engagement_date) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
