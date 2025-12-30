<script lang="ts" setup>
  import type { TableAction } from '@/contracts'
  import { useTableAction } from '@/composables/system/tableAction.ts'

  const props = defineProps<{
    actions: TableAction[]
    refresh: () => void
    resource: string
    name: string
    module: string
    itemId: string
  }>()

  const {
    isVisible,
    isDisabled,
    onClick,
    getLabel,
    getColor,
    getIcon,
  } = useTableAction(
    props.resource,
    props.name,
    props.module,
    props.itemId,
    props.refresh,
  )

</script>

<template>
  <div class="d-flex justify-end gap-2 mb-3">
    <template
      v-for="action in actions"
      :key="action.key"
    >
      <VMenu v-if="isVisible(action) && action.type === 'dropdown'">
        <template #activator="{ props:menuProps }">
          <VBtn
            color="primary"
            :disabled="isDisabled(action)"
            :loading="action.loading"
            v-bind="menuProps"
          >
            <VIcon v-if="getIcon(action)" :icon="getIcon(action)" start />
            {{ getLabel(action) }}
            <VIcon end icon="tabler-chevron-down" />
          </VBtn>
        </template>

        <VList>
          <VListItem
            v-for="option in action.options"
            :key="option.id"
            @click="()=>onClick(action,option)"
          >
            <VListItemTitle>
              {{ option.name }}
            </VListItemTitle>
          </VListItem>
        </VList>
      </VMenu>
      <VTooltip
        v-else-if="isVisible(action)"
        :text="action.tooltip || getLabel(action)"
      >
        <template #activator="{ props: tooltipProps }">
          <VBtn
            :color="getColor(action)"
            :disabled="isDisabled(action)"
            :loading="action.loading"
            v-bind="tooltipProps"
            @click="()=>onClick(action)"
          >
            <VIcon v-if="getIcon(action)" :icon="getIcon(action)" start />
            {{ getLabel(action) }}
          </VBtn>
        </template>
      </VTooltip>
    </template>
  </div>
</template>
