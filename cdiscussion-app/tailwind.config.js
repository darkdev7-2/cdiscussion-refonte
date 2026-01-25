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
                primary: {
                    DEFAULT: '#337ab7',
                    50: '#f2f7fc',
                    100: '#e1eff8',
                    200: '#c6e0f2',
                    300: '#9ec6e9',
                    400: '#70a5dd',
                    500: '#4e86cf',
                    600: '#337ab7', // Legacy Brand Color
                    700: '#2a629d',
                    800: '#265181',
                    900: '#234468',
                },
                secondary: '#999999',
            },
        },
    },

    plugins: [forms],
};
