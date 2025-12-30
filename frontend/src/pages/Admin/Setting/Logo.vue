<script lang="ts" setup>

  import type { LogoSettings, LogoSettingsResponse } from '@/contracts/state/settings.ts'
  import { useI18n } from 'vue-i18n'
  import { useSetting } from '@/composables/setting.ts'
  import { useForm } from '@/composables/system/form.ts'
  import { SettingSection } from '@/enums/settingSection.ts'

  const { getSettings, store, update } = useSetting()
  const { t } = useI18n()

  const form = useForm<{
    logo: number | null
    favicon: number | null
  }>({
    logo: null,
    favicon: null,
  })

  const logos = ref<LogoSettings>({
    logo: null,
    favicon: null,
  })

  onBeforeMount(async () => {
    const response: LogoSettingsResponse | false = await getSettings(SettingSection.Logo)
    if (response !== false) {
      form.state.logo = response.settings.logo?.id
      form.state.favicon = response.settings.favicon?.id
      logos.value = response.settings
    }
  })

  const submit = () => {
    form.submit(() => update(SettingSection.Logo, form.state))
  }
</script>

<template>
  <PageLoader :loading="store.loading" />
  <VForm v-if="!store.loading" @submit.prevent="submit">
    <VRow>
      <VCol cols="12" md="6">
        <SinglePicker
          :key="logos?.logo?.id"
          v-model="form.state.logo"
          :error="form.errors.value?.logo"
          :label="t('setting::attributes.settings.logo')"
          :media="logos?.logo"
          mime="image"
        />
      </VCol>
      <VCol cols="12" md="6">
        <SinglePicker
          :key="logos?.favicon?.id"
          v-model="form.state.favicon"
          :error="form.errors.value?.favicon"
          :label="t('setting::attributes.settings.favicon')"
          :media="logos?.favicon"
          mime="image"
        />
      </VCol>
    </VRow>
    <VRow>
      <VCol cols="12">
        <VBtn
          :disabled="form.loading.value"
          :loading="form.loading.value"
          type="submit"
        >
          <VIcon icon="tabler-settings-cog" start />
          {{ t('admin::admin.buttons.save') }}
        </VBtn>
      </VCol>
    </VRow>
  </VForm>
</template>
