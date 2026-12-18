/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        itfest: {
          DEFAULT: '#053FBE',
          hover: '#032B85',
          light: '#EBF1FF',
          accent: '#1D63FF',
        }
      }
    },
  },
  plugins: [],
}