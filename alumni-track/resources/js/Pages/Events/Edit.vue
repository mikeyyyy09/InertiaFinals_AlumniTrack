<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { inject } from 'vue';

const route = inject('route');

const props = defineProps({
    event: Object,
    meta: Object,
});

const form = useForm({
    title: props.event.title,
    description: props.event.description,
    type: props.event.type,
    start_date: props.event.start_date?.replace(' ', 'T').slice(0, 16),
    end_date: props.event.end_date?.replace(' ', 'T').slice(0, 16),
    location: props.event.location,
    virtual_link: props.event.virtual_link || '',
    is_virtual: props.event.is_virtual,
    max_attendees: props.event.max_attendees || '',
    registration_fee: props.event.registration_fee,
    is_active: props.event.is_active,
});

const submit = () => {
    form.put(route('events.update', props.event.id));
};

const eventTypes = [
    { value: 'reunion', label: 'Reunion' },
    { value: 'networking', label: 'Networking' },
    { value: 'workshop', label: 'Workshop' },
    { value: 'seminar', label: 'Seminar' },
    { value: 'fundraiser', label: 'Fundraiser' },
    { value: 'career_fair', label: 'Career Fair' },
    { value: 'social', label: 'Social' },
];
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center mb-6">
                    <Link :href="route('events.show', event.id)" class="text-indigo-600 hover:text-indigo-900 mr-2">
                        &larr; Back to Event
                    </Link>
                </div>
                <h1 class="text-2xl font-semibold text-gray-900">Edit Event</h1>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <form @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Title</label>
                                <input
                                    v-model="form.title"
                                    type="text"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.title }"
                                />
                                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea
                                    v-model="form.description"
                                    rows="4"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.description }"
                                ></textarea>
                                <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Type</label>
                                <select
                                    v-model="form.type"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.type }"
                                >
                                    <option v-for="t in eventTypes" :key="t.value" :value="t.value">{{ t.label }}</option>
                                </select>
                                <p v-if="form.errors.type" class="mt-1 text-sm text-red-600">{{ form.errors.type }}</p>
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
                                <label class="block text-sm font-medium text-gray-700">Start Date</label>
                                <input
                                    v-model="form.start_date"
                                    type="datetime-local"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.start_date }"
                                />
                                <p v-if="form.errors.start_date" class="mt-1 text-sm text-red-600">{{ form.errors.start_date }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">End Date</label>
                                <input
                                    v-model="form.end_date"
                                    type="datetime-local"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.end_date }"
                                />
                                <p v-if="form.errors.end_date" class="mt-1 text-sm text-red-600">{{ form.errors.end_date }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Max Attendees (optional)</label>
                                <input
                                    v-model="form.max_attendees"
                                    type="number"
                                    min="1"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.max_attendees }"
                                />
                                <p v-if="form.errors.max_attendees" class="mt-1 text-sm text-red-600">{{ form.errors.max_attendees }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Registration Fee ($)</label>
                                <input
                                    v-model="form.registration_fee"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.registration_fee }"
                                />
                                <p v-if="form.errors.registration_fee" class="mt-1 text-sm text-red-600">{{ form.errors.registration_fee }}</p>
                            </div>

                            <div v-if="form.is_virtual" class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700">Virtual Link</label>
                                <input
                                    v-model="form.virtual_link"
                                    type="url"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500': form.errors.virtual_link }"
                                />
                                <p v-if="form.errors.virtual_link" class="mt-1 text-sm text-red-600">{{ form.errors.virtual_link }}</p>
                            </div>

                            <div class="flex items-center space-x-4">
                                <div class="flex items-center">
                                    <input
                                        v-model="form.is_virtual"
                                        type="checkbox"
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    />
                                    <label class="ml-2 block text-sm text-gray-900">Virtual Event</label>
                                </div>
                                <div class="flex items-center">
                                    <input
                                        v-model="form.is_active"
                                        type="checkbox"
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                                    />
                                    <label class="ml-2 block text-sm text-gray-900">Active</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-end">
                            <Link :href="route('events.show', event.id)" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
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
