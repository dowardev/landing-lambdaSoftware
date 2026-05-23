import { createInertiaApp } from '@inertiajs/vue3';
import { createApp } from 'vue'
import i18n from './i18n';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    progress: {
        color: '#4B5563',
    },
    setup({ el, App, props, plugin }) {
        const vueApp = createApp(App, props)
        vueApp.use(plugin)
            .use(i18n)
            .mount(el)
    },
});
