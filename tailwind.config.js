/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./**/*.{php,html,js}"],
  theme: {
    extend: {
      colors: {
        'wine-primary': '#ff6b35',
        'wine-primary-light': '#ff8c61',
        'wine-secondary': '#004e89',
        'wine-accent': '#2a9d8f',
        'wine-purple': '#9b59b6',
        'wine-orange': '#ffa500',
        'wine-bg': '#0a0a0a',
        'wine-fg': '#ededed',
        'wine-muted': '#1a1a1a',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
      animation: {
        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        float: 'float 3s ease-in-out infinite',
        'scale-pulse': 'scale-pulse 2s ease-in-out infinite',
      },
      keyframes: {
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-20px)' },
        },
        'scale-pulse': {
          '0%, 100%': { transform: 'scale(1)' },
          '50%': { transform: 'scale(1.05)' },
        },
      },
    },
  },
  safelist: [
    {
      pattern: /^(bg|text|border|from|to|via|fill|stroke|shadow|ring)(-.*)?$/,
      variants: ['responsive', 'hover', 'focus'],
    },
    {
      pattern: /^(flex|inline-flex|grid|inline-grid|block|inline-block|hidden)$/,
      variants: ['responsive'],
    },
    {
      pattern: /^(items|justify|content|self|place)-(start|center|end|between|around|evenly|stretch)$/,
      variants: ['responsive'],
    },
    {
      pattern: /^(gap|space-[xy]|p[trblxy]?|m[trblxy]?|px|py|pt|pr|pb|pl|mx|my|mt|mr|mb|ml)-[0-9]+$/,
      variants: ['responsive'],
    },
    {
      pattern: /^(w|h|min-w|min-h|max-w|max-h)-(auto|full|screen|[0-9]+)$/,
      variants: ['responsive'],
    },
    {
      pattern: /^(text|leading|tracking|font)-(xs|sm|base|lg|xl|2xl|3xl|4xl|5xl|6xl|tight|normal|relaxed|loose|light|medium|semibold|bold)$/,
      variants: ['responsive'],
    },
    {
      pattern: /^grid-cols-(1|2|3|4|5|6|12)$/,
      variants: ['responsive'],
    },
    {
      pattern: /^(col|row)-(auto|span-(1|2|3|4|5|6|12))$/,
      variants: ['responsive'],
    },
    {
      pattern: /^(backdrop-(blur|brightness|contrast|grayscale|hue-rotate|invert|opacity|saturate|sepia))-(0|sm|md|lg|xl|2xl)$/,
      variants: ['responsive'],
    },
    {
      pattern: /^rounded(-(sm|md|lg|xl|2xl|3xl|full)|[trbl]{1,2})?$/,
      variants: ['responsive'],
    },
  ],
  plugins: [],
};
