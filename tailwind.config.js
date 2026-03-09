import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'blue-primary': '#1e40af',
                'blue-secondary': '#3b82f6',
                'blue-light': '#60a5fa',
                'blue-lighter': '#93c5fd',
                'blue-dark': '#1e3a8a',
            }
        },
    },
    plugins: [forms],
};
