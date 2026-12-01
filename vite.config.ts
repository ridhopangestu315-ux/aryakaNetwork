import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
  return {
    // Override with VITE_BASE_PATH for a user/organization Pages site or custom domain.
    // The verified GitHub remote is ridhopangestu315-ux/aryakaNetwork.
    base: mode === 'production' ? process.env.VITE_BASE_PATH || '/aryakaNetwork/' : '/',
    plugins: [react(), tailwindcss()],
  };
})
