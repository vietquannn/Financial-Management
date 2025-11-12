import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // Sửa dòng input này
            input: [
                'resources/css/app.css', 
                'resources/css/custom-auth.css', // Thêm dòng này
                'resources/js/app.js'
            ],
            refresh: true,
        }),
    ],
});