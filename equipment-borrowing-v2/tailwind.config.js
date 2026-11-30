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
                sans: ['Roboto', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: { DEFAULT: '#0162e8', dark: '#0150c0' },
                ink: '#031b4e',
                navy: '#0B2A5B',
                canvas: '#eef1fb',
            },
            boxShadow: {
                card: '0 4px 16px rgba(3, 27, 78, 0.08)',
            },
        },
    },

    plugins: [forms],
};
