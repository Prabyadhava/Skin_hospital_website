import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Manrope', { weights: [400, 500, 600], optimizedFallbacks: false, preload: [{ weight: 400 }] }),
                bunny('Playfair Display', {
                    weights: [400],
                    optimizedFallbacks: false,
                    styles: ['normal', 'italic'],
                    preload: [{ weight: 400 }],
                }),
            ],
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
