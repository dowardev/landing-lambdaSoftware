import inertia from '@inertiajs/vite';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import { defineConfig } from 'vite';

const plugins = [
    laravel({
        input: ['resources/css/app.css', 'resources/js/app.ts'],
        refresh: true,
        fonts: [
            bunny('Montserrat', { weights: [400, 500, 600, 700] }),
            bunny('Work Sans', { weights: [300, 400, 500, 600, 700] }),
        ],
    }),
    inertia(),
    tailwindcss(),
    vue({
        template: {
            transformAssetUrls: {
                base: null,
                includeAbsolute: false,
            },
        },
    }),
]

if (!process.env.VITE_SKIP_WAYFINDER) {
    plugins.push(wayfinder({ formVariants: true }))
}

export default defineConfig({ plugins })
