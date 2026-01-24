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
        // Karunesh Remedies Professional Color Palette
        // Primary: #1B93AA (Cyan Teal) - Main brand color
        // Secondary: #E7E640 (Yellow) - Accent color
        'pharma-cyan': '#1B93AA',      // Primary Cyan - Main brand
        'pharma-yellow': '#E7E640',    // Secondary Yellow - Accent
        'pharma-success': '#10B981',   // Success Green - Positive actions
        // Brand colors
        'brand': {
          'primary': '#1B93AA',        // Primary Cyan Teal
          'secondary': '#E7E640',      // Secondary Yellow
          'accent': '#E7E640',         // Accent (Yellow)
          'dark': '#0F172A',           // Slate 900 - Headings
          'text': '#475569',           // Slate 700 - Body text
          'light': '#F8FAFC',          // Light Gray - Background
          'cyan-dark': '#147a8a',      // Darker cyan for hover states
        },
      },
      fontFamily: {
        'sans': ['Inter', 'system-ui', 'sans-serif'],
        'heading': ['Montserrat', 'Inter', 'sans-serif'],
        'accent': ['Playfair Display', 'Georgia', 'serif'],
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
