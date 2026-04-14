<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, watch, inject } from 'vue';

const route = inject('route');

const props = defineProps({
    events: Object,
    filters: Object,
    eventTypes: Array,
    meta: Object,
});

const type = ref(props.filters?.type || '');
const status = ref(props.filters?.status || '');

watch([type, status], () => {
    router.get(route('events.index'), {
        type: type.value,
        status: status.value,
    }, {
        preserveState: true,
        replace: true,
    });
});

const clearFilters = () => {
    type.value = '';
    status.value = '';
    router.get(route('events.index'), {}, {
        preserveState: true,
        replace: true,
    });
};

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="min-h-screen bg-slate-50">
            <div class="bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-slate-900">Events</h1>
                            <p class="mt-1 text-slate-500">Discover and join upcoming alumni events.</p>
                        </div>
                        <Link v-if="$page.props.auth.user?.is_admin" :href="route('events.create')" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create Event
                        </Link>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Filters</h2>
                        </div>
                        <button
                            @click="clearFilters"
                            v-if="type || status"
                            class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center"
                        >
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Clear all
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Event Type</label>
                            <select
                                v-model="type"
                                class="block w-full px-3 py-2 border border-slate-200 rounded-lg leading-5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors"
                            >
                                <option value="">All Types</option>
                                <option v-for="t in eventTypes" :key="t" :value="t">{{ t.replace('_', ' ') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                            <select
                                v-model="status"
                                class="block w-full px-3 py-2 border border-slate-200 rounded-lg leading-5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors"
                            >
                                <option value="">All Events</option>
                                <option value="upcoming">Upcoming</option>
                                <option value="past">Past</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div v-if="events.data.length === 0" class="text-center py-16 bg-white rounded-2xl shadow-sm border border-slate-200">
                    <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-slate-900">No events found</h3>
                    <p class="mt-1 text-sm text-slate-500">Try adjusting your filters or check back later.</p>
                </div>

                <div v-else class="grid gap-6 lg:grid-cols-2 xl:grid-cols-3">
                    <div v-for="event in events.data" :key="event.id" class="group bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg transition-all duration-300">
                        <div class="h-2 bg-gradient-to-r from-indigo-500 to-violet-500"></div>
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 capitalize border border-indigo-100">
                                    {{ event.type.replace('_', ' ') }}
                                </span>
                                <span v-if="event.is_virtual" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    Virtual
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">{{ event.title }}</h3>
                            <p class="text-sm text-slate-500 line-clamp-2 mb-4">{{ event.description }}</p>
                            <div class="space-y-2">
                                <div class="flex items-center text-sm text-slate-600">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center mr-3">
                                        <svg class="h-4 w-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <span>{{ formatDate(event.start_date) }}</span>
                                </div>
                                <div class="flex items-center text-sm text-slate-600">
                                    <div class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center mr-3">
                                        <svg class="h-4 w-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <span>{{ event.location }}</span>
                                </div>
                                <div v-if="event.registration_fee > 0" class="flex items-center text-sm text-slate-600">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center mr-3">
                                        <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <span class="font-medium text-amber-600">${{ event.registration_fee }}</span>
                                </div>
                            </div>
                            <div class="mt-6">
                                <Link :href="route('events.show', event.id)" class="w-full inline-flex justify-center items-center py-2.5 px-4 border border-transparent text-sm font-medium rounded-xl text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 shadow-md hover:shadow-lg transition-all duration-200">
                                    View Details
                                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="events.data.length > 0" class="mt-8 flex justify-center">
                    <div class="flex space-x-2">
                        <template v-for="(link, index) in events.links" :key="index">
                            <Link
                                v-if="link.url && !isNaN(parseInt(link.label))"
                                :href="link.url"
                                :class="[
                                    link.active ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200',
                                    'relative inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors'
                                ]"
                            >
                                {{ link.label }}
                            </Link>
                            <span
                                v-else-if="!isNaN(parseInt(link.label))"
                                class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-slate-400 bg-slate-100 rounded-lg cursor-not-allowed"
                            >
                                {{ link.label }}
                            </span>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
