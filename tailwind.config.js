import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        "./resources/**/*.js",
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'stormy-teal': '#16697A',
                'pacific-blue': '#489FB5',
                'sky-blue': '#82C0CC',
                'alabaster-grey': '#EDE7E3',
                'amber-glow': '#FFA62B',
            },
        },
    },

    plugins: [forms],
};
