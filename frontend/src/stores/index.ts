import type { App } from 'vue'
import { createPinia } from 'pinia'

export { useAppStore } from '@/stores/app.ts'
export { useAuthStore } from '@/stores/auth.ts'
export { useSettingsStore } from '@/stores/settings.ts'
const store = createPinia()

export function setupStore (app: App<Element>) {
  app.use(store)
}

export default store
