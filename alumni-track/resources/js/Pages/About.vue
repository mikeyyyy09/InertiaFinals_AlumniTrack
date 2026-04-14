<script setup>
import { Head } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';
import { inject } from 'vue';

const route = inject('route');

const features = [
    {
        title: 'Comprehensive Profile Management',
        description: 'Store and manage detailed alumni information including contact details, employment history, and education background.',
    },
    {
        title: 'Event Organization',
        description: 'Plan and manage reunions, workshops, networking events, and more with built-in registration capabilities.',
    },
    {
        title: 'Engagement Tracking',
        description: 'Monitor alumni participation through donations, mentorship programs, event attendance, and other activities.',
    },
    {
        title: 'Secure & Private',
        description: 'Built with security in mind using SQL injection protection, proper authentication, and privacy controls.',
    },
];

const stats = [
    { label: 'Alumni Profiles', value: '10,000+' },
    { label: 'Events Managed', value: '500+' },
    { label: 'Engagements Tracked', value: '50,000+' },
    { label: 'Years of Service', value: '5+' },
];
</script>

<template>
    <MainLayout title="About AlumniTrack">
        <Head>
            <title>About AlumniTrack - Alumni Tracking System</title>
            <meta name="description" content="Learn more about AlumniTrack, a comprehensive platform for managing alumni profiles and engagement." />
            <meta name="keywords" content="alumni, tracking, management, engagement, about" />
        </Head>

        <div class="bg-white">
            <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl sm:tracking-tight lg:text-6xl">
                        About AlumniTrack
                    </h1>
                    <p class="mt-4 text-xl text-gray-500 max-w-2xl mx-auto">
                        Connecting graduates, fostering professional relationships, and building a stronger alumni community.
                    </p>
                </div>

                <div class="mt-16">
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                        <div v-for="feature in features" :key="feature.title" class="relative">
                            <div class="absolute flex items-center justify-center h-12 w-12 rounded-md bg-indigo-500 text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="ml-16">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ feature.title }}</h3>
                                <p class="mt-2 text-base text-gray-500">{{ feature.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-16 bg-indigo-50 rounded-2xl">
                    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-4 text-center">
                            <div v-for="stat in stats" :key="stat.label">
                                <div class="text-4xl font-extrabold text-indigo-600">{{ stat.value }}</div>
                                <div class="mt-1 text-sm text-gray-500">{{ stat.label }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-16 text-center">
                    <h2 class="text-3xl font-extrabold text-gray-900">Ready to get started?</h2>
                    <p class="mt-4 text-lg text-gray-500">
                        Join our growing community of alumni and start building connections today.
                    </p>
                    <div class="mt-8 flex justify-center space-x-4">
                        <Link :href="route('register')" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                            Sign Up Now
                        </Link>
                        <Link :href="route('alumni.index')" class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Browse Alumni
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
