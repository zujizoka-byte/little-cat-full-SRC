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
          'primary-bg-color': '#ffa165',
          'default-color': '#374151',
        },
        screens: {
          'xs': '475px',
        },
        boxShadow: {
          sm: 'none',
          DEFAULT: 'none',
          md: 'none',
          lg: 'none',
          xl: 'none',
          '2xl': 'none',
          inner: 'none',
        },
      },
    },
    plugins: [
      require('@tailwindcss/forms'),
    ],
  }
