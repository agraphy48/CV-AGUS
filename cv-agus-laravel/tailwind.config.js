/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.php",
    "./resources/**/*.js",
    "./app/**/*.php",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
        serif: ['Playfair Display', 'serif'],
        mono: ['JetBrains Mono', 'monospace'],
      },
      colors: {
        slate: {
          950: '#020617',
          900: '#0f172a',
          800: '#1e293b',
          700: '#334155',
          600: '#475569',
        },
        amber: {
          400: '#fbbf24',
          500: '#f59e0b',
        },
      },
    }
  },
  safelist: [
    'bg-slate-950/90', 'backdrop-blur-xl', 'border-slate-800/50',
    'backdrop-blur', 'backdrop-blur-sm',
    'bg-blue-500/10', 'text-blue-400',
    'bg-emerald-500/10', 'text-emerald-400',
    'bg-purple-500/10', 'text-purple-400',
    'bg-amber-500/10', 'text-amber-400',
    'bg-red-500/10', 'text-red-400',
    'bg-slate-500/10', 'text-slate-400',
    'bg-transparent', 'hidden', 'block',
    'bg-slate-950', 'bg-slate-900', 'text-slate-300', 'text-slate-400',
    'rounded-lg', 'rounded-xl', 'rounded-2xl',
    'text-2xl', 'text-3xl', 'text-4xl',
    'mb-8', 'mb-12', 'mb-16', 'mb-6',
    'pt-20', 'py-24', 'py-20',
    'max-w-7xl', 'max-w-4xl', 'px-6', 'px-4',
    'lg:grid-cols-2', 'lg:grid-cols-3', 'lg:grid-cols-4',
    'sm:px-6', 'lg:px-8',
    'hover:bg-slate-800', 'hover:bg-slate-800/50',
    'hover:text-amber-300',
    'hover:shadow-lg', 'hover:shadow-amber-500/25',
    'hover:border-amber-500',
    'from-amber-500', 'to-amber-600', 'via-transparent',
    'divide-slate-800', 'divide-y',
  ],
  plugins: [],
}
