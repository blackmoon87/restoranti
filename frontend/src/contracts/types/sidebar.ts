import type { IconValue } from 'vuetify/lib/composables/icons.js'
import type { ATagRelAttrValues, ATagTargetAttrValues } from '@/core/layouts/types.ts'

export interface SidebarItem {
  key: string
  label: string
  to?: Record<string, any> | string | null
  href?: string
  target?: ATagTargetAttrValues
  rel?: ATagRelAttrValues
  icon?: IconValue | undefined
  isHeading?: boolean
  permission?: string[] | string
  role?: string[] | string
  badgeContent?: string
  badgeClass?: string
  disable?: boolean
  children?: SidebarItem[]
}
