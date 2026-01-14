/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.php",
    "./includes/**/*.php",
    "./pages/**/*.php",
    "./products/**/*.php",
    "./forms/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        // Custom pharma colors
        'pharma-blue': '#0F4C5C',
        'pharma-medical': '#1D4ED8',
        'pharma-success': '#10B981',
      },
      fontFamily: {
        'sans': ['Inter', 'system-ui', 'sans-serif'],
      },
      spacing: {
        'safe-top': 'env(safe-area-inset-top)',
        'safe-right': 'env(safe-area-inset-right)',
        'safe-bottom': 'env(safe-area-inset-bottom)',
        'safe-left': 'env(safe-area-inset-left)',
      },
    },
  },
  plugins: [],
}
