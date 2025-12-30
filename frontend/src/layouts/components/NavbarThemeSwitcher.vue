<script lang="ts" setup>
  import type { ThemeSwitcherTheme } from '@/core/layouts/types'
  import NavbarAction from '@/layouts/components/NavbarAction.vue'

  const themes: ThemeSwitcherTheme[] = [
    {
      name: 'light',
      icon: 'tabler-sun',
    },
    {
      name: 'dark',
      icon: 'tabler-moon',
    },
  ]
</script>

<template>
  <NavbarAction>
    <ThemeSwitcher :themes="themes" />
  </NavbarAction>
</template>
