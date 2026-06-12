import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'pch-navy': {
                    DEFAULT: '#001d3d',
                    light: '#1a3250',
                    dark: '#001429',
                },
                'pch-grey': {
                    DEFAULT: '#8e9196',
                    light: '#aeb1b6',
                    dark: '#6e7176',
                },
            },
        },
    },
    plugins: [],
};
