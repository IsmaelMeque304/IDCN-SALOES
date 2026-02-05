import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/saloes.css',
                'resources/css/servico.css',
                'resources/js/app.js',
                'resources/js/saloes.js',
                'resources/js/servico.js'
            ],
            refresh: true,
        }),
    ],
});
