<script lang="ts" setup>
  import type { ThemeSwitcherTheme } from '@/core/layouts/types'
  import { useI18n } from 'vue-i18n'
  import { useTheme } from 'vuetify'
  import { useAppStore } from '@/stores'

  const props = defineProps<{ themes: ThemeSwitcherTheme[] }>()

  const { name: themeName, global: globalTheme, change } = useTheme()
  const {
    state: currentThemeName,
    next: getNextThemeName,
    index: currentThemeIndex,
  } = useCycleList(props.themes.map(t => t.name), { initialValue: themeName })
  const appStore = useAppStore()

  const changeTheme = () => {
    change(getNextThemeName())
    if (globalTheme.name.value === 'light' || globalTheme.name.value === 'dark') {
      appStore.setThemeMode(globalTheme.name.value)
    }
  }

  watch(() => globalTheme.name.value, val => {
    currentThemeName.value = val
  })
  const { t } = useI18n()
</script>

<template>
  <VTooltip>
    <template #activator="{ props:tooltipProps }">
      <IconBtn v-bind="tooltipProps" @click="changeTheme">
        <VIcon :icon="props.themes[currentThemeIndex].icon" />
      </IconBtn>
    </template>
    <span>{{ t(`admin::navbar.theme_modes.${currentThemeName.toLowerCase()}`) }}</span>
  </VTooltip>
</template>
