
import { defineConfig } from "vite";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [tailwindcss()],

    build: {
        outDir: "assets/dist",
        emptyOutDir: true,

        rollupOptions: {
            input: {
                app: "./src/css/app.css",
                main: "./src/js/app.js",
            },

            output: {
                entryFileNames: "[name].js",
                assetFileNames: "[name][extname]",
            },
        },
    },
});
