import { defineConfig } from 'vite';
import { fileURLToPath } from 'node:url';
import laravel from 'laravel-vite-plugin';
import compression from 'vite-plugin-compression';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // jQuery as a classic script (partials/jquery.blade.php), one copy per page
                'resources/js/vendor/jquery-asset.js',
                'resources/js/echo.js',
                'resources/js/customer-live.js',
                'resources/js/filament-live.js',
                'resources/css/admin.css',
                'resources/js/admin.js',
                'resources/css/reference-dashboard.css',
                'resources/js/reference-dashboard.js',
                'resources/css/filament/admin/theme.css',
            ],
            refresh: [
                'resources/views/**/*.blade.php',
                'routes/**/*.php',
            ],
        }),
        // Gzip compression for production
        compression({
            verbose: true,
            disable: false,
            threshold: 10 * 1024, // Only compress files > 10KB (10KB)
            algorithm: 'gzip',
            ext: '.gz',
            deleteOriginFile: false, // Keep original files
        }),
        // Brotli compression for modern browsers (أفضل ضغط)
        compression({
            verbose: true,
            disable: false,
            threshold: 10 * 1024,
            algorithm: 'brotliCompress',
            ext: '.br',
            deleteOriginFile: false,
        }),
    ],

    resolve: {
        alias: [
            // Bundled code that imports `jquery` (slick-carousel) gets the page's single
            // window.jQuery instead of a second private copy. Exact match only, so
            // `jquery/dist/jquery.min.js?url` (the classic script itself) is untouched.
            {
                find: /^jquery$/,
                replacement: fileURLToPath(new URL('./resources/js/vendor/jquery-global.js', import.meta.url)),
            },
        ],
    },

    // CSS Configuration - uses postcss.config.js
    css: {
        devSourcemap: false,
    },

    // Development Server
    server: {
        https: false,
        host: true, // Listen on all addresses (0.0.0.0)
        port: 5173,
        strictPort: true,
        hmr: {
            host: 'localhost',
        },
        cors: true, // Enable CORS
        origin: 'http://localhost:5173',
    },

    // Build Configuration
    build: {
        commonjsOptions: {
            // slick-carousel is CommonJS: `require('jquery')` must return the jQuery
            // function itself (the shim's default export), not an ES module namespace.
            requireReturnsDefault: (id) => id.endsWith('/resources/js/vendor/jquery-global.js') ? true : false,
        },
        target: 'es2018', // Browser target (متوافق مع معظم المتصفحات الحديثة)
        manifest: 'manifest.json', // Generate manifest in build root
        outDir: 'public/build',
        sourcemap: false, // Disable source maps to prevent ERR_BLOCKED_BY_CLIENT
        minify: 'terser', // Use terser for better minification
        cssMinify: true,
        cssCodeSplit: true, // Enable CSS code splitting for better performance
        terserOptions: {
            compress: {
                drop_console: true, // Remove console logs in production
                drop_debugger: true,
                pure_funcs: ['console.log', 'console.info', 'console.debug', 'console.trace'],
                passes: 2, // Multiple passes for better compression
            },
            format: {
                comments: false, // Remove comments
            },
            mangle: {
                safari10: true, // Safari 10 compatibility
            },
        },
        rollupOptions: {
            output: {
                // Manual chunks for vendor splitting (better caching)
                manualChunks: {
                    'vendor': ['axios', 'alpinejs'],
                    'bootstrap': ['bootstrap', '@popperjs/core'],
                    'ui-libs': ['@fancyapps/ui', 'slick-carousel', 'aos'],
                },
                // Optimize chunk file names
                chunkFileNames: 'assets/js/[name]-[hash].js',
                entryFileNames: 'assets/js/[name]-[hash].js',
                assetFileNames: 'assets/[ext]/[name]-[hash].[ext]',
                // Compact output
                compact: true,
            },
        },
        // Improve build performance
        chunkSizeWarningLimit: 1500, // زيادة الحد لتجنب التحذيرات للأصول الكبيرة
        reportCompressedSize: false, // تعطيل التقرير لتسريع البناء
    },
});

