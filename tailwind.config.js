import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.{vue,js,ts}',
    ],
    theme: {
        extend: {
            colors: {
                // Paleta EXATA do HTML original (stitch_fansrangers_portal_araluen)
                surface: '#16130b',
                'surface-dim': '#16130b',
                'surface-bright': '#3d392f',
                'surface-variant': '#38342b',
                'surface-container-lowest': '#110e07',
                'surface-container-low': '#1e1b13',
                'surface-container': '#231f17',
                'surface-container-high': '#2d2a21',
                'surface-container-highest': '#38342b',
                background: '#16130b',
                'on-background': '#eae2d4',
                'on-surface': '#eae2d4',
                'on-surface-variant': '#c2c8c2',
                outline: '#8c928d',
                'outline-variant': '#424844',
                primary: '#e9c176',
                'on-primary': '#412d00',
                'primary-container': '#604403',
                'on-primary-container': '#dab36a',
                'primary-fixed': '#ffdea5',
                'primary-fixed-dim': '#e9c176',
                'on-primary-fixed': '#261900',
                secondary: '#adcebc',
                'on-secondary': '#193629',
                'secondary-container': '#1b382b',
                'on-secondary-container': '#82a291',
                'secondary-fixed': '#c9ead7',
                tertiary: '#e3bfb0',
                'on-tertiary': '#422b21',
                'tertiary-container': '#442d23',
                'on-tertiary-container': '#b49486',
                'tertiary-fixed': '#ffdbcc',
                error: '#ffb4ab',
                'on-error': '#690005',
                'error-container': '#93000a',
            },
            fontFamily: {
                serif: ['Playfair Display', 'Newsreader', 'Georgia', 'serif'],
                display: ['Playfair Display', 'Newsreader', 'Georgia', 'serif'],
                sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [forms],
};
