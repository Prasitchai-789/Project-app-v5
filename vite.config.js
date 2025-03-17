import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/css/icons.css",
                "resources/js/charts/charts.js",
                "node_modules/jsvectormap/dist/css/jsvectormap.min.css",
                "resources/css/icons.css",
                "resources/js/pages/dashboard.js",
                "node_modules/glightbox/dist/css/glightbox.min.css",
                "resources/js/pages/gallery.js",
                "resources/js/pages/charts-apex.js",
                "resources/js/pages/graph-palm.js",
                "resources/js/pages/graph-price.js",
                "resources/js/pages/graph-total-palm.js",
                "resources/js/pages/report-purchase.js",
            ],
            refresh: true,
        }),
    ],
});
