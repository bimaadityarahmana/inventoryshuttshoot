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
                    50: "#f0fdfa",
                    100: "#ccfbf1",
                    500: "#0d9488",
                    600: "#0d9488",
                    700: "#0f766e",
                    800: "#115e59",
                    900: "#134e4a",
                },
            },
            fontFamily: {
                sans: ["Segoe UI", "Tahoma", "Geneva", "Verdana", "sans-serif"],
            },
        },
    },
    plugins: [],
    corePlugins: {
        preflight: false, // Disable preflight to avoid conflicts with Bootstrap
    },
};
