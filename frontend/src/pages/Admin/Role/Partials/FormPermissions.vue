<script lang="ts" setup>
  import { computed, ref } from 'vue'
  import { useI18n } from 'vue-i18n'

  const props = defineProps<{
    permissions: {
      title: string
      actions: {
        id: string
        name: string
      }[]
    }[]
    modelValue: string[]
  }>()

  const emit = defineEmits<{
    (e: 'update:modelValue', value: string[]): void
  }>()

  const { t } = useI18n()

  const selectedPermissions = ref<string[]>([...props.modelValue])

  const allIds = computed(() =>
    props.permissions.flatMap(p => p.actions.map(a => a.id)),
  )

  const isSelected = (id: string) => selectedPermissions.value.includes(id)

  const togglePermission = (id: string, checked: boolean | null) => {
    const set = new Set(selectedPermissions.value)
    checked ? set.add(id) : set.delete(id)
    selectedPermissions.value = Array.from(set)
  }

  const isCardFullySelected = (actions: { id: string }[]) =>
    actions.every(a => isSelected(a.id))

  const toggleCard = (actions: { id: string }[], checked: boolean | null) => {
    const current = new Set(selectedPermissions.value)
    for (const { id } of actions) {
      checked ? current.add(id) : current.delete(id)
    }
    selectedPermissions.value = Array.from(current)
  }

  const globalSwitch = computed({
    get: () => selectedPermissions.value.length === allIds.value.length,
    set: (checked: boolean) => {
      selectedPermissions.value = checked ? [...allIds.value] : []
    },
  })

  // Emit model update
  watch(selectedPermissions, val => {
    emit('update:modelValue', val)
  })
</script>

<template>
  <VCol cols="12">
    <VCard>
      <VCardTitle class="mb-2 d-flex align-center justify-space-between">
        <div class="d-flex align-center">
          <VIcon class="me-2" icon="tabler-shield-cog" size="20" />
          {{ t('user::roles.form.cards.permissions') }}
        </div>
        <VSwitch v-model="globalSwitch" hide-details inset />
      </VCardTitle>
      <VCardText>
        <VRow>
          <VCol
            v-for="(permission, index) in permissions"
            :key="index"
            cols="12"
            md="3"
          >
            <VCard class="model-permission-container">
              <VCardTitle class="d-flex justify-space-between align-center border-b">
                {{ permission.title }}
                <VSwitch
                  hide-details
                  inset
                  :model-value="isCardFullySelected(permission.actions)"
                  @update:model-value="val => toggleCard(permission.actions, val)"
                />
              </VCardTitle>
              <VCardText>
                <div
                  v-for="action in permission.actions"
                  :key="action.id"
                  class="d-flex justify-space-between align-center py-1"
                >
                  <span>{{ action.name }}</span>
                  <VSwitch
                    hide-details
                    inset
                    :model-value="isSelected(action.id)"
                    @update:model-value="val => togglePermission(action.id, val)"
                  />
                </div>
              </VCardText>
            </VCard>
          </VCol>
        </VRow>
      </VCardText>
    </VCard>
  </VCol>
</template>

<style scoped>
.model-permission-container {
  min-height: 300px;
  border: 1px dashed #ccc;
}

.border-b {
  border-bottom: 1px solid rgba(0, 0, 0, 0.12);
}
</style>
