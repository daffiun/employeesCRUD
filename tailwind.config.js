/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    './storage/framework/views/*.php',
  ],
  theme: {
    extend: {
      colors: {
        primary:'#016B61',
        secondary: '#fafaf9',
        background: '#FCF9EA',
        button: '#9ECFD4',
      }
    },
  },
  plugins: [],
}

