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
          primary: {
            50: '#f0f9ff',
            100: '#e0f7ff',
            200: '#b3e5fc',
            300: '#81d4fa',
            400: '#4FC3F7',
            500: '#4CAFEB', // màu chủ đạo xanh dương nhạt
            600: '#039BE5',
            700: '#0288D1',
            800: '#0277BD',
            900: '#01579B',
          },
          secondary: {
            50: '#fff8e1',
            100: '#ffecb3',
            200: '#ffe082',
            300: '#ffd54f',
            400: '#ffca28',
            500: '#FFB74D', // cam sáng
            600: '#ffa726',
            700: '#ff9800',
            800: '#fb8c00',
            900: '#ef6c00',
          },
          accent: {
            50: '#f1f8e9',
            100: '#dcedc8',
            200: '#c5e1a5',
            300: '#aed581',
            400: '#9ccc65',
            500: '#81C784', // xanh lá non
            600: '#66bb6a',
            700: '#4caf50',
            800: '#43a047',
            900: '#388e3c',
          }
        },
        fontFamily: {
          'sans': ['Roboto', 'ui-sans-serif', 'system-ui'],
          'display': ['Roboto', 'ui-sans-serif', 'system-ui'],
        },
        animation: {
          'bounce-slow': 'bounce 2s infinite',
          'pulse-slow': 'pulse 3s infinite',
          'wiggle': 'wiggle 1s ease-in-out infinite',
        },
        keyframes: {
          wiggle: {
            '0%, 100%': { transform: 'rotate(-3deg)' },
            '50%': { transform: 'rotate(3deg)' },
          }
        }
      },
    },
    plugins: [
      require('@tailwindcss/forms'),
    ],
  }
