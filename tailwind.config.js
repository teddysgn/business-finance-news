const defaultTheme = require("tailwindcss/defaultTheme");

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./Modules/**/*.blade.php",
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
                primary: {
                    50: "#f0f9ff",
                    100: "#e0f2fe",
                    200: "#bae6fd",
                    300: "#7dd3fc",
                    400: "#38bdf8",
                    500: "#0ea5e9",
                    600: "#0284c7",
                    700: "#0369a1",
                    800: "#075985",
                    900: "#0c4a6e",
                },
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
