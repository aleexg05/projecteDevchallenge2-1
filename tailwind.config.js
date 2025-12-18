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
                page: '#F6F7F9',
                card: '#FFFFFF',
                text: '#0F1724',
                primary: '#2563EB',
                'primary-text': '#FFFFFF',
                'btn-default': '#FFFFFF',
                'btn-default-text': '#0F1724',
                select: '#F2F4F7',
                border: 'rgba(15,23,36,0.06)',
                shadow: 'rgba(15,23,36,0.04)',
                success: '#E6F4EA',
                danger: '#FDECEA',
                // Gradients & accents
                'grad-primary-1': '#a78bfa',
                'grad-primary-2': '#60a5fa',
                'grad-primary-08': 'rgba(167,139,250,0.08)',
                'grad-primary-10': 'rgba(167,139,250,0.1)',
                'grad-primary-12': 'rgba(167,139,250,0.12)',
                'grad-primary-16': 'rgba(167,139,250,0.16)',
                'grad-primary-20': 'rgba(167,139,250,0.2)',
                'grad-alt-1': '#8b5cf6',
                'grad-alt-2': '#3b82f6',
                'accent-yellow': '#ffc107',
                'warning-orange': '#fb923c',
                'danger-strong': '#ef4444',
                'danger-20': 'rgba(239, 68, 68, 0.2)',
                'success-strong': '#22c55e',
            },
        },
    },

    plugins: [forms],
};
