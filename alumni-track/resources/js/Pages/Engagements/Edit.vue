<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { inject } from 'vue';

const route = inject('route');

const props = defineProps({
    engagement: Object,
    alumni: Array,
    meta: Object,
});

const form = useForm({
    alumni_id: props.engagement.alumni_id,
    type: props.engagement.type,
    title: props.engagement.title,
    description: props.engagement.description || '',
    engagement_date: props.engagement.engagement_date ? props.engagement.engagement_date.split('T')[0] : '',
    value: props.engagement.value || '',
    status: props.engagement.status,
    metadata: props.engagement.metadata || {},
});

const submit = () => {
    form.put(route('engagements.update', props.engagement.id));
};

const engagementTypes = [
    { value: 'event_attendance', label: 'Event Attendance' },
    { value: 'donation', label: 'Donation' },
    { value: 'mentorship', label: 'Mentorship' },
    { value: 'survey_response', label: 'Survey Response' },
    { value: 'newsletter_open', label: 'Newsletter Open' },
    { value: 'job_referral', label: 'Job Referral' },
    { value: 'networking', label: 'Networking' },
];
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center mb-6">
                    <Link :href="route('engagements.index')" class="text-indigo-600 hover:text-indigo-900 mr-2">
                        &larr; Back to Engagements
                    </Link>
                </div>
                <h1 class="text-2xl font-semibold text-gray-900">Edit Engagement</h1>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <form @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Alumni</label>
                                <select
                                    v-model="form.alumni_id"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.alumni_id }"
                                >
                                    <option value="">Select an alumni</option>
                                    <option v-for="alumnus in alumni" :key="alumnus.id" :value="alumnus.id">
                                        {{ alumnus.first_name }} {{ alumnus.last_name }} - {{ alumnus.degree_program }}
                                    </option>
                                </select>
                                <p v-if="form.errors.alumni_id" class="mt-1 text-sm text-red-600">{{ form.errors.alumni_id }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Engagement Type</label>
                                <select
                                    v-model="form.type"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.type }"
                                >
                                    <option v-for="t in engagementTypes" :key="t.value" :value="t.value">{{ t.label }}</option>
                                </select>
                                <p v-if="form.errors.type" class="mt-1 text-sm text-red-600">{{ form.errors.type }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Title</label>
                                <input
                                    v-model="form.title"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.title }"
                                />
                                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Engagement Date</label>
                                <input
                                    v-model="form.engagement_date"
                                    type="date"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.engagement_date }"
                                />
                                <p v-if="form.errors.engagement_date" class="mt-1 text-sm text-red-600">{{ form.errors.engagement_date }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Value ($) (optional)</label>
                                <input
                                    v-model="form.value"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.value }"
                                />
                                <p v-if="form.errors.value" class="mt-1 text-sm text-red-600">{{ form.errors.value }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <select
                                    v-model="form.status"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.status }"
                                >
                                    <option value="completed">Completed</option>
                                    <option value="pending">Pending</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                                <p v-if="form.errors.status" class="mt-1 text-sm text-red-600">{{ form.errors.status }}</p>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea
                                    v-model="form.description"
                                    rows="3"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.description }"
                                ></textarea>
                                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <Link :href="route('engagements.index')" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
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
