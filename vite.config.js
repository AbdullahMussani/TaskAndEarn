import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        hmr: {
            host: '192.168.18.183',
            protocol: 'ws',
            clientPort: 5173,
        },
        cors: true
    },
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/toastify.css',
                'resources/js/app.js',
                'resources/js/wallet-payment.js',
            ],
            refresh: true,
        }),
    ],
    optimizeDeps: {
        include: [
            '@reown/appkit',
            '@reown/appkit-adapter-wagmi',
            '@reown/appkit/networks',
            'wagmi',
            'viem',
            'ethers',
            'toastify-js'
        ],
        esbuildOptions: {
            target: 'esnext'
        }
    },
    build: {
        target: 'esnext',
        minify: 'esbuild',
        sourcemap: false,
        chunkSizeWarningLimit: 5000,
        rollupOptions: {
            output: {
                manualChunks: undefined,
            }
        }
    }
});
