<script lang="ts" setup>
  import { defineProps } from 'vue'

  defineProps<{
    title: string
    value?: any
  }>()
</script>

<template>
  <p class="mb-0 font-weight-bold">{{ title }}</p>
  <small>
    <slot>
      {{ value || "-" }}
    </slot>
  </small>
</template>
