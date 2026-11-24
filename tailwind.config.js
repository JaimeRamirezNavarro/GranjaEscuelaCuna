/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './app/**/*.php',
    './assets/*.js',
    './resources/js/**/*.jsx',
  ],
  theme: {
    extend: {
      colors: {
        // Verde agua / menta (acento principal, como granjaescuela.com)
        primary: {
          50: '#effaf5', 100: '#d9f3e8', 200: '#b6e8d4', 300: '#8cdcbf',
          400: '#5ecdaa', 500: '#2fae8c', 600: '#1e8f72', 700: '#18755e',
          800: '#155c4b', 900: '#11473a', 950: '#0a2b24',
        },
        // Paleta invernal usada por navidad.php
        winter: {
          50: '#f0f7ff', 100: '#e0effe', 200: '#bae0fd', 300: '#7dd3fc',
          400: '#38bdf8', 500: '#0288d1', 600: '#0369a1', 700: '#075985',
          800: '#0c4a6e', 900: '#082f49', 950: '#06253c',
        },
        // Coral (acento secundario)
        secondary: {
          DEFAULT: '#ff7c5a', 50: '#fff2ee', 100: '#ffe3da', 200: '#ffc7b5',
          300: '#ffa78c', 400: '#ff8f70', 500: '#ff7c5a', 600: '#f25f38',
          700: '#cf4a26', 800: '#a53a1f', 900: '#7c2d19', 950: '#451a0d',
        },
      },
      fontFamily: {
        // 'fredoka' = títulos, 'inter' = cuerpo (nombres mantenidos por compatibilidad)
        fredoka: ['Raleway', 'sans-serif'],
        inter: ['Ubuntu', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
