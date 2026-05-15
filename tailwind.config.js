import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Playfair Display', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                primary: {
                    DEFAULT: '#C8941A',
                    50:  '#FBF6E9',
                    100: '#F5E9C7',
                    200: '#EBD38E',
                    300: '#DFBA55',
                    400: '#D4A424',
                    500: '#C8941A',
                    600: '#A87815',
                    700: '#875E10',
                    800: '#65450B',
                    900: '#432D07',
                },
                secondary: {
                    DEFAULT: '#334155',
                    50:  '#F8FAFC',
                    100: '#F1F5F9',
                    200: '#E2E8F0',
                    300: '#CBD5E1',
                    400: '#94A3B8',
                    500: '#64748B',
                    600: '#475569',
                    700: '#334155',
                    800: '#1E293B',
                    900: '#0F172A',
                },
                cream: {
                    DEFAULT: '#FAF8F3',
                    dark: '#F0EBE1',
                },
                accent: '#C8941A',
                success: '#10B981',
                error:   '#EF4444',
                warning: '#F59E0B',
            },
            boxShadow: {
                card: '0 1px 3px 0 rgb(0 0 0 / 0.06), 0 1px 2px -1px rgb(0 0 0 / 0.06)',
            },
        },
    },

    plugins: [forms],
};
