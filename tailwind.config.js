/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.{php,html,js}",
    "./src/**/*.{php,html,js}",
    "./admin/**/*.{php,html,js}"
  ],
  theme: {
    extend: {
      fontFamily: {
        'sans': ['Inter', 'sans-serif'],
      },
      colors: {
        'primary': '#1E40AF', // Blue-800
        'secondary': '#DB2777', // Pink-600
        'light-gray': '#F3F4F6', // Gray-100
      }
    },
  },
  plugins: [],
}
