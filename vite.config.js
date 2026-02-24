import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js',
                'resources/css/admin.css', 'resources/js/admin.js',
                'resources/js/rendermodel.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        emptyOutDir: false,
        outDir: 'public/assets',
        assetsDir: 'res',
        rollupOptions: {
            output: {
                manualChunks: {
                    jquery: ["jquery"],
                    bootstrap: ["bootstrap/dist/js/bootstrap.bundle"],
                    simplebar: ["simplebar"],
                    hljs: ["highlight.js", "highlight.js/styles/github-dark.css"],
                    clipboard: ["clipboard"],
                  },
                entryFileNames: 'js/[name].js',
                chunkFileNames: 'js/[hash].js',
                assetFileNames: ({ name }) => {
                    if (/\.(css)$/.test(name ?? '')) {
                        return 'css/[name].[ext]';
                    }
                    if (/\.(jpe?g|png|webp)$/.test(name ?? '')) {
                        return 'img/[name].[ext]';
                    }
                    
                    return 'res/[name]-[hash].[ext]';
                },
            },
            watch: {
                clearScreen: true,
            }
        },
        //minify: false,
    },
});
