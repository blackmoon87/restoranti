<script lang="ts" setup>
  import { defineProps } from 'vue'

  const props = defineProps<{ item: any }>()

  const getColor = () => {
    if (props.item.status.color) {
      return props.item.status.color
    }

    switch (props.item.status.id) {
      case 'received':
      case 'open':
      case 'completed':
      case 'served':
      case 'issued':
      case 'available': {
        return 'success'
      }
      case 'cancelled':
      case 'revoked':
      case 'expired':
      case 'refunded': {
        return 'error'
      }
      case 'pending':
      case 'preparing':
      case 'reserved': {
        return 'warning'
      }
      case 'partially_received':
      case 'closed':
      case 'confirmed':
      case 'ready':
      case 'cleaning':
      case 'used':
      case 'occupied': {
        return 'info'
      }
      default: {
        return 'default'
      }
    }
  }
</script>

<template>
  <VChip
    :color="getColor()"
    size="small"
  >
    <span v-if="item.status.icon" class="d-flex justify-center align-center">
      <VIcon :icon="item.status.icon" /> &nbsp;
    </span>
    {{ item.status.name }}
  </VChip>
</template>
