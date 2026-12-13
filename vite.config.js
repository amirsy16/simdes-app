import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/warga.css', 'resources/js/warga.js', 'resources/css/filament/panel/theme.css'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
