import { defineConfig } from 'vite';
import { resolve } from 'path';
import dts from 'vite-plugin-dts';

export default defineConfig({
    plugins: [
        dts({
            insertTypesEntry: true,
            outDir: 'dist/types',
        }),
    ],
    build: {
        lib: {
            entry: resolve(__dirname, 'resources/js/index.ts'),
            name: 'AcceladePanel',
            formats: ['es', 'umd'],
            fileName: (format) => `panel.${format === 'es' ? 'esm' : format}.js`,
        },
        outDir: 'dist',
        sourcemap: true,
        rollupOptions: {
            external: ['alpinejs'],
            output: {
                exports: 'named',
                globals: {
                    alpinejs: 'Alpine',
                },
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name?.endsWith('.css')) {
                        return 'panel.css';
                    }
                    return assetInfo.name || '';
                },
            },
        },
    },
    resolve: {
        alias: {
            '@': resolve(__dirname, 'resources/js'),
        },
    },
});
