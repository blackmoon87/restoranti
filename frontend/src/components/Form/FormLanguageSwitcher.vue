<script lang="ts" setup>
  import type { SupportedLanguagesState } from '@/contracts'
  import { defineProps, ref, watch } from 'vue'
  import { useAppStore } from '@/stores'

  const props = defineProps<{ modelValue: SupportedLanguagesState }>()

  const emit = defineEmits(['update:modelValue'])

  const selectedLang = ref<SupportedLanguagesState>(props.modelValue)

  watch(selectedLang, val => {
    emit('update:modelValue', val)
  })

  watch(() => props.modelValue, val => {
    if (val.id !== selectedLang.value.id) {
      selectedLang.value = val
    }
  })
  const appStore = useAppStore()
</script>

<template>
  <div style="width: 120px">
    <VSelect
      v-model="selectedLang"
      density="compact"
      hide-details
      item-title="name"
      item-value="id"
      :items="appStore.supportedLanguages"
      return-object
      variant="outlined"
    >
      <template #prepend-inner>
        <VIcon>tabler-language</VIcon>
      </template>
    </VSelect>
  </div>
</template>
