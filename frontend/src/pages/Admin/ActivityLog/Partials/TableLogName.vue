<script lang="ts" setup>
  import { defineProps } from 'vue'

  defineProps<{ item: any }>()
</script>

<template>
  <VTooltip location="top">
    <template #activator="{ props }">
      <VChip
        color="info"
        size="small"
        v-bind="props"
      >
        {{ item.log_name }}
      </VChip>
    </template>
    <span>{{ item.description }}</span>
  </VTooltip>
</template>
