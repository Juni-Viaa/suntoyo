/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./resources/js/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#E30613',
        'primary-dark': '#C10811',
        secondary: '#F5F5F5',
      },
    },
  },
  plugins: [],
}
