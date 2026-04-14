<script setup>
import { Link, Head } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, onMounted, inject } from 'vue';
import axios from 'axios';

const route = inject('route');

const props = defineProps({
    meta: Object,
});

const stats = ref({
    total_alumni: 0,
    upcoming_events: 0,
    programs: 0,
});

const upcomingEvents = ref([]);
const isLoading = ref(true);

onMounted(async () => {
    try {
        const [statsRes, eventsRes] = await Promise.all([
            axios.get('/api/v1/alumni/statistics'),
            axios.get('/api/v1/events/upcoming'),
        ]);

        stats.value.total_alumni = statsRes.data.data.overview?.total_alumni || 0;
        stats.value.programs = statsRes.data.data.overview?.programs || 0;
        upcomingEvents.value = eventsRes.data.data || [];
        stats.value.upcoming_events = upcomingEvents.value.length;
    } catch (error) {
        console.error('API Error:', error);
    } finally {
        isLoading.value = false;
    }
});

const features = [
    {
        title: 'Alumni Profiles',
        description: 'Comprehensive profiles with professional information, employment history, and contact details.',
        icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        color: 'indigo',
    },
    {
        title: 'Event Management',
        description: 'Organize reunions, workshops, networking events, and track attendance.',
        icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        color: 'violet',
    },
    {
        title: 'Engagement Tracking',
        description: 'Monitor donations, mentorship activities, event attendance, and more.',
        icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
        color: 'emerald',
    },
];

const getColorClasses = (color) => {
    const colors = {
        indigo: 'from-indigo-500 to-indigo-600 shadow-indigo-200',
        violet: 'from-violet-500 to-violet-600 shadow-violet-200',
        emerald: 'from-emerald-500 to-emerald-600 shadow-emerald-200',
    };
    return colors[color] || colors.indigo;
};
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="relative overflow-hidden bg-white">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 via-white to-violet-50"></div>
            <div class="absolute inset-y-0 right-0 -z-10 w-1/2 bg-gradient-to-l from-indigo-100/50 to-transparent"></div>
            
            <div class="relative max-w-7xl mx-auto">
                <div class="relative z-10 pb-16 sm:pb-20 lg:pb-28">
                    <main class="pt-16 sm:pt-20 lg:pt-28 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                        <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                            <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                                <div class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800 mb-6">
                                    <span class="flex h-2 w-2 bg-indigo-600 rounded-full mr-2"></span>
                                    Now with enhanced features
                                </div>
                                <h1 class="text-4xl tracking-tight font-extrabold text-slate-900 sm:text-5xl md:text-6xl lg:text-5xl xl:text-6xl">
                                    <span class="block">Connect with your</span>
                                    <span class="block bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">Alumni Network</span>
                                </h1>
                                <p class="mt-6 text-base text-slate-500 sm:text-lg md:text-xl lg:text-lg xl:text-xl">
                                    AlumniTrack helps you manage alumni profiles, track engagement, and organize events. Build lasting relationships with your graduates through our comprehensive platform.
                                </p>
                                <div class="mt-8 sm:max-w-lg sm:mx-auto sm:text-center lg:text-left lg:mx-0">
                                    <div class="grid grid-cols-2 gap-4">
                                        <Link :href="route('alumni.index')" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 shadow-lg hover:shadow-xl transition-all duration-200">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                            </svg>
                                            Browse Alumni
                                        </Link>
                                        <Link :href="route('events.index')" class="inline-flex items-center justify-center px-6 py-3 border border-slate-200 text-base font-medium rounded-xl text-slate-700 bg-white hover:bg-slate-50 shadow-sm hover:shadow-md transition-all duration-200">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            View Events
                                        </Link>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-16 sm:mt-24 lg:mt-0 lg:col-span-6">
                                <div class="bg-white sm:max-w-md sm:w-full sm:mx-auto sm:rounded-2xl sm:shadow-2xl sm:overflow-hidden lg:mx-0 lg:max-w-none">
                                    <div class="bg-gradient-to-br from-indigo-600 to-violet-600 px-6 py-8 sm:p-10">
                                        <div class="grid grid-cols-2 gap-6">
                                            <div class="text-center">
                                                <div class="text-3xl sm:text-4xl font-bold text-white">{{ isLoading ? '...' : stats.total_alumni }}</div>
                                                <div class="mt-1 text-sm text-indigo-100">Alumni</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-3xl sm:text-4xl font-bold text-white">{{ isLoading ? '...' : stats.programs }}</div>
                                                <div class="mt-1 text-sm text-indigo-100">Programs</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-3xl sm:text-4xl font-bold text-white">{{ isLoading ? '...' : stats.upcoming_events }}</div>
                                                <div class="mt-1 text-sm text-indigo-100">Upcoming Events</div>
                                            </div>
                                            <div class="text-center">
                                                <div class="text-3xl sm:text-4xl font-bold text-white">100%</div>
                                                <div class="mt-1 text-sm text-indigo-100">Secure</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="px-6 py-6 sm:px-10 bg-white">
                                        <h3 class="text-sm font-medium text-slate-500 uppercase tracking-wider mb-4">Quick Actions</h3>
                                        <div class="space-y-3">
                                            <Link :href="route('alumni.index')" class="flex items-center justify-between p-3 rounded-lg bg-slate-50 hover:bg-indigo-50 transition-colors group">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center mr-3 group-hover:bg-indigo-200 transition-colors">
                                                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                    </div>
                                                    <span class="text-sm font-medium text-slate-700">Search Alumni</span>
                                                </div>
                                                <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </Link>
                                            <Link :href="route('events.index')" class="flex items-center justify-between p-3 rounded-lg bg-slate-50 hover:bg-indigo-50 transition-colors group">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 rounded-lg bg-violet-100 flex items-center justify-center mr-3 group-hover:bg-violet-200 transition-colors">
                                                        <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                    </div>
                                                    <span class="text-sm font-medium text-slate-700">Upcoming Events</span>
                                                </div>
                                                <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>

        <div class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto">
                    <span class="text-indigo-600 font-semibold tracking-wide uppercase text-sm">Features</span>
                    <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900">
                        Everything you need to manage alumni
                    </h2>
                    <p class="mt-4 text-lg text-slate-500">
                        Our platform provides comprehensive tools to manage your alumni network effectively.
                    </p>
                </div>
                <div class="mt-16 grid gap-8 md:grid-cols-3">
                    <div v-for="feature in features" :key="feature.title" class="relative group">
                        <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 to-violet-500 rounded-2xl opacity-0 group-hover:opacity-20 transition duration-500 blur"></div>
                        <div class="relative p-8 bg-white border border-slate-200 rounded-2xl hover:shadow-xl transition-all duration-300">
                            <div :class="`inline-flex items-center justify-center w-14 h-14 rounded-xl bg-gradient-to-br ${getColorClasses(feature.color)} text-white shadow-lg mb-6`">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.icon" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-3">{{ feature.title }}</h3>
                            <p class="text-slate-500 leading-relaxed">{{ feature.description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="upcomingEvents.length > 0" class="bg-gradient-to-b from-slate-50 to-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <span class="text-indigo-600 font-semibold tracking-wide uppercase text-sm">Events</span>
                    <h2 class="mt-3 text-3xl font-extrabold text-slate-900">Upcoming Events</h2>
                    <p class="mt-2 text-slate-500">Join our upcoming alumni events and reconnect with your network.</p>
                </div>
                <div class="grid gap-8 lg:grid-cols-3">
                    <div v-for="event in upcomingEvents.slice(0, 3)" :key="event.id" class="group bg-white rounded-2xl shadow-sm hover:shadow-xl border border-slate-200 overflow-hidden transition-all duration-300">
                        <div class="h-2 bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 capitalize">
                                    {{ event.type.replace('_', ' ') }}
                                </span>
                                <span class="text-sm text-slate-400">{{ new Date(event.start_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">{{ event.title }}</h3>
                            <p class="text-slate-500 text-sm line-clamp-2 mb-4">{{ event.description }}</p>
                            <Link :href="route('events.show', event.id)" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                View Details
                                <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </Link>
                        </div>
                    </div>
                </div>
                <div class="mt-12 text-center">
                    <Link :href="route('events.index')" class="inline-flex items-center px-6 py-3 border border-slate-200 text-base font-medium rounded-xl text-slate-700 bg-white hover:bg-slate-50 shadow-sm hover:shadow-md transition-all duration-200">
                        View All Events
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </Link>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
