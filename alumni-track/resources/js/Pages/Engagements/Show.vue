<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { inject } from 'vue';

const route = inject('route');

const props = defineProps({
    engagement: Object,
    alumnus: Object,
    meta: Object,
});

const deleteEngagement = () => {
    if (confirm('Are you sure you want to delete this engagement?')) {
        router.delete(route('engagements.destroy', props.engagement.id));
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
                    <Link :href="route('engagements.index')" class="text-indigo-600 hover:text-indigo-900">
                        &larr; Back to Engagements
                    </Link>
                    <div class="flex space-x-2">
                        <Link
                            :href="route('engagements.edit', engagement.id)"
                            class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700"
                        >
                            Edit
                        </Link>
                        <button
                            @click="deleteEngagement"
                            class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="px-6 py-8 sm:px-10">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800 capitalize">
                                    {{ engagement.type.replace('_', ' ') }}
                                </span>
                                <h1 class="mt-2 text-3xl font-bold text-gray-900">{{ engagement.title }}</h1>
                            </div>
                            <span :class="[
                                engagement.status === 'completed' ? 'bg-green-100 text-green-800' :
                                engagement.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                'bg-gray-100 text-gray-800',
                                'px-3 py-1 rounded-full text-sm font-medium capitalize'
                            ]">
                                {{ engagement.status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 mb-8">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Date</p>
                                        <p class="text-sm text-gray-500">{{ formatDate(engagement.engagement_date) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Value</p>
                                        <p class="text-sm text-gray-500">{{ engagement.value ? '$' + engagement.value : '-' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Alumni</p>
                                        <p class="text-sm text-gray-500">{{ alumnus?.first_name }} {{ alumnus?.last_name }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="engagement.description" class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900">Description</h3>
                            <p class="mt-2 text-sm text-gray-600">{{ engagement.description }}</p>
                        </div>

                        <div v-if="alumnus" class="mt-8 bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Alumni Details</h3>
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Name</p>
                                    <p class="text-sm text-gray-900">{{ alumnus.first_name }} {{ alumnus.last_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Program</p>
                                    <p class="text-sm text-gray-900">{{ alumnus.degree_program }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Graduation Year</p>
                                    <p class="text-sm text-gray-900">{{ alumnus.graduation_year }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Employment Status</p>
                                    <p class="text-sm text-gray-900 capitalize">{{ alumnus.employment_status.replace('_', ' ') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
