<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import { useDashboard } from '@/composables/dashboard.ts'

  const { t } = useI18n()
  const { lowStockAlerts } = useDashboard()

  const loading = ref(false)
  const alerts = ref<Record<string, any>[]>([])

  onBeforeMount(() => loadData())

  const loadData = async () => {
    try {
      loading.value = true
      const response = await lowStockAlerts()
      alerts.value = response.data.body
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
        <VIcon color="primary" icon="tabler-alert-triangle" size="20" />
        {{ t('dashboard::dashboards.low_stock_alerts') }}
      </div>
    </VCardTitle>
    <VCardText style="overflow-y: scroll;">
      <div v-if="loading || alerts.length === 0" class="d-flex align-center justify-center" style="height: 300px">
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
      <div v-if="!loading && alerts.length>0" style="height: 300px">
        <VRow dense>
          <VCol
            v-for="(alert) in alerts"
            :key="alert.id"
            cols="12"
          >
            <VCard class="d-flex justify-space-between align-center border-b-dashed pb-2 mb-1">
              <div class="d-flex align-center gap-3">
                <VAvatar
                  :color="alert.current_stock<=0?'error':'warning'"
                  rounded
                  size="40"
                  variant="tonal"
                >
                  <span class="font-weight-bold">
                    {{ alert.name.charAt(0) }}
                  </span>
                </VAvatar>
                <div>
                  <div class="text-body-1 font-weight-bold">
                    {{ alert.name }}
                  </div>
                  <div class="text-caption text-muted">
                    {{ t('dashboard::dashboards.alert_quantity') }}: {{ alert.alert_quantity }} {{ alert.symbol }}
                  </div>
                </div>
              </div>
              <div class="text-end">
                <VChip size="small">
                  {{ alert.current_stock }} {{ alert.symbol }}
                </VChip>
              </div>
            </VCard>
          </VCol>
        </VRow>
      </div>
    </VCardText>
  </VCard>
</template>
