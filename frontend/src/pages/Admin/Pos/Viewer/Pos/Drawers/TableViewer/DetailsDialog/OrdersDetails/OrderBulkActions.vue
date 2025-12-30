<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import { useAuth } from '@/composables/user/auth.ts'
  import { formatPrice } from '@/core/utils/formatters.ts'

  const props = defineProps<{
    orders: Record<string, any>[]
    mergeId: number
  }>()

  defineEmits<{
    (e: 'store-payment', value: string | number): void
  }>()

  const { t } = useI18n()
  const { can } = useAuth()

  const total = computed(() => props.orders.reduce((sum, order) => sum + order.total.amount, 0))
  const totalFormatted = computed(() => formatPrice(total.value, props.orders[0].total.currency, props.orders[0].total.precision))
  const dueAmount = computed(() => props.orders.reduce((sum, order) => sum + order.due_amount.amount, 0))
  const dueAmountFormatted = computed(() => formatPrice(dueAmount.value, props.orders[0].due_amount.currency, props.orders[0].due_amount.precision))
  const allowAddPayment = computed(() => props.orders.filter(order => order.next_status.id === 'completed' && order.payment_status.id !== 'paid').length == props.orders.length)
  const isPartiallyPaid = computed(() => props.orders.some(order => order.payment_status.id == 'partially_paid'))

</script>

<template>
  <div class="mt-4 d-flex align-center justify-space-between">
    <div class="d-flex align-center justify-space-between gap-4">
      <div>
        <span class="font-weight-bold">
          {{ t('pos::pos_viewer.total') }} :
        </span>
        {{ totalFormatted }}
      </div>
      <div>
        <span class="font-weight-bold">
          {{ t('pos::pos_viewer.due_amount') }} :
        </span>
        {{ dueAmountFormatted }}
      </div>
    </div>
    <VBtn
      v-if="can('admin.orders.receive_payment')"
      color="success"
      :disabled="!allowAddPayment"
      variant="tonal"
      @click="$emit('store-payment',orders[0].id)"
    >
      <VIcon icon="tabler-cash" start />
      {{ t(`pos::pos_viewer.order_actions.${isPartiallyPaid ? 'complete_payment' : 'pay_now'}`) }}
    </VBtn>
  </div>
</template>
