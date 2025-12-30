<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import { useDashboard } from '@/composables/dashboard.ts'
  import KpiCard from '@/pages/Admin/Dashboard/Partials/KpiCard.vue'

  const { t } = useI18n()
  const { overview } = useDashboard()

  const data: Record<string, any> = ref({})
  const loading = ref(true)

  const kpiCards: Record<string, any>[] = [
    {
      key: 'total_sales',
      color: '#3867D6',
      icon: 'tabler-basket-dollar',
    },
    {
      key: 'total_orders',
      color: '#10B981',
      icon: 'tabler-salad',
    },
    {
      key: 'total_active_orders',
      color: '#e15f41',
      icon: 'tabler-receipt-2',
    },
    {
      key: 'average_order_value',
      color: '#8B5CF6',
      icon: 'tabler-chart-donut-3',
    },
    {
      key: 'total_users',
      color: 'primary',
      icon: 'tabler-users',
    },
    {
      key: 'total_menus',
      color: '#0EA5E9',
      icon: 'tabler-list-details',
    },
    {
      key: 'total_products',
      color: '#EC4899',
      icon: 'tabler-package',
    },
    {
      key: 'total_categories',
      color: '#3dc1d3',
      icon: 'tabler-folders',
    },
  ]

  onBeforeMount(async () => {
    try {
      loading.value = true
      const response = await overview()
      data.value = response.data.body
    } catch {} finally {
      loading.value = false
    }
  })
</script>

<template>
  <VRow>
    <KpiCard
      v-for="kpi in kpiCards"
      :key="kpi.key"
      :color="kpi.color"
      :icon="kpi.icon"
      :loading="loading"
      :permission="`admin.dashboards.${kpi.key}`"
      :title="t(`dashboard::dashboards.overview.${kpi.key}` )"
      :value="data[kpi.key]"
    />
  </VRow>
</template>
