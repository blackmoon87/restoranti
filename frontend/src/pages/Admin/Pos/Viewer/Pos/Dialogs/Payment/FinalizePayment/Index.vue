<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import Footer from './Footer.vue'
  import PaymentMode from './PaymentMode.vue'
  import Payments from './Payments.vue'

  const props = defineProps<{
    meta: Record<string, any>
    form: Record<string, any>
    hasCashPayment: boolean
    finalDueAmount: number
    isSubmitDisabled: boolean
  }>()

  defineEmits<{
    (e: 'close' | 'add-payment'): void
    (e: 'submit', value: boolean): void
  }>()

  const { t } = useI18n()

  const { customer_given_amount, change_return } = toRefs(props.form.state)

</script>

<template>
  <div class="finalize-payment-wrapper">
    <VCardText>
      <h3 class="title">{{ t('order::orders.finalize_payment') }}</h3>
      <PaymentMode :form="form" :meta="meta" />
      <Payments :form="form" :meta="meta" @add-payment="$emit('add-payment')" />
      <VRow v-if="hasCashPayment" class="mt-6">
        <VCol cols="12" md="6">
          <VTextField
            v-model="customer_given_amount"
            v-decimal-en
            :error="!!form.errors.value?.customer_given_amount"
            :error-messages="form.errors.value?.customer_given_amount"
            :label="t('order::attributes.payments.customer_given_amount')"
            :readonly="form.loading.value"
          />
        </VCol>
        <VCol cols="12" md="6">
          <VTextField
            v-model="change_return"
            disabled
            :error="!!form.errors.value?.change_return"
            :error-messages="form.errors.value?.change_return"
            :label="t('order::attributes.payments.change_return')"
          />
        </VCol>
      </VRow>
    </VCardText>
    <Footer
      :form="form"
      :is-submit-disabled="isSubmitDisabled"
      @close="$emit('close')"
      @submit="(withPrint:boolean=false)=>$emit('submit',withPrint)"
    />
  </div>
</template>

<style lang="scss" scoped>
.finalize-payment-wrapper {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 100%;
}

.title {
  font-weight: bold;
  font-size: 1.6rem;
  margin-bottom: 2rem;
}

</style>
