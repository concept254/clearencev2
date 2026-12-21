import '../css/app.css';
import 'flag-icons/css/flag-icons.min.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import SiteShell from './Layouts/SiteShell.vue';
import AdminLayout from './Layouts/AdminLayout.vue';
import AuthLayout from './Layouts/AuthLayout.vue';

const pages = import.meta.glob('./Pages/**/*.vue');

createInertiaApp({
    title: (title) => (title ? `${title} | Clearance Central` : 'Clearance Central'),
    resolve: async (name) => {
        const page = (await pages[`./Pages/${name}.vue`]()).default;
        page.layout ??= name.startsWith('Admin/') ? AdminLayout : name.startsWith('Auth/') ? AuthLayout : SiteShell;
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).mount(el);
    },
    progress: { color: '#f59e0b' },
});
