<script lang="ts" setup>
  import type { TranslationRecord, TranslationRow } from '@/contracts'
  import { computed, ref } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useLanguage } from '@/composables/localization/language.ts'
  import { useAuth } from '@/composables/user/auth.ts'
  import { useAppStore } from '@/stores'

  const appStore = useAppStore()
  const { update, loadData } = useLanguage()
  const { t } = useI18n()
  const { can } = useAuth()

  const records = ref<TranslationRecord[]>([])
  const loading = ref(true)
  const editing = ref<{ key: string, lang: string, oldValue: string | null } | null>(null)
  const search = ref('')

  onMounted(async () => {
    records.value = (await loadData()) || []
    loading.value = false
  })

  const headers = computed(() => [
    { title: t('translation::translations.table.key'), value: 'key' },
    ...appStore.supportedLanguages.map(lang => ({
      title: lang.name,
      value: lang.id,
    })),
  ])

  const rows = computed<TranslationRow[]>(() =>
    records.value.map(item => ({
      key: item.key,
      ...item.translations,
    })),
  )

  const getTranslationRef = (key: string, lang: string) => {
    const record = records.value.find(t => t.key === key)
    return computed({
      get: () => record?.translations[lang] ?? '',
      set: val => {
        if (record) record.translations[lang] = val
      },
    })
  }

  const saveEdit = () => {
    if (editing.value != null) {
      const newValue = getTranslationRef(editing.value?.key as string, editing.value?.lang as string).value
      if (editing.value.oldValue != newValue) {
        update(
          editing.value?.key,
          editing.value?.lang,
          newValue,
        )
      }
    }
    editing.value = null
  }

  const filteredRecords = computed(() => {
    if (!search.value) return rows.value

    const keyword = search.value.toLowerCase()

    return rows.value.filter(row =>
      Object.values(row).some(value =>
        typeof value === 'string' && value?.toLowerCase().includes(keyword),
      ),
    )
  })

  const switchEditMode = (item: Record<string, any>, lang: Record<string, any>) => {
    if (can('admin.translations.edit')) {
      editing.value = { key: item.key, lang: lang.id, oldValue: item[lang.id] }
    }
  }
</script>

<template>
  <VDataTable
    :headers="headers"
    :hide-default-footer="loading"
    item-value="key"
    :items="filteredRecords"
    :loading="loading"
  >
    <template #top>
      <VRow class="pa-4 pb-0">
        <VSpacer />
        <VCol cols="12" md="3">
          <VTextField
            v-model="search"
            clearable
            :disabled="loading"
            :placeholder="t('admin::admin.table.search_placeholder')"
            prepend-inner-icon="tabler-search"
          />
        </VCol>
      </VRow>
    </template>
    <template #body="{ items }">
      <tr v-if="loading || items.length === 0">
        <td class="text-center pa-6" :colspan="headers.length">
          <div class="d-flex flex-column align-center justify-center">
            <template v-if="loading">
              <VProgressCircular class="mb-2" color="primary" indeterminate />
              <div class="text-caption text-medium-emphasis">
                {{ t('admin::admin.table.loading') }}
              </div>
            </template>
            <template v-else-if="items.length === 0 && search">
              <div class="text-caption text-medium-emphasis">
                {{ t('admin::admin.table.no_matching_records_found') }}
              </div>
            </template>
          </div>
        </td>
      </tr>
      <tr v-for="item in items" :key="item.key">
        <td class="font-weight-medium">{{ item.key }}</td>
        <td
          v-for="lang in appStore.supportedLanguages"
          :key="lang.id"
          class="translation-cell"
        >
          <div v-if="editing?.key === item.key && editing?.lang === lang.id">
            <VTextField
              v-model="getTranslationRef(item.key, lang.id).value"
              autofocus
              density="compact"
              hide-details
              @keyup.enter="saveEdit"
            >
              <template #append>
                <VBtn
                  color="default"
                  icon
                  size="small"
                  variant="text"
                  @click.stop="editing = null"
                >
                  <VIcon icon="tabler-x" />
                </VBtn>
                <VBtn
                  color="primary"
                  icon
                  size="small"
                  variant="text"
                  @click.stop="saveEdit"
                >
                  <VIcon icon="tabler-check" />
                </VBtn>
              </template>
            </VTextField>
          </div>
          <div
            v-else
            style="cursor: pointer;"
            @click="switchEditMode(item,lang)"
          >
            <span
              class="text-translation"
              :class="{ 'translation-cell--empty': !item[lang.id],'text-error':!item[lang.id],'text-blue':item[lang.id] }"
            >
              {{ item[lang.id as string] || t('translation::translations.table.empty') }}
            </span>
          </div>
        </td>
      </tr>
    </template>
  </VDataTable>
</template>

<style scoped>
.translation-cell {
  padding: 8px 12px;
  max-width: 320px;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
  font-size: 14px;
  color: #333;

  .translation-cell--empty {
    font-style: italic;
  }

  .text-blue {
    color: #3498db;
  }
}

.translation-cell:hover {
  .text-translation {
    text-decoration: underline;
  }
}
</style>
