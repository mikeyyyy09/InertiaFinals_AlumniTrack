<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, watch, inject } from 'vue';

const route = inject('route');

const props = defineProps({
    engagements: Object,
    filters: Object,
    engagementTypes: Array,
    meta: Object,
});

const type = ref(props.filters?.type || '');

watch(type, () => {
    router.get(route('engagements.index'), {
        type: type.value,
    }, {
        preserveState: true,
        replace: true,
    });
});

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    });
};

const confirmDelete = (id) => {
    if (confirm('Are you sure you want to delete this engagement?')) {
        router.delete(route('engagements.destroy', id));
    }
};
</script>

<template>
    <MainLayout :title="meta?.title" :meta="meta">
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-semibold text-gray-900">Engagement Tracking</h1>
                    <Link :href="route('engagements.create')" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                        Record Engagement
                    </Link>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="bg-white shadow rounded-lg p-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Filter by Type</label>
                        <select
                            v-model="type"
                            class="mt-1 block w-64 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="">All Types</option>
                            <option v-for="t in engagementTypes" :key="t" :value="t">{{ t.replace('_', ' ') }}</option>
                        </select>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alumni</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="engagement in engagements.data" :key="engagement.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ engagement.alumnus?.first_name }} {{ engagement.alumnus?.last_name }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">
                                            {{ engagement.type.replace('_', ' ') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ engagement.title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(engagement.engagement_date) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ engagement.value ? '$' + engagement.value : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="[
                                            engagement.status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800',
                                            'px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full'
                                        ]">
                                            {{ engagement.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <Link :href="route('engagements.edit', engagement.id)" class="text-yellow-600 hover:text-yellow-900 mr-3">Edit</Link>
                                        <button
                                            @click="confirmDelete(engagement.id)"
                                            class="text-red-600 hover:text-red-900"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700">
                                Showing {{ engagements.from }} to {{ engagements.to }} of {{ engagements.total }} results
                            </div>
                            <div class="flex space-x-2">
                                <Link
                                    v-for="link in engagements.links"
                                    :key="link.label"
                                    :href="link.url"
                                    :class="[
                                        link.active ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50',
                                        'relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md'
                                    ]"
                                    v-html="link.label"
                                    preserve-state
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
