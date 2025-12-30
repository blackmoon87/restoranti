<script lang="ts" setup>
  import { defineProps } from 'vue'

  defineProps<{ item: any }>()

</script>

<template>
  <span class="text-h6 font-weight-bold">
    {{ item.name }}
  </span>
</template>
