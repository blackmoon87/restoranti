<script lang="ts" setup>
  import { defineProps } from 'vue'

  const props = defineProps<{ item: any, column: string }>()

  const getColor = () => {
    if (props.item[props.column]?.color) {
      return props.item[props.column].color
    }

    switch (props.item[props.column].id) {
      case 'in':
      case 'sale':
      case 'paid':
      case 'order':
      case 'volume':
      case 'original':
      case 'cash': {
        return 'success'
      }
      case 'out':
      case 'unpaid':
      case 'billing':
      case 'expire':
      case 'none':
      case 'credit_note':
      case 'return':
      case 'refund': {
        return 'error'
      }
      case 'adjust':
      case 'cancellation':
      case 'count':
      case 'partially_paid':
      case 'fixed':
      case 'closing_adjust': {
        return 'warning'
      }
      case 'pay_in':
      case 'zatca':
      case 'capacity':
      case 'custom':
      case 'circle':
      case 'percent':
      case 'spooler':
      case 'card': {
        return 'info'
      }
      case 'pay_out': {
        return '#fd7e14'
      }
      case 'cash_drop': {
        return '#6f42c1'
      }
      case 'tip_in': {
        return '#20c997'
      }
      case 'tip_out': {
        return '#ffb300'
      }
      case 'correction': {
        return '#6c757d'
      }
      case 'takeaway': {
        return '#F7B731'
      }
      case 'dine_in': {
        return '#3867D6'
      }
      case 'pick_up': {
        return '#20BF6B'
      }
      case 'primary':
      case 'regular':
      case 'web_browser_popup':
      case 'square':
      case 'simplified':
      case 'tcp':
      case 'mass': {
        return 'primary'
      }
      case 'rectangle':
      case 'usb_raw':
      case 'standard': {
        return 'secondary'
      }
      case 'cashier': {
        return '#2D9CDB'
      }
      case 'kitchen': {
        return '#F2994A'
      }
      case 'earn': {
        return '#2ECC71'
      }
      case 'redeem': {
        return '#E74C3C'
      }
      case 'bonus': {
        return '#3498DB'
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
    <span v-if="item[props.column].icon" class="d-flex justify-center align-center">
      <VIcon :icon="item[props.column].icon" /> &nbsp;
    </span>
    {{ item[props.column].name }}
  </VChip>
</template>
