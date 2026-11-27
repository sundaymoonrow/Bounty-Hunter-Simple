import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                display: ['Poppins', ...defaultTheme.fontFamily.sans],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                cream: '#F5F1EA',
                ink: '#1C1917',
            },
            boxShadow: {
                kartu: '0 1px 2px rgba(28, 25, 23, 0.06), 0 8px 24px -12px rgba(28, 25, 23, 0.28)',
                'kartu-lg': '0 2px 4px rgba(28, 25, 23, 0.08), 0 18px 36px -16px rgba(28, 25, 23, 0.38)',
            },
        },
    },

    plugins: [forms],
};