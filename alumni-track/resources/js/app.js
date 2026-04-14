import './bootstrap';
import { createApp, h } from 'vue';
import { createInertiaApp, Head, Link, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

const appName = import.meta.env.VITE_APP_NAME || 'AlumniTrack';

// Simple route helper
const routes = {
    'home': '/',
    'about': '/about',
    'login': '/login',
    'register': '/register',
    'logout': '/logout',
    'dashboard': '/dashboard',
    'alumni.index': '/alumni',
    'alumni.create': '/alumni/create',
    'alumni.store': '/alumni',
    'alumni.show': (id) => `/alumni/${id}`,
    'alumni.edit': (id) => `/alumni/${id}/edit`,
    'alumni.update': (id) => `/alumni/${id}`,
    'alumni.destroy': (id) => `/alumni/${id}`,
    'events.index': '/events',
    'events.create': '/events/create',
    'events.store': '/events',
    'events.show': (id) => `/events/${id}`,
    'events.edit': (id) => `/events/${id}/edit`,
    'events.update': (id) => `/events/${id}`,
    'events.destroy': (id) => `/events/${id}`,
    'events.register': (id) => `/events/${id}/register`,
    'events.cancel': (id) => `/events/${id}/cancel`,
    'engagements.index': '/engagements',
    'engagements.create': '/engagements/create',
    'engagements.store': '/engagements',
    'engagements.show': (id) => `/engagements/${id}`,
    'engagements.edit': (id) => `/engagements/${id}/edit`,
    'engagements.update': (id) => `/engagements/${id}`,
    'engagements.destroy': (id) => `/engagements/${id}`,
};

const route = (name, params = null) => {
    const routeDef = routes[name];
    if (!routeDef) return '/';
    if (typeof routeDef === 'function') {
        return routeDef(params);
    }
    return routeDef;
};

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });
        app.use(plugin)
            .component('Head', Head)
            .component('Link', Link);
        
        // Make route available globally
        app.config.globalProperties.route = route;
        app.provide('route', route);
        
        return app.mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

// Export for manual import if needed
export { route };
