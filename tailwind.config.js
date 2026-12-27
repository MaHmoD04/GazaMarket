import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/views/**/*.blade.php'],
    // أسماء الحالات تُركَّب وقت العرض: badge-{status}
    safelist: [{ pattern: /^badge-/ }],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Tajawal', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: { DEFAULT: '#0F4C2E', dark: '#0A3620', soft: '#E9F2EC', line: '#C4DACB' },
                accent: { DEFAULT: '#C2410C', dark: '#9A3412', soft: '#FFF1E7', line: '#FBD0B0' },
                paper: '#F6F7F4',
                line: '#DDE2DB',
                ink: '#18231C',
                muted: '#5A675F',
            },
        },
    },

    plugins: [forms],
};
