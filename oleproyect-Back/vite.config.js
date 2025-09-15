import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                //add
                'resources/sass/index.scss',
                'resources/sass/web_shopDetail.scss',
                'resources/sass/login.scss',
                'resources/sass/whatsApp.scss',
                'resources/sass/customise_01.scss',
                'resources/sass/web_about.scss',
                'resources/sass/web_contact.scss',
                'resources/sass/web_gallery.scss',

                'resources/js/web_shopDetail.js',
                'resources/js/web_contact.js',
                'resources/js/customise_01.js',

            ],
            refresh: true,
        }),
    ],
//   build: {
//         outDir: '../../public_html/build', // Ruta relativa desde la carpeta de Laravel
//     },

});
