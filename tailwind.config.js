/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'royal-purple': '#6A0DAD',
        'bright-purple': '#8E2DE2',
        'deep-purple': '#7B2CBF',
        'vivid-violet': '#9D4EDD',
        'soft-violet': '#C77DFF',
        'light-violet': '#E0AAFF',
        'soft-white': '#F5F5F7'
      }
    },
  },
  plugins: [],
}