import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const Ziggy = props.initialPage.props.ziggy;
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
        showSpinner: false,
    },
    // Optimizaciones para mejorar el rendimiento
    preserveState: true,
    preserveScroll: true,
    scrollBehavior: 'smooth',
    // Cache de páginas mejorado
    cache: {
        max: 20,
        ttl: 1000 * 60 * 15,
        exclude: ['dashboard']
    },
    // Configuración de lazy loading
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: false });
        return pages[`./Pages/${name}.vue`]();
    },
    // Optimización de assets
    head: {
        titleTemplate: '%s - Tintorería',
        meta: [
            { name: 'viewport', content: 'width=device-width, initial-scale=1, maximum-scale=1' },
            { name: 'description', content: 'Sistema de gestión de tintorería' }
        ]
    }
});
