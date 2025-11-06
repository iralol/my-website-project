/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class', // not 'media'
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: { extend: {} },
  plugins: [],
}

