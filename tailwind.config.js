/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
  ],
  corePlugins: {
    preflight: false, // IMPORTANT: stops Tailwind from breaking AdminLTE
  },
  theme: {
    extend: {},
  },
  plugins: [],
};