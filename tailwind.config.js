import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                dark: {
                    base: '#0B0C16',
                    surface: '#121322',
                    card: '#161729',
                    'card-hover': '#1C1E34',
                    element: '#1E2036',
                    'element-hover': '#262944',
                    border: '#262942',
                    'border-light': '#323656',
                    pink: '#EC4899',
                    'pink-hover': '#DB2777',
                    'pink-glow': 'rgba(236, 72, 153, 0.35)',
                    purple: '#8B5CF6',
                    muted: '#8A8DAB',
                    subtext: '#686B8A',
                },
            },
            boxShadow: {
                'dark-card': '0 10px 30px -10px rgba(0, 0, 0, 0.5), 0 0 1px 1px rgba(255, 255, 255, 0.05)',
                'pink-glow': '0 0 25px -3px rgba(236, 72, 153, 0.45)',
                'purple-glow': '0 0 30px -5px rgba(139, 92, 246, 0.3)',
            },
        },
    },

    plugins: [forms],
};
