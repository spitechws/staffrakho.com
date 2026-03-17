import { defineConfig, loadEnv } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  // Extract just the origin (protocol+host) from the API base URL for proxying
  const apiBase = env.VITE_API_BASE_URL || 'http://localhost/html/php-8/staffrakho-new/public'
  const apiOrigin = new URL(apiBase).origin  // e.g. http://localhost

  return {
    plugins: [react()],
    server: {
      port: 3000,
      cors: true,
      proxy: {
        // Proxy /api/* calls to the Laravel backend — eliminates CORS in dev
        '/api': {
          target: apiBase.replace(/\/api.*$/, ''),
          changeOrigin: true,
          secure: false,
        },
      },
    },
    build: {
      outDir: 'dist',
      sourcemap: false,
    },
  }
})
