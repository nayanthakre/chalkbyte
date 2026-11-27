import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#0866F5',
                    blue: '#0866F5',
                    bright: '#1479FF',
                    navy: '#101E50',
                    heading: '#0B1745',
                    body: '#52658F',
                    lightBg: '#EFF6FF',
                    softGradient: '#EAF3FF',
                    border: '#DFEAFF',
                    inputBorder: '#DCE8FF',
                    green: '#16C784',
                    yellow: '#FFC928',
                },
            },
            boxShadow: {
                'soft-blue': '0 12px 35px -5px rgba(8, 102, 245, 0.08), 0 4px 12px -2px rgba(8, 102, 245, 0.04)',
                'soft-card': '0 10px 30px rgba(16, 30, 80, 0.04), 0 1px 3px rgba(16, 30, 80, 0.02)',
                'soft-hover': '0 20px 40px rgba(8, 102, 245, 0.12)',
                'button-glow': '0 10px 25px -4px rgba(20, 121, 255, 0.45)',
                'faq-active': '0 12px 30px rgba(8, 102, 245, 0.08)',
                'phone-3d': '0 30px 70px -15px rgba(11, 23, 69, 0.25), 0 15px 30px -10px rgba(8, 102, 245, 0.15)',
            },
            borderRadius: {
                '22': '22px',
                '24': '24px',
                '25': '25px',
                '26': '26px',
                '30': '30px',
            },
            maxWidth: {
                'page': '1500px',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                'float-slow': {
                    '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                    '50%': { transform: 'translateY(-14px) rotate(2deg)' },
                },
                'pulse-soft': {
                    '0%, 100%': { opacity: '1' },
                    '50%': { opacity: '0.85' },
                }
            },
            animation: {
                float: 'float 4s ease-in-out infinite',
                'float-slow': 'float-slow 6s ease-in-out infinite',
                'pulse-soft': 'pulse-soft 3s ease-in-out infinite',
            }
        },
    },

    plugins: [forms],
};
