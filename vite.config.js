import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// base: './' — щоб збірка працювала на GitHub Pages у підпапці репозиторію
export default defineConfig({ base: './', plugins: [vue()] })
