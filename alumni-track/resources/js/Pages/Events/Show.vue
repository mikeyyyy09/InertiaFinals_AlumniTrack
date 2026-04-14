<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { inject } from 'vue';

const route = inject('route');

const props = defineProps({
    event: Object,
    isRegistered: Boolean,
    meta: Object,
});

const registerForm = useForm({});
const cancelForm = useForm({});

const register = () => {
    registerForm.post(route('events.register', props.event.id));
};

const cancelRegistration = () => {
    cancelForm.post(route('events.cancel', props.event.id));
};

const deleteEvent = () => {
    if (confirm('Are you sure you want to delete this event?')) {
        router.delete(route('events.destroy', props.event.id));
    }
};

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-6">
                    <Link :href="route('events.index')" class="text-indigo-600 hover:text-indigo-900">
                        &larr; Back to Events
                    </Link>
                    <div class="flex space-x-2">
                        <Link
                            v-if="$page.props.auth.user?.is_admin"
                            :href="route('events.edit', event.id)"
                            class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700"
                        >
                            Edit
                        </Link>
                        <button
                            v-if="$page.props.auth.user?.is_admin"
                            @click="deleteEvent"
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
                                    {{ event.type.replace('_', ' ') }}
                                </span>
                                <h1 class="mt-2 text-3xl font-bold text-gray-900">{{ event.title }}</h1>
                            </div>
                            <div v-if="event.is_virtual" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                Virtual Event
                            </div>
                        </div>

                        <div class="prose max-w-none mb-8">
                            <p class="text-gray-600">{{ event.description }}</p>
                        </div>

                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 mb-8">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Start</p>
                                        <p class="text-sm text-gray-500">{{ formatDate(event.start_date) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">End</p>
                                        <p class="text-sm text-gray-500">{{ formatDate(event.end_date) }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">Location</p>
                                        <p class="text-sm text-gray-500">{{ event.location }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div v-if="event.registration_fee > 0 || event.max_attendees" class="mb-8">
                            <div class="flex items-center space-x-6">
                                <div v-if="event.registration_fee > 0" class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-lg font-medium text-gray-900">${{ event.registration_fee }}</span>
                                </div>
                                <div v-if="event.max_attendees" class="flex items-center">
                                    <svg class="h-6 w-6 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <span class="text-sm text-gray-600">
                                        {{ event.registrations.filter(r => r.status === 'registered' || r.status === 'attended').length }} / {{ event.max_attendees }} registered
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div v-if="$page.props.auth.user && new Date(event.start_date) > new Date()" class="flex items-center space-x-4">
                            <button
                                v-if="!isRegistered"
                                @click="register"
                                :disabled="registerForm.processing || (event.max_attendees && event.registrations.filter(r => r.status === 'registered' || r.status === 'attended').length >= event.max_attendees)"
                                class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                {{ registerForm.processing ? 'Registering...' : 'Register for Event' }}
                            </button>
                            <button
                                v-else
                                @click="cancelRegistration"
                                :disabled="cancelForm.processing"
                                class="bg-red-600 text-white px-6 py-3 rounded-md hover:bg-red-700 disabled:opacity-50"
                            >
                                {{ cancelForm.processing ? 'Cancelling...' : 'Cancel Registration' }}
                            </button>
                        </div>

                        <div v-if="event.virtual_link && isRegistered" class="mt-6 p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-800 font-medium">Virtual Event Link:</p>
                            <a :href="event.virtual_link" target="_blank" class="text-green-600 hover:text-green-800 break-all">{{ event.virtual_link }}</a>
                        </div>
                    </div>
                </div>

                <div v-if="event.registrations?.length > 0 && $page.props.auth.user?.is_admin" class="mt-8 bg-white shadow rounded-lg p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">Registered Attendees ({{ event.registrations.length }})</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Registered At</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="registration in event.registrations" :key="registration.id">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ registration.alumnus?.first_name }} {{ registration.alumnus?.last_name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="[
                                            registration.status === 'registered' ? 'bg-blue-100 text-blue-800' :
                                            registration.status === 'attended' ? 'bg-green-100 text-green-800' :
                                            'bg-gray-100 text-gray-800',
                                            'px-2 py-1 text-xs font-semibold rounded-full capitalize'
                                        ]">
                                            {{ registration.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ new Date(registration.registered_at).toLocaleDateString() }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
