<script lang="ts" setup>
  import TableMoney from '@/components/Table/Partials/TableMoney.vue'

  const route = useRoute()
  const reportKey = (route.params as Record<string, any>).key
  const cellComponents = {
    tax: {
      component: TableMoney,
      props: { column: 'tax' },
    },
    subtotal: {
      component: TableMoney,
      props: { column: 'subtotal' },
    },
    system_cash_sales: {
      component: TableMoney,
      props: { column: 'system_cash_sales' },
    },
    system_card_sales: {
      component: TableMoney,
      props: { column: 'system_card_sales' },
    },
    system_other_sales: {
      component: TableMoney,
      props: { column: 'system_other_sales' },
    },
    total_sales: {
      component: TableMoney,
      props: { column: 'total_sales' },
    },
    total_refunds: {
      component: TableMoney,
      props: { column: 'total_refunds' },
    },
    total_cost: {
      component: TableMoney,
      props: { column: 'total_cost' },
    },
    revenue: {
      component: TableMoney,
      props: { column: 'revenue' },
    },
  }
</script>

<template>
  <SmartDataTable
    :api-uri="`/v1/reports/${reportKey}`"
    :cell-components="cellComponents"
    :has-search="false"
    module="report"
    name="report"
    resource="reports"
  />
</template>
