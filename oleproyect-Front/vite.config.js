import path from "path";
import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";
import { VitePWA } from "vite-plugin-pwa";

// https://vitejs.dev/config/
export default defineConfig({
  base: '/admin/', // Esto es crucial para que los assets se carguen correctamente
  server: {
    port: 5173,

    hmr: {
      overlay: false
    },
    cors: {
      //origin: 'http://localhost:8000',//desarrollo
      origin: 'https://capre.pe',//produccion
      credentials: false
    },

    //   proxy: {
    //   '/api': {
    //     target: 'http://localhost:8000',
    //     changeOrigin: true,
    //      secure: false,
    //     // rewrite: path => path.replace(/^\/api/, '')
    //   }
    // }

  },
  plugins: [
    react(),
    VitePWA({
      injectRegister: "auto",
      registerType: "autoUpdate",
      workbox: { clientsClaim: true, skipWaiting: true, maximumFileSizeToCacheInBytes: 7000000, }
    })
  ],
  build: {
    chunkSizeWarningLimit: 2000
  },
  resolve: {
    alias: {
      app: path.resolve(__dirname, "src/app")
    }
  },
  rollupOptions: {
    output: {
      entryFileNames: `[name].[hash].js`,
      chunkFileNames: `[name].[hash].js`,
      assetFileNames: `[name].[hash].[ext]`
    }
  },
  manifest: true,
});
