<script lang="ts" setup>

  import { useAuth } from '@/composables/user/auth.ts'

  const { can } = useAuth()

  withDefaults(defineProps<{
    title: string
    value: string | number | undefined
    loading?: boolean
    permission?: string
    icon?: string
    color?: string
  }>(), {
    color: 'primary',
    loading: false,
  })

</script>

<template>
  <VCol
    v-if="!permission || can(permission)"
    cols="12"
    lg="3"
    md="4"
    sm="6"
  >
    <VCard
      class="pa-4 rounded-lg d-flex align-center justify-space-between"
      height="100"
    >
      <div>
        <div class="text-h6 font-weight-medium">{{ title }}</div>
        <div class="text-h4 font-weight-bold mt-1">
          <VProgressCircular
            v-if="loading"
            color="primary"
            indeterminate
            size="23"
            width="2.5"
          />
          <span v-else>{{ value }}</span>
        </div>
      </div>
      <VAvatar
        v-if="icon"
        :color="color"
        rounded
        size="48"
        variant="tonal"
      >
        <VIcon :icon="icon" size="35" />
      </VAvatar>
    </VCard>
  </VCol>
</template>
