import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/tokens.css',
                'resources/css/base.css',
                'resources/css/app.css',
                'resources/css/auth.css',
                'resources/css/layouts.css',
                'resources/css/dashboard_admin.css',
                'resources/css/dashboard_seller.css',
                'resources/css/dashboard_user.css',
                'resources/css/usermanager.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
