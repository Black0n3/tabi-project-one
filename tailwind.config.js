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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', ...defaultTheme.fontFamily.serif],
                // Javna stranica projekta
                body: ['Manrope', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                // --- Javna stranica projekta (Plješevička): terakota fasada, opeka, vrt ---
                cream: { DEFAULT: '#F4EEE5', 50: '#FAF7F2' },
                sand: { DEFAULT: '#E7DDCF', deep: '#D5C6B1' },
                soot: { DEFAULT: '#1E1714', 900: '#151010', 800: '#2A211D', 700: '#3B2F29', 600: '#5A4A40' },
                clay: { DEFAULT: '#B5502F', light: '#D46E49', dark: '#8C3A20', soft: '#F0D8CB' },
                leaf: { DEFAULT: '#5E7A3C', light: '#93B567' },
                ochre: '#D39A3B',
                // --- Admin panel ---
                navy: {
                    950: '#06122B',
                    900: '#0A1E45',
                    800: '#0E2A5F',
                    700: '#15367A',
                },
                brand: {
                    DEFAULT: '#0F3F9E',
                    dark: '#0B3380',
                    light: '#E9EFFB',
                    soft: '#D6E2F8',
                    sky: '#7FB0FF',
                },
                ink: {
                    DEFAULT: '#0B1B3A',
                    soft: '#4A5873',
                    faint: '#7B879E',
                },
                line: {
                    DEFAULT: '#E3E8F0',
                    strong: '#CBD5E3',
                },
                mist: '#F5F7FB',
            },
            boxShadow: {
                card: '0 1px 2px rgba(10,30,69,.04), 0 8px 24px -12px rgba(10,30,69,.12)',
                lift: '0 18px 40px -18px rgba(10,30,69,.28)',
            },
        },
    },

    plugins: [forms],
};
