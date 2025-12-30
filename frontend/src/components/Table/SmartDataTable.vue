<script lang="ts" setup>
  import type { PaginationMeta, TableAction, TableFilterSchema, TableHeader } from '@/contracts'
  import { onMounted, ref, toRefs } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useToast } from 'vue-toastification'
  import { VDataTableServer } from 'vuetify/components'
  import { api } from '@/api'
  import TableActiveStatus from '@/components/Table/Partials/TableActiveStatus.vue'
  import TableAgent from '@/components/Table/Partials/TableAgent.vue'
  import TableEnum from '@/components/Table/Partials/TableEnum.vue'
  import TableMoney from '@/components/Table/Partials/TableMoney.vue'
  import TableStatus from '@/components/Table/Partials/TableStatus.vue'
  import TableThumbnail from '@/components/Table/Partials/TableThumbnail.vue'
  import TableUserInfo from '@/components/Table/Partials/TableUserInfo.vue'
  import { useReport } from '@/composables/report.ts'
  import { useTableAction } from '@/composables/system/tableAction.ts'

  interface SortOption {
    key: string
    order: 'asc' | 'desc'
  }

  const props = withDefaults(defineProps<{
    headers?: TableHeader[]
    resource: string
    name: string
    module: string
    apiUri: string
    title?: string
    hasSearch?: boolean
    hasPagination?: boolean
    cellComponents?: Record<string, any>
    itemId?: string
    actions?: TableAction[]
    headerActions?: TableAction[]
    bulkActions?: TableAction[]
    defaultFilters?: Record<string, any>
    onRowClick?: ((event: MouseEvent, value: any) => void) | null | undefined
  }>(), {
    itemId: 'id',
    headers: () => [],
    hasFilters: false,
    actions: () => [],
    headerActions: () => [],
    hasSearch: true,
    hasPagination: true,
    defaultFilters: () => ({} as Record<string, any>),
  })

  const { t } = useI18n()
  const toast = useToast()
  const { downloadExportFile } = useReport()
  const { hasPermission } = useTableAction(
    props.resource,
    props.name,
    props.module,
    props.itemId,
    () => {},
  )

  const loading = ref<boolean>(false)
  const pagination = ref<PaginationMeta>({
    current_page: 1,
    from: 1,
    last_page: 1,
    per_page: 10,
    to: 0,
    total: 0,
  })
  const items = ref<any[]>([])
  const defaultFiltersResponse = ref({})
  const { headers } = toRefs(props)
  const sortBy = ref<SortOption[]>([])
  const page = ref(pagination.value.current_page)
  const perPage = ref(pagination.value.per_page)
  const filters = ref<TableFilterSchema[]>([])
  const filtersData = ref<Record<string, any>>({})
  const withFilters = ref<boolean>(true)
  const search = ref('')
  const selected = ref<number[] | string[]>([])
  const finalDefaultFilters = computed(() => ({
    ...props.defaultFilters,
    ...defaultFiltersResponse.value,
  }))
  const apiHeaderActions = ref<TableAction[]>([])
  const hasSearch = ref(props.hasSearch)

  const loadData = async (options?: {
    page?: number
    sortBy?: SortOption[]
    perPage?: number | null
    search?: string | null
    filterValues?: Record<string, any>
  }) => {
    loading.value = true
    try {
      const response = await api.get(props.apiUri, {
        params: {
          with_filters: withFilters.value ? 1 : 0,
          page: options?.page,
          sorts: options?.sortBy,
          per_page: options?.perPage,
          filters: {
            search: options?.search,
            ...options?.filterValues,
            ...finalDefaultFilters.value,
          },
        },
      })
      items.value = response.data.body.data
      defaultFiltersResponse.value = response.data.body.default_filters || {}

      if (props.hasPagination) {
        pagination.value = response.data.body.pagination
      }

      if (response.data.body.has_search) {
        hasSearch.value = true
      }

      if (headers.value.length === 0 && response.data.body.headers && response.data.body.headers.length > 0) {
        for (const header of response.data.body.headers) {
          headers.value.push(header)
        }
        if (response.data.body.export_methods && response.data.body.export_methods.length > 0) {
          apiHeaderActions.value.push({
            key: 'export',
            label: t('admin::admin.buttons.export'),
            permission: `admin.reports.${response.data.body.key}`,
            options: response.data.body.export_methods,
            icon: 'tabler-database-export',
            type: 'dropdown',
            onClick: async option => await downloadExportFile(
              response.data.body.key,
              option.id,
              { search: search.value, ...filtersData.value },
            ),
          })
        }
      }

      if (withFilters.value) {
        withFilters.value = false
        filters.value = response.data.body?.filters || []
      }
    } catch {
      toast.error(t('core::errors.failed_to_load_data'))
    } finally {
      loading.value = false
    }
  }

  const { pause, resume } = pausableWatch(
    [perPage, page, sortBy],
    ([newPerPage], [oldPerPage]) => {
      if (newPerPage === oldPerPage) {
        loadData({
          page: page.value,
          perPage: perPage.value,
          sortBy: sortBy.value,
          search: search.value,
          filterValues: filtersData.value,
        })
      } else {
        pause()
        page.value = 1
        requestAnimationFrame(() => {
          resume()
          loadData({
            page: page.value,
            perPage: perPage.value,
            sortBy: sortBy.value,
            search: search.value,
            filterValues: filtersData.value,
          })
        })
      }
    },
  )

  watch(search, () => {
    page.value = 1
    loadData({
      page: 1,
      perPage: perPage.value,
      sortBy: sortBy.value,
      search: search.value,
      filterValues: filtersData.value,
    })
  })

  const handleSortByUpdate = (val: { key: string, order: 'asc' | 'desc' }[]) => {
    sortBy.value = val.map(sort => {
      const header = headers.value.find(h => h.value === sort.key)
      return {
        key: header?.sortable_key || sort.key,
        order: sort.order,
      }
    })
  }

  onMounted(() => {
    loadData()
  })

  const hasRowActions = computed(() =>
    props.actions?.length > 0
    && props.actions?.filter((action: TableAction) => hasPermission(action)).length > 0,
  )
  const hasBulkActions = computed(() =>
    props.bulkActions
    && props.bulkActions?.length > 0
    && props.bulkActions?.filter((action: TableAction) => hasPermission(action)).length > 0,
  )

  onBeforeMount(() => {
    if (
      hasRowActions.value
      && !headers.value.some(header => header.value === 'action')
    ) {
      headers.value.push({ title: t('admin::admin.table.actions'), value: 'action' })
    }
  })

  const refresh = () => {
    deselectAll()
    loadData({
      page: page.value,
      perPage: perPage.value,
      sortBy: sortBy.value,
      search: search.value,
      filterValues: filtersData.value,
    })
  }
  const applyFilters = (values: Record<string, any>) => {
    filtersData.value = values
    loadData({
      page: 1,
      perPage: perPage.value,
      sortBy: sortBy.value,
      search: search.value,
      filterValues: filtersData.value,
    })
  }

  defineExpose({ refresh, defaultFilters: finalDefaultFilters.value })

  const deselectAll = () => {
    selected.value = []
  }
  const reloadFilters = () => {
    withFilters.value = true
  }

  const defaultCellComponents = [
    { key: 'is_active', component: TableActiveStatus },
    { key: 'agent', component: TableAgent },
    { key: 'user', component: TableUserInfo },
    { key: 'status', component: TableStatus },
    { key: 'type', component: TableEnum },
    { key: 'total', component: TableMoney },
    { key: 'amount', component: TableMoney },
    { key: 'thumbnail', component: TableThumbnail },
    { key: 'icon', component: TableThumbnail },
  ]
</script>

<template>
  <TableHeaderActions
    :actions="[...headerActions,...apiHeaderActions]"
    :item-id="itemId"
    :module="module"
    :name="name"
    :refresh="refresh"
    :resource="resource"
  />
  <VCard>
    <TableHeader
      v-model="search"
      :bulk-actions="bulkActions"
      :deselect-all="deselectAll"
      :disabled="loading"
      :filters="filters"
      :has-search="hasSearch"
      :item-id="itemId"
      :loading="loading"
      :module="module"
      :name="name"
      :refresh="refresh"
      :resource="resource"
      :selected="selected"
      :title="title"
      @apply:filters="applyFilters"
      @reload:filters="reloadFilters"
    />

    <VDataTableServer
      v-model="selected"
      class="custom-table"
      :headers="headers.filter(h => !h.hidden)"
      hide-default-footer
      :item-value="itemId"
      :items="items"
      :items-length="pagination.total"
      :items-per-page="pagination.per_page"
      :loading="loading"
      :page="page"
      :show-select="hasBulkActions"
      @click:row="onRowClick"
      @update:sort-by="handleSortByUpdate"
    >
      <template #no-data>
        <div class="d-flex flex-column align-center justify-center py-6">
          <div class="text-caption text-medium-emphasis">
            {{ t(search ? 'admin::admin.table.no_matching_records_found' : 'admin::admin.table.no_data_available') }}
          </div>
        </div>
      </template>

      <template
        v-for="(slotConfig, key) in cellComponents"
        :key="key"
        #[`item.${key}`]="{ item }"
      >
        <component
          :is="slotConfig.component"
          :item="item"
          v-bind="slotConfig.props||{}"
        />
      </template>
      <template
        v-for="slotConfig in defaultCellComponents"
        :key="slotConfig.key"
        #[`item.${slotConfig.key}`]="{ item }"
      >
        <component
          :is="slotConfig.component"
          :column="slotConfig.key"
          :item="item"
        />
      </template>

      <template v-if="actions?.length>0" #item.action="{ item }">
        <TableRowActions
          :actions="actions"
          :item="item"
          :item-id="itemId"
          :module="module"
          :name="name"
          :refresh="refresh"
          :resource="resource"
        />
      </template>

    </VDataTableServer>
    <TablePagination
      v-if="hasPagination"
      v-model:page="page"
      :disabled="loading"
      :pagination="pagination"
      :per-page="perPage"
      @update:per-page="perPage = $event"
    />
  </VCard>
</template>

<style lang="scss" scoped>
::v-deep(.v-data-table thead) {
  background-color: rgb(var(--v-table-head-bg));
  color: rgb(var(--v-on-table-head-bg));
}

::v-deep(.v-data-table thead th) {
  border-top: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
}

::v-deep(.v-data-table ) {
  border-bottom: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
  border-right: 0;
}

</style>
