<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import { formatPrice } from '@/core/utils/formatters.ts'
  import RowLine from './RowLine.vue'

  defineProps<{
    order: Record<string, any>
    customerGivenAmount: number | string
    changeReturn: number | string
    currentTotalPaid: number
    finalDueAmount: number
    hasCashPayment: boolean
  }>()

  const { t } = useI18n()

</script>

<template>
  <VCardText class="order-summary-wrapper">
    <h3 class="title">{{ t('order::orders.order_summary') }}</h3>
    <div class="mt-6">
      <RowLine :title="t('order::orders.total_products')" :value="order.total_products" />
      <RowLine :title="t('order::orders.sub_total')" :value="order.sub_total.formatted" />
      <RowLine v-if="order.discount" :title="t('order::orders.discount')" :value="order.discount?.formatted" />
      <RowLine :title="t('order::orders.total_tax')" :value="order.total_tax.formatted" />
      <RowLine
        grand-total
        :title="t('order::orders.grand_total')"
        :value="order.grand_total.formatted"
      />
      <RowLine :title="t('order::orders.total_paid')" :value="order.total_paid.formatted" />
      <RowLine
        :title="t('order::orders.current_total_paid')"
        :value="formatPrice(currentTotalPaid,order.currency,order.precision)"
      />
      <RowLine
        :title="t('order::orders.due_amount')"
        :value="formatPrice(finalDueAmount,order.currency,order.precision)"
      />
      <template v-if="hasCashPayment">
        <RowLine
          :title="t('order::orders.customer_given_amount')"
          :value="formatPrice(customerGivenAmount||'0',order.currency,order.precision)"
        />
        <RowLine
          change-return
          :title="t('order::orders.change_return')"
          :value="formatPrice(changeReturn||'0',order.currency,order.precision)"
        />
      </template>
    </div>
  </VCardText>
</template>

<style lang="scss" scoped>
.order-summary-wrapper {
  height: 100%;
  background-color: rgb(var(--v-theme-grey-100));
}

.title {
  font-weight: bold;
  font-size: 1.1rem;
}

</style>
