import type { SettingSection as SettingSectionEnum } from '@/enums/settingSection.ts'

export interface SettingSection {
  key: SettingSectionEnum
  title: string
  routeName: string
  icon: string
}
