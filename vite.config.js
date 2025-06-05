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
                "resources/js/pages/charts-apex.js",
                "resources/js/pages/graph-palm.js",
                "resources/js/pages/graph-price.js",
                "resources/js/pages/graph-total-palm.js",
                "resources/js/pages/report-purchase.js",
                "resources/js/charts/product-charts-apex.js",
                "resources/js/pages/graph-employee-dashboard.js",
                "resources/css/gradient/css/style.css",
                "resources/js/charts/palm-purchase-chart-daily.js",
            ],
            refresh: true,
        }),
    ],
     optimizeDeps: {
        exclude: ['@alpinejs'], // เพิ่มบรรทัดนี้เพื่อป้องกันการโหลดซ้ำ
    },
});
