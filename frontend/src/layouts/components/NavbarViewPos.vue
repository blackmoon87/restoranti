<script lang="ts" setup>

  import type { RouteLocationRaw } from 'vue-router'
  import { useI18n } from 'vue-i18n'
  import NavbarAction from '@/layouts/components/NavbarAction.vue'

  const { t } = useI18n()
  const router = useRouter()
  const goToPos = () => {
    router.push({ name: 'admin.pos.index', params: { cartId: crypto.randomUUID() } } as unknown as RouteLocationRaw)
  }

</script>

<template>
  <VTooltip>
    <template #activator="{ props }">
      <NavbarAction v-bind="props">
        <IconBtn @click="goToPos">
          <VIcon icon="tabler-cash-register" />
        </IconBtn>
      </NavbarAction>
    </template>
    <span>
      {{ t('pos::pos.pos_viewer') }}
    </span>
  </VTooltip>
</template>
