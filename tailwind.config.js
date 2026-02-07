import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
            },
            colors: {
                navy: {
                    900: '#0a1931',
                    800: '#1a237e',
                    700: '#283593',
                    600: '#3949ab',
                    500: '#5c6bc0',
                    400: '#7986cb',
                    300: '#9fa8da',
                    200: '#c5cae9',
                    100: '#e8eaf6',
                    50: '#f3f4f9',
                }
            }
        },
    },
    plugins: [],
}
