<script lang="ts" setup>

  import { defineProps } from 'vue'

  defineProps<{ item: any, itemKey: string, color?: string }>()
</script>

<template>
  <VChip
    :color="color||'primary'"
    size="small"
  >
    {{ item[itemKey] }}
  </VChip>
</template>
