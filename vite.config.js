import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/styles.css',
                'resources/js/script.js',
                'resources/css/youtube-style.css',
                'resources/css/facebook-style.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
