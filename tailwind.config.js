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
                sans: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                navy: {
                    50: '#EEF4FF',
                    100: '#DAE6FF',
                    200: '#BCD2FF',
                    300: '#8EB4FF',
                    400: '#598AFF',
                    500: '#3361FA',
                    600: '#1D44EE',
                    700: '#1734B8',
                    800: '#132754',
                    900: '#0B1633',
                    950: '#060D21',
                },
            },
            boxShadow: {
                card: '0 1px 2px rgba(6, 13, 33, 0.04), 0 4px 16px -4px rgba(11, 22, 51, 0.06)',
                'card-hover': '0 12px 32px -8px rgba(11, 22, 51, 0.12), 0 2px 6px rgba(6, 13, 33, 0.04)',
                glow: '0 0 0 1px rgba(37, 99, 235, 0.15), 0 8px 24px -4px rgba(37, 99, 235, 0.22)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'float-slow': {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-6px)' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.45s cubic-bezier(0.16, 1, 0.3, 1) both',
                'float-slow': 'float-slow 6s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
