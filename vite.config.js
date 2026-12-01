import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
export default defineConfig({
    plugins: [
        vue(),
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/edux-base.css',
                'resources/css/home-w3.css',
                'resources/css/course-lp-base.css',
                'resources/js/app.js',
                'resources/js/admin/app.js',
            ],
            refresh: true,
        }),
    ],
});
