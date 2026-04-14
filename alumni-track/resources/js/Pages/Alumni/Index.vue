<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, watch, inject } from 'vue';
import { debounce } from 'lodash';

const route = inject('route');

const props = defineProps({
    alumni: Object,
    filters: Object,
    meta: Object,
});

const search = ref(props.filters?.search || '');
const graduationYear = ref(props.filters?.graduation_year || '');
const program = ref(props.filters?.program || '');
const employmentStatus = ref(props.filters?.employment_status || '');

const debouncedSearch = debounce(() => {
    router.get(route('alumni.index'), {
        search: search.value,
        graduation_year: graduationYear.value,
        program: program.value,
        employment_status: employmentStatus.value,
    }, {
        preserveState: true,
        replace: true,
    });
}, 300);

watch([search, graduationYear, program, employmentStatus], debouncedSearch);

const clearFilters = () => {
    search.value = '';
    graduationYear.value = '';
    program.value = '';
    employmentStatus.value = '';
    router.get(route('alumni.index'), {}, {
        preserveState: true,
        replace: true,
    });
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
        <div class="min-h-screen bg-slate-50">
            <div class="bg-white border-b border-slate-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold text-slate-900">Alumni Directory</h1>
                            <p class="mt-1 text-slate-500">Browse and connect with fellow alumni.</p>
                        </div>
                        <Link v-if="$page.props.auth.user?.is_admin" :href="route('alumni.create')" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Alumni
                        </Link>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-slate-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Filters</h2>
                        </div>
                        <button
                            @click="clearFilters"
                            v-if="search || graduationYear || program || employmentStatus"
                            class="text-sm text-indigo-600 hover:text-indigo-800 font-medium flex items-center"
                        >
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Clear all
                        </button>
                    </div>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input
                                    v-model="search"
                                    type="text"
                                    placeholder="Search by name, company..."
                                    class="block w-full pl-10 pr-10 py-2 border border-slate-200 rounded-lg leading-5 bg-white placeholder-slate-400 focus:outline-none focus:placeholder-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors"
                                />
                                <div v-if="search" class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <button @click="search = ''" class="text-slate-400 hover:text-slate-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Graduation Year</label>
                            <input
                                v-model="graduationYear"
                                type="text"
                                placeholder="e.g., 2020"
                                class="block w-full px-3 py-2 border border-slate-200 rounded-lg leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Program</label>
                            <select
                                v-model="program"
                                class="block w-full px-3 py-2 border border-slate-200 rounded-lg leading-5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors"
                            >
                                <option value="">All Programs</option>
                                <option v-for="prog in programs" :key="prog" :value="prog">{{ prog }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Employment Status</label>
                            <select
                                v-model="employmentStatus"
                                class="block w-full px-3 py-2 border border-slate-200 rounded-lg leading-5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors"
                            >
                                <option value="">All Statuses</option>
                                <option v-for="status in employmentStatuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Program</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Graduation</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Current Role</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-200">
                                <tr v-if="alumni.data.length === 0">
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <h3 class="mt-4 text-lg font-medium text-slate-900">No alumni found</h3>
                                        <p class="mt-1 text-sm text-slate-500">Try adjusting your search filters.</p>
                                    </td>
                                </tr>
                                <tr v-for="alumnus in alumni.data" :key="alumnus.id" class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-400 to-violet-400 flex items-center justify-center text-white font-medium shadow-sm">
                                                {{ alumnus.first_name[0] }}{{ alumnus.last_name[0] }}
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-semibold text-slate-900">{{ alumnus.first_name }} {{ alumnus.last_name }}</div>
                                                <div class="text-sm text-slate-500">{{ alumnus.email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600">{{ alumnus.degree_program }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                            {{ alumnus.graduation_year }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-slate-900">{{ alumnus.job_title || '—' }}</div>
                                        <div class="text-sm text-slate-500">{{ alumnus.current_company || '—' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="[
                                            alumnus.employment_status === 'employed' ? 'bg-emerald-100 text-emerald-800' :
                                            alumnus.employment_status === 'self_employed' ? 'bg-blue-100 text-blue-800' :
                                            alumnus.employment_status === 'studying' ? 'bg-amber-100 text-amber-800' :
                                            'bg-slate-100 text-slate-800',
                                            'px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full capitalize'
                                        ]">
                                            {{ alumnus.employment_status.replace('_', ' ') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-3">
                                            <Link :href="route('alumni.show', alumnus.id)" class="text-indigo-600 hover:text-indigo-800 font-medium">
                                                View
                                            </Link>
                                            <Link v-if="$page.props.auth.user?.is_admin || $page.props.auth.user?.id === alumnus.user_id" :href="route('alumni.edit', alumnus.id)" class="text-slate-400 hover:text-slate-600">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-slate-50 px-6 py-4 border-t border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-slate-600">
                                Showing <span class="font-medium">{{ alumni.from }}</span> to <span class="font-medium">{{ alumni.to }}</span> of <span class="font-medium">{{ alumni.total }}</span> results
                            </div>
                            <div class="flex space-x-2">
                                <template v-for="(link, index) in alumni.links" :key="index">
                                    <Link
                                        v-if="link.url && !isNaN(parseInt(link.label))"
                                        :href="link.url"
                                        :class="[
                                            link.active ? 'bg-indigo-600 text-white shadow-sm' : 'bg-white text-slate-700 hover:bg-slate-50 border border-slate-200',
                                            'relative inline-flex items-center px-3 py-1.5 text-sm font-medium rounded-lg transition-colors'
                                        ]"
                                    >
                                        {{ link.label }}
                                    </Link>
                                    <span
                                        v-else-if="!isNaN(parseInt(link.label))"
                                        class="relative inline-flex items-center px-3 py-1.5 text-sm font-medium text-slate-400 bg-slate-100 rounded-lg cursor-not-allowed"
                                    >
                                        {{ link.label }}
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
