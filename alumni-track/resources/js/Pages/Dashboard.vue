<script setup>
import { Head } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';
import { inject } from 'vue';

const route = inject('route');

const props = defineProps({
    stats: Object,
    recentAlumni: Array,
    upcomingEvents: Array,
    engagementByType: Array,
    meta: Object,
});

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const statCards = [
    {
        title: 'Total Alumni',
        value: props.stats.total_alumni,
        icon: 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        color: 'indigo',
        link: { text: 'View all alumni', href: 'alumni.index' },
    },
    {
        title: 'Public Profiles',
        value: props.stats.public_profiles,
        subtitle: `${Math.round((props.stats.public_profiles / props.stats.total_alumni) * 100) || 0}% visibility rate`,
        icon: 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
        color: 'emerald',
    },
    {
        title: 'Upcoming Events',
        value: props.stats.upcoming_events,
        icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        color: 'violet',
        link: { text: 'View events', href: 'events.index' },
    },
    {
        title: 'Recent Engagements',
        value: props.stats.recent_engagements,
        subtitle: 'Last 7 days',
        icon: 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
        color: 'amber',
    },
];

const getColorClasses = (color) => {
    const colors = {
        indigo: { bg: 'bg-indigo-500', light: 'bg-indigo-50', text: 'text-indigo-600', gradient: 'from-indigo-500 to-indigo-600' },
        emerald: { bg: 'bg-emerald-500', light: 'bg-emerald-50', text: 'text-emerald-600', gradient: 'from-emerald-500 to-emerald-600' },
        violet: { bg: 'bg-violet-500', light: 'bg-violet-50', text: 'text-violet-600', gradient: 'from-violet-500 to-violet-600' },
        amber: { bg: 'bg-amber-500', light: 'bg-amber-50', text: 'text-amber-600', gradient: 'from-amber-500 to-amber-600' },
    };
    return colors[color] || colors.indigo;
};
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="min-h-screen bg-slate-50">
            <div class="bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-slate-900">Dashboard</h1>
                            <p class="mt-1 text-slate-500">Welcome back! Here's what's happening with your alumni network.</p>
                        </div>
                        <div class="hidden sm:flex space-x-3">
                            <Link :href="route('alumni.create')" v-if="$page.props.auth.user?.is_admin" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Add Alumni
                            </Link>
                            <Link :href="route('events.create')" v-if="$page.props.auth.user?.is_admin" class="inline-flex items-center px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Create Event
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div v-for="card in statCards" :key="card.title" class="group bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg transition-all duration-300">
                        <div class="p-6">
                            <div class="flex items-center">
                                <div :class="`flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-br ${getColorClasses(card.color).gradient} flex items-center justify-center shadow-lg`">
                                    <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="card.icon" />
                                    </svg>
                                </div>
                                <div class="ml-4 flex-1">
                                    <p class="text-sm font-medium text-slate-500">{{ card.title }}</p>
                                    <p class="text-2xl font-bold text-slate-900">{{ card.value }}</p>
                                </div>
                            </div>
                        </div>
                        <div :class="`px-6 py-3 ${getColorClasses(card.color).light} border-t border-slate-100`">
                            <Link v-if="card.link" :href="route(card.link.href)" :class="`text-sm font-medium ${getColorClasses(card.color).text} hover:opacity-80 flex items-center`">
                                {{ card.link.text }}
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </Link>
                            <span v-else class="text-sm text-slate-500">{{ card.subtitle }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-indigo-100 flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-900">Recent Alumni</h3>
                            </div>
                            <Link :href="route('alumni.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                View all
                            </Link>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Program</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Year</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-slate-200">
                                    <tr v-for="alumnus in recentAlumni" :key="alumnus.id" class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-violet-400 flex items-center justify-center text-white text-sm font-medium">
                                                    {{ alumnus.first_name[0] }}{{ alumnus.last_name[0] }}
                                                </div>
                                                <div class="ml-3">
                                                    <Link :href="route('alumni.show', alumnus.id)" class="text-sm font-medium text-slate-900 hover:text-indigo-600 transition-colors">
                                                        {{ alumnus.first_name }} {{ alumnus.last_name }}
                                                    </Link>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ alumnus.degree_program }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                                {{ alumnus.graduation_year }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="recentAlumni.length === 0">
                                        <td colspan="3" class="px-6 py-8 text-center text-slate-500">
                                            No recent alumni to display
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-violet-100 flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-900">Upcoming Events</h3>
                            </div>
                            <Link :href="route('events.index')" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                View all
                            </Link>
                        </div>
                        <div class="divide-y divide-slate-100">
                            <div v-for="event in upcomingEvents" :key="event.id" class="p-6 hover:bg-slate-50 transition-colors">
                                <Link :href="route('events.show', event.id)" class="block">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-slate-900 truncate group-hover:text-indigo-600 transition-colors">
                                                {{ event.title }}
                                            </p>
                                            <p class="mt-1 text-sm text-slate-500 flex items-center">
                                                <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                {{ event.location }}
                                            </p>
                                        </div>
                                        <div class="ml-4 flex-shrink-0">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-violet-100 text-violet-800">
                                                {{ formatDate(event.start_date) }}
                                            </span>
                                        </div>
                                    </div>
                                </Link>
                            </div>
                            <div v-if="upcomingEvents.length === 0" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="mt-2 text-sm text-slate-500">No upcoming events</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
