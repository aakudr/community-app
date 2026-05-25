/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                black: '#000000',
                white: '#FFFFFF',
            },
            fontFamily: {
                serif: ['"Playfair Display"', 'Georgia', 'serif'],
            },
            borderRadius: {
                none: '0',
            },
        },
    },
    plugins: [],
};
