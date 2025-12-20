/** @type {import('tailwindcss').Config} */
export default {
  darkMode: ["class"],
  content: [
    "./pages/**/*.{ts,tsx}",
    "./components/**/*.{ts,tsx}",
    "./app/**/*.{ts,tsx}",
    "./*.{ts,tsx}",
    "*.{js,ts,jsx,tsx,mdx}",
  ],
  theme: {
    extend: {
      colors: {
        border: "hsl(var(--border))",
        input: "hsl(var(--input))",
        ring: "hsl(var(--ring))",
        background: "hsl(var(--background))",
        foreground: "hsl(var(--foreground))",
        primary: {
          DEFAULT: "#f96800", // Changed from #F95B00
          foreground: "#FFFFFF",
          light: "#FFF1EE", 
          dark: "#D64A00", 
        },
        secondary: {
          DEFAULT: "#ff4c00", 
          foreground: "#FFFFFF",
          light: "#fff0eb", 
          dark: "#d84100", 
        },
        tertiary: {
          DEFAULT: "#2B3A67",
          foreground: "#FFFFFF",
          light: "#E6EAF2",
          dark: "#1E2A4D",
        },
        accent: {
          DEFAULT: "#4D9DE0", 
          foreground: "#FFFFFF",
          light: "#E6F3FF",
          dark: "#3A7AB0",
        },
        destructive: {
          DEFAULT: "#FF3B30", 
          foreground: "#FFFFFF",
        },
        muted: {
          DEFAULT: "hsl(var(--muted))",
          foreground: "hsl(var(--muted-foreground))",
        },
        popover: {
          DEFAULT: "hsl(var(--popover))",
          foreground: "hsl(var(--popover-foreground))",
        },
        card: {
          DEFAULT: "hsl(var(--card))",
          foreground: "hsl(var(--card-foreground))",
        },
        dark: {
          700: "#2d3748",
          800: "#1a202c",
          900: "#171923",
        },
        red: {
          DEFAULT: "#f96800", // Changed from #F95B00
          50: "#fff0e6",
          100: "#ffe0cc",
          200: "#ffc199",
          300: "#ffa266",
          400: "#ff8333",
          500: "#f96800", // Changed from #F95B00
          600: "#e65200",
          700: "#cc4800",
          800: "#b33e00",
          900: "#993400",
        },
        coral: {
          DEFAULT: "#f96800", // Changed from #F95B00
          50: "#FFF1EE",
          100: "#FFE4DD",
          200: "#FFCBBD",
          300: "#FFB29C",
          400: "#FF987C",
          500: "#f96800", // Changed from #F95B00
          600: "#D64A00",
          700: "#B33E00",
          800: "#993400",
          900: "#7F2B00",
        },
        blue: {
          DEFAULT: "#2B3A67",
          50: "#E6EAF2",
          100: "#CCD5E5",
          200: "#99ABCB",
          300: "#6682B1",
          400: "#4D6A9E",
          500: "#2B3A67", 
          600: "#232F52",
          700: "#1E2A4D",
          800: "#141C33",
          900: "#0A0E19",
        },
        success: {
          DEFAULT: "#34C759", 
          light: "#E8F5E9",
          dark: "#2E7D32",
        },
      },
      borderRadius: {
        lg: "0.75rem", 
        md: "0.5rem", 
        sm: "0.375rem", 
      },
      boxShadow: {
        card: "0 2px 8px rgba(0, 0, 0, 0.08)",
        "card-hover": "0 4px 12px rgba(0, 0, 0, 0.12)",
        button: "0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)", 
        "button-hover": "0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)", 
      },
      fontFamily: {
        sans: [
          "Inter",
          "system-ui",
          "-apple-system",
          "BlinkMacSystemFont",
          "Segoe UI",
          "Roboto",
          "Helvetica Neue",
          "Arial",
          "sans-serif",
        ],
      },
      fontSize: {
        xs: "0.75rem",
        sm: "0.875rem",
        base: "1rem",
        lg: "1.125rem",
        xl: "1.25rem",
        "2xl": "1.5rem",
        "3xl": "1.875rem",
        "4xl": "2.25rem",
      },
      keyframes: {
        "accordion-down": {
          from: { height: 0 },
          to: { height: "var(--radix-accordion-content-height)" },
        },
        "accordion-up": {
          from: { height: "var(--radix-accordion-content-height)" },
          to: { height: 0 },
        },
      },
      animation: {
        "accordion-down": "accordion-down 0.2s ease-out",
        "accordion-up": "accordion-up 0.2s ease-out",
      },
      scale: {
        102: "1.02",
        98: "0.98",
      },
    },
  },
  plugins: [require("tailwindcss-scrollbar")],
}
