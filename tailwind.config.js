import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';
import flowbite from 'flowbite/plugin';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Enums/*.php',
        './node_modules/flowbite/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                // azul marino
                brand: {
                    50: '#f0f4fa', 100: '#dde6f3', 200: '#bfd0e8', 300: '#93b0d7', 400: '#6289c2',
                    500: '#416bad', 600: '#305494', 700: '#284478', 800: '#233a63', 900: '#1f3253', 950: '#141f36',
                },
                // terracota
                clay: {
                    50: '#fbf5f1', 100: '#f5e6dc', 200: '#eaccb9', 300: '#dca98d', 400: '#cc8060',
                    500: '#bd6343', 600: '#a54f35', 700: '#883f2c', 800: '#6f3528', 900: '#5c2e25', 950: '#321511',
                },
                sand: { 50: '#faf8f4', 100: '#f4f0e8', 200: '#e9e2d4' },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                serif: ['Fraunces', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms, typography, flowbite({ charts: true })],
};
