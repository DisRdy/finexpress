import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/receipt.css',
                'resources/js/app.js',
                'resources/js/receipt-qr.js',
                'resources/js/receipt-generator.js',
            ],
            refresh: true,
        }),
    ],
});
