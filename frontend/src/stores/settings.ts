import type { SettingsState } from '@/contracts'
import { defineStore } from 'pinia'

export const useSettingsStore = defineStore('settings', {
  state: (): SettingsState => ({
    loading: false,
  }),
  actions: {
    setLoading (value: boolean) {
      this.loading = value
    },
  },
})
