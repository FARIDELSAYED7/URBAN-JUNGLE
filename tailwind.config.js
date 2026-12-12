/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './admin/**/*.php',
    './app/**/*.php',
    './assets/js/**/*.js'
  ],
  // Bootstrap already ships a reset; enabling Tailwind's preflight would
  // override form controls and component spacing.
  corePlugins: {
    preflight: false
  },
  // Bootstrap owns these class names; generating Tailwind versions overrides
  // navbar collapsing and container widths.
  blocklist: ['collapse', 'container'],
  theme: {
    extend: {
      colors: {
        jungle: {
          50: '#f4f7f5',
          100: '#e4ece7',
          200: '#cfdad2',
          300: '#a9c2b3',
          400: '#7ba28e',
          500: '#4f8368',
          600: '#2f6b4f',
          700: '#285a43',
          800: '#224a38',
          900: '#17324d'
        },
        sand: '#c49a52'
      },
      fontFamily: {
        display: ['"Iowan Old Style"', 'Georgia', 'Cambria', 'serif'],
        body: ['-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'Roboto', 'Helvetica', 'Arial', 'sans-serif']
      },
      boxShadow: {
        card: '0 1px 2px rgba(23, 50, 77, 0.05), 0 12px 30px -18px rgba(23, 50, 77, 0.35)',
        lift: '0 4px 8px rgba(23, 50, 77, 0.06), 0 24px 48px -24px rgba(23, 50, 77, 0.4)'
      }
    }
  },
  plugins: []
};
