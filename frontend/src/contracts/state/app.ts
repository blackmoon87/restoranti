import type {AppSettingState} from '@/contracts'

export interface AppState {
  settings: AppSettingState
  translations: object
  themeMode: 'light' | 'dark'
  currentLocale: string
}
