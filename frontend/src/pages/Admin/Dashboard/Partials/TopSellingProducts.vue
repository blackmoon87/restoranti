<script lang="ts" setup>
  import { defineProps, watch } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useDashboard } from '@/composables/dashboard.ts'

  defineProps<{
    filters: Record<string, any>[]
  }>()

  const { t } = useI18n()
  const { topSellingProducts } = useDashboard()

  const loading = ref(false)
  const filter = ref('all_time')
  const products = ref<Record<string, any>[]>([])

  watch(filter, () => loadData())

  onBeforeMount(() => loadData())

  const loadData = async () => {
    try {
      loading.value = true
      const response = await topSellingProducts(filter.value)
      products.value = response.data.body
    } catch {} finally {
      loading.value = false
    }
  }

  const colors = ['primary', 'success', 'warning', 'error', 'info']

</script>

<template>
  <VCard height="380">
    <VCardTitle
      class="d-flex align-center justify-space-between border-b pb-2 mb-4 align-center font-weight-bold text-h6"
    >
      <div class="d-flex align-center gap-2">
        <VIcon color="primary" icon="tabler-shopping-bag" size="20" />
        {{ t('dashboard::dashboards.top_selling_products') }}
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
      <div v-if="loading || products.length === 0" class="d-flex align-center justify-center" style="height: 300px">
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
      <div v-if="!loading && products.length>0" style="height: 300px">
        <VRow dense>
          <VCol
            v-for="(product, index) in products"
            :key="product.id"
            cols="12"
          >
            <VCard class="d-flex justify-space-between align-center border-b-dashed pb-2 mb-1">
              <div class="d-flex align-center gap-3">
                <VAvatar
                  :color="!product.thumbnail ? colors[index % colors.length] : undefined"
                  rounded
                  size="40"
                  variant="tonal"
                >
                  <template v-if="product.thumbnail">
                    <VImg cover :src="product.thumbnail" />
                  </template>
                  <template v-else>
                    <span class="font-weight-bold">
                      {{ product.name.charAt(0) }}
                    </span>
                  </template>
                </VAvatar>
                <div>
                  <div class="text-body-1 font-weight-bold">
                    {{ product.name }}
                  </div>
                  <div class="text-caption text-muted">
                    {{ t('dashboard::dashboards.quantity_sold') }}: {{ product.total_quantity }}
                  </div>
                </div>
              </div>
              <div class="text-end">
                {{ product.total_sales.formatted }}
              </div>
            </VCard>
          </VCol>
        </VRow>
      </div>
    </VCardText>
  </VCard>
</template>
