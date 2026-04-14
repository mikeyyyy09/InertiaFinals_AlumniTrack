<script setup>
import { Link, Head, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    title: String,
    meta: Object,
});

const page = usePage();
const showingNavigationDropdown = ref(false);
const showingUserDropdown = ref(false);
const pageTitle = computed(() => props.title || 'AlumniTrack');

const currentRoute = computed(() => page.url);
const isActive = (path) => currentRoute.value === path || currentRoute.value.startsWith(path + '/');

const userInitials = computed(() => {
    const user = page.props.auth.user;
    if (!user?.name) return '?';
    return user.name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
});
</script>

<template>
    <Head :title="pageTitle">
        <meta v-if="meta?.description" head-key="description" name="description" :content="meta.description" />
        <meta v-if="meta?.keywords" head-key="keywords" name="keywords" :content="meta.keywords" />
    </Head>

    <div class="min-h-screen bg-slate-50">
        <nav class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <Link :href="route('home')" class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">AlumniTrack</span>
                            </Link>
                        </div>
                        <div class="hidden space-x-1 sm:-my-px sm:ml-8 sm:flex">
                            <Link :href="route('home')" :class="[isActive('/') && !isActive('/alumni') && !isActive('/events') && !isActive('/engagements') ? 'border-indigo-500 text-slate-900 bg-slate-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 hover:bg-slate-50/50', 'inline-flex items-center px-3 py-2 rounded-md text-sm font-medium border-b-2 transition-all duration-200']">
                                Home
                            </Link>
                            <Link :href="route('alumni.index')" :class="[isActive('/alumni') ? 'border-indigo-500 text-slate-900 bg-slate-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 hover:bg-slate-50/50', 'inline-flex items-center px-3 py-2 rounded-md text-sm font-medium border-b-2 transition-all duration-200']">
                                Alumni
                            </Link>
                            <Link :href="route('events.index')" :class="[isActive('/events') ? 'border-indigo-500 text-slate-900 bg-slate-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 hover:bg-slate-50/50', 'inline-flex items-center px-3 py-2 rounded-md text-sm font-medium border-b-2 transition-all duration-200']">
                                Events
                            </Link>
                            <Link v-if="$page.props.auth.user?.is_admin" :href="route('engagements.index')" :class="[isActive('/engagements') ? 'border-indigo-500 text-slate-900 bg-slate-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300 hover:bg-slate-50/50', 'inline-flex items-center px-3 py-2 rounded-md text-sm font-medium border-b-2 transition-all duration-200']">
                                Engagements
                            </Link>
                        </div>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <div v-if="$page.props.auth.user" class="flex items-center space-x-4">
                            <Link :href="route('dashboard')" :class="[isActive('/dashboard') ? 'text-indigo-600' : 'text-slate-500 hover:text-slate-700', 'text-sm font-medium transition-colors']">
                                Dashboard
                            </Link>
                            <div class="relative">
                                <button @click="showingUserDropdown = !showingUserDropdown" class="flex items-center space-x-3 focus:outline-none">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 flex items-center justify-center text-white text-sm font-medium">
                                        {{ userInitials }}
                                    </div>
                                    <span class="text-sm font-medium text-slate-700">{{ $page.props.auth.user.name }}</span>
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div v-if="showingUserDropdown" @click.away="showingUserDropdown = false" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                                    <Link :href="route('dashboard')" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-indigo-600">
                                        Dashboard
                                    </Link>
                                    <div class="border-t border-slate-100 my-1"></div>
                                    <Link :href="route('logout')" method="post" as="button" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        Sign out
                                    </Link>
                                </div>
                            </div>
                        </div>
                        <div v-else class="flex items-center space-x-4">
                            <Link :href="route('login')" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors">
                                Sign in
                            </Link>
                            <Link :href="route('register')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 shadow-sm hover:shadow transition-all duration-200">
                                Get Started
                            </Link>
                        </div>
                    </div>
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-slate-500 hover:bg-slate-100 focus:outline-none transition-colors">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div :class="{'block': showingNavigationDropdown, 'hidden': !showingNavigationDropdown}" class="sm:hidden bg-white border-t border-slate-100">
                <div class="pt-2 pb-3 space-y-1 px-4">
                    <Link :href="route('home')" :class="[isActive('/') ? 'bg-indigo-50 text-indigo-700 border-l-4 border-indigo-500' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border-l-4 border-transparent', 'block pl-3 pr-4 py-2 text-base font-medium rounded-r-lg transition-colors']">
                        Home
                    </Link>
                    <Link :href="route('alumni.index')" :class="[isActive('/alumni') ? 'bg-indigo-50 text-indigo-700 border-l-4 border-indigo-500' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border-l-4 border-transparent', 'block pl-3 pr-4 py-2 text-base font-medium rounded-r-lg transition-colors']">
                        Alumni
                    </Link>
                    <Link :href="route('events.index')" :class="[isActive('/events') ? 'bg-indigo-50 text-indigo-700 border-l-4 border-indigo-500' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border-l-4 border-transparent', 'block pl-3 pr-4 py-2 text-base font-medium rounded-r-lg transition-colors']">
                        Events
                    </Link>
                </div>
                <div v-if="$page.props.auth.user" class="border-t border-slate-200 pt-4 pb-4 px-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 flex items-center justify-center text-white font-medium">
                            {{ userInitials }}
                        </div>
                        <div class="ml-3">
                            <div class="text-base font-medium text-slate-800">{{ $page.props.auth.user.name }}</div>
                            <div class="text-sm font-medium text-slate-500">{{ $page.props.auth.user.email }}</div>
                        </div>
                    </div>
                    <div class="mt-3 space-y-1">
                        <Link :href="route('dashboard')" class="block px-4 py-2 text-base font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-50 rounded-lg">Dashboard</Link>
                        <Link :href="route('logout')" method="post" as="button" class="block w-full text-left px-4 py-2 text-base font-medium text-red-600 hover:bg-red-50 rounded-lg">Sign out</Link>
                    </div>
                </div>
            </div>
        </nav>

        <main class="min-h-[calc(100vh-4rem-5rem)]">
            <slot />
        </main>

        <footer class="bg-white border-t border-slate-200">
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center space-x-2 mb-4 md:mb-0">
                        <div class="w-6 h-6 bg-gradient-to-br from-indigo-600 to-violet-600 rounded-md flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <span class="text-slate-600 font-medium">AlumniTrack</span>
                    </div>
                    <p class="text-slate-400 text-sm">
                        &copy; {{ new Date().getFullYear() }} AlumniTrack. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>
</template>
