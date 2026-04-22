import { defineConfig } from 'vite';
import path from 'node:path';

export default defineConfig({
	// Base URL for assets in production — points to theme's dist assets folder
	base: '/wp-content/themes/stashevsky/assets/dist/',
	build: {
		outDir: 'assets/dist',
		emptyOutDir: true,
		manifest: true,
		cssCodeSplit: false,
		rollupOptions: {
			input: {
				app: path.resolve(__dirname, 'resources/js/app.js'),
			},
			output: {
				entryFileNames: 'assets/[name].js',
				chunkFileNames: 'assets/[name].js',
				assetFileNames: ( assetInfo ) => {
					const extension = assetInfo.name ? path.extname( assetInfo.name ) : '';

					if ( extension === '.css' ) {
						return 'assets/[name].css';
					}

					return 'assets/[name][extname]';
				},
			},
		},
	},
});
