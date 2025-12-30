<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'

  const props = defineProps<{
    isSubmitDisabled: boolean
    form: Record<string, any>
  }>()

  defineEmits<{
    (e: 'close'): void
    (e: 'submit', value?: boolean): void
  }>()

  const { t } = useI18n()

  const { with_print } = toRefs(props.form.state)

</script>

<template>
  <div class="card-footer ga-4">
    <VBtn color="grey-300" :disabled="form.loading.value" @click="$emit('close')">
      <VIcon icon="tabler-x" start />
      {{ t('admin::admin.buttons.cancel') }}
    </VBtn>
    <VBtn
      color="secondary"
      :disabled="isSubmitDisabled"
      :loading="form.loading.value && with_print"
      @click="$emit('submit',true)"
    >
      <VIcon icon="tabler-printer" start />
      {{
        t(`order::orders.${form.state.payment_mode == 'full' ? 'submit_and_print_invoice' : 'submit_and_print_bill'}`)
      }}
    </VBtn>
    <VBtn
      color="primary"
      :disabled="isSubmitDisabled"
      :loading="form.loading.value && !with_print"
      @click="$emit('submit')"
    >
      <VIcon icon="tabler-check" start />
      {{ t('admin::admin.buttons.submit') }}
    </VBtn>
  </div>
</template>

<style lang="scss" scoped>

.card-footer {
  padding: 1.5rem;
  display: flex;
  justify-content: end;
}
</style>
