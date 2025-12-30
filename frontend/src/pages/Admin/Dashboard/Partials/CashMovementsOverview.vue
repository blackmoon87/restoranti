<script lang="ts" setup>
  import Chart, { type TooltipItem } from 'chart.js/auto'
  import { defineProps, ref, watch } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useDashboard } from '@/composables/dashboard.ts'
  import { convertHexToRgba } from '@/core/utils/color.ts'
  import { formatPrice } from '@/core/utils/formatters.ts'

  defineProps<{
    filters: Record<string, any>[]
  }>()

  const { t } = useI18n()
  const { cashMovementsOverview } = useDashboard()

  const loading = ref(false)
  const filter = ref('all_time')
  const chartRef = ref<HTMLCanvasElement | null>(null)
  let chartInstance: Chart | null = null
  const data = ref({ labels: [], data: [], colors: [], currency: 'JOD' })

  const renderChart = () => {
    const ctx = chartRef.value?.getContext('2d')
    if (!ctx) return

    if (chartInstance) chartInstance.destroy()

    chartInstance = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: data.value.labels,
        datasets: [{
          data: data.value.data,
          backgroundColor: data.value.colors.map(color => convertHexToRgba(color, 0.7)),
          borderWidth: 1,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              color: '#444',
              padding: 20,
              boxWidth: 20,
              usePointStyle: true,
            },
          },
          tooltip: {
            displayColors: false,
            callbacks: {
              label: (context: TooltipItem<'doughnut'>) => `${t('dashboard::dashboards.total_amount')}: ${formatPrice(context.raw as number, data.value.currency)}`,
            },
          },
        },
      },
    })
  }
  watch(filter, () => loadData())

  onBeforeMount(() => loadData())

  const loadData = async () => {
    try {
      loading.value = true
      const response = await cashMovementsOverview(filter.value)
      data.value = response.data.body
      renderChart()
    } catch {} finally {
      loading.value = false
    }
  }
</script>

<template>
  <VCard height="380">
    <VCardTitle
      class="d-flex align-center justify-space-between border-b pb-2 mb-4 align-center font-weight-bold text-h6"
    >
      <div class="d-flex align-center gap-2">
        <VIcon color="primary" icon="tabler-cash" size="20" />
        {{ t('dashboard::dashboards.cash_movements_overview') }}
      </div>
      <VSelect
        v-model="filter"
        density="compact"
        :disabled="loading"
        item-title="name"
        item-value="id"
        :items="filters"
        style="max-width: 140px"
      />
    </VCardTitle>
    <VCardText>
      <div v-if="loading || data.data.length === 0" class="d-flex align-center justify-center" style="height: 300px">
        <VProgressCircular
          v-if="loading"
          color="primary"
          indeterminate
          size="40"
        />
        <span v-else class="text-body-1">
          {{ t('dashboard::dashboards.no_data_available') }}
        </span>
      </div>
      <div v-show="!loading && data.data.length > 0" style="height: 300px">
        <canvas ref="chartRef" height="300" />
      </div>
    </VCardText>
  </VCard>
</template>
