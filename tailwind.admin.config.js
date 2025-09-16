const defaultTheme = require("tailwindcss/defaultTheme");

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./Modules/Admin/**/*.blade.php",
        "./node_modules/flowbite/**/*.js",
    ],

    theme: {
        screens: {
            xsm: "425px",
            sm: "576px",
            md: "768px",
            lg: "1024px",
            xl: "1236px",
            // "2xl": "1536px",
        },
        container: {
            center: true,
            padding: {
                DEFAULT: "15px",
            },
        },
        extend: {
            fontFamily: {
                InterRegular: ["InterRegular"],
                InterBold: ["InterBold"],
                InterSemiBold: ["InterSemiBold"],
                InterMedium: ["InterMedium"],
                InterItalic: ["InterItalic"],
            },
            boxShadow: {
                full: "0  0 15px rgba(0, 0, 0, 0.1) ",
            },
            colors: {
                primary: "#3b82f6",
                secondary: "#64748b",
                accent: "#f59e0b",
                success: "#10b981",
                warning: "#f59e0b",
                error: "#ef4444",
                dark: "#1e293b",
                light: "#f8fafc",
            },
        },
    },

    plugins: [
        require("@tailwindcss/forms"),
        require("tailwind-scrollbar"),
        require("flowbite/plugin"),
        require("tailwind-scrollbar-hide"),
    ],
};
