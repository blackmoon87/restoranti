<script lang="ts" setup>
  import Chart, { type TooltipItem } from 'chart.js/auto'
  import { ref } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useDashboard } from '@/composables/dashboard.ts'
  import { formatPrice } from '@/core/utils/formatters.ts'

  const { t } = useI18n()
  const { hourlySalesTrend } = useDashboard()
  const loading = ref(true)

  const chartRef = ref<HTMLCanvasElement | null>(null)
  let chartInstance: Chart | null = null

  let chartData = { labels: [], data: [], currency: 'JOD' }

  const hasData = computed(() => (chartData.data || []).some(value => value > 0))
  const renderChart = () => {
    const ctx = chartRef.value?.getContext('2d')
    if (!ctx) return

    if (chartInstance) chartInstance.destroy()
    chartInstance = new Chart(ctx, {
      type: 'line',
      data: {
        labels: chartData.labels,
        datasets: [
          {
            label: t('dashboard::dashboards.sales'),
            data: chartData.data,
            borderWidth: 2,
            fill: false,
            tension: 0.3,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          },
          tooltip: {
            displayColors: false,
            callbacks: {
              label: (context: TooltipItem<'line'>) => {
                return `${t('dashboard::dashboards.sales')}: ${formatPrice(context.raw as number, chartData.currency)}`
              },
            },
          },
        },
        scales: {
          y: {
            beginAtZero: true,
          },
        },
      },
    })
  }

  onBeforeMount(() => loadData())

  const loadData = async () => {
    try {
      loading.value = true
      const response = await hourlySalesTrend()
      chartData = response.data.body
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
        <VIcon color="primary" icon="tabler-hourglass-low" size="20" />
        {{ t('dashboard::dashboards.hourly_sales_trend') }}
      </div>
    </VCardTitle>
    <VCardText>
      <div v-if="loading || !hasData" class="d-flex align-center justify-center" style="height: 300px">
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
      <div v-show="!loading && hasData" style="height: 300px">
        <canvas ref="chartRef" height="300" />
      </div>
    </VCardText>
  </VCard>
</template>
