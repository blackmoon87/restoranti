<script lang="ts" setup>
  import { defineProps } from 'vue'

  defineProps<{ item: any }>()

</script>

<template>
  <div class="d-flex align-center gap-3  pa-2">
    <div class="d-flex flex-column">
      <div class="font-weight-bold">
        {{ item.name }}
      </div>
      <div v-if="item.username" class="text-caption">
        @{{ item.username }}
      </div>
    </div>
  </div>
</template>
