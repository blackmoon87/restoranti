<script lang="ts" setup>
  import type { AxiosError } from 'axios'
  import { computed } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useToast } from 'vue-toastification'
  import { useOrder } from '@/composables/sale/order.ts'
  import { useForm } from '@/composables/system/form.ts'
  import FinalizePayment from './FinalizePayment/Index.vue'
  import OrderSummary from './OrderSummary/Index.vue'

  const props = defineProps<{
    modelValue: boolean
    orderId: string | number
    registerId: number
    sessionId: number
  }>()

  const emit = defineEmits<{
    (e: 'update:modelValue', value: boolean): void
    (e: 'payment-added'): void
  }>()

  const { getPaymentMeta } = useOrder()
  const toast = useToast()
  const { t } = useI18n()

  const form = useForm<{
    payments: {
      method: string | null
      amount: number | null
      transaction_id: string | null
    }[]
    register_id: number
    session_id: number
    payment_mode: string
    customer_given_amount: string
    change_return: string
    with_print: boolean
  }>({
    payments: [],
    register_id: props.registerId,
    session_id: props.sessionId,
    payment_mode: 'full',
    customer_given_amount: '',
    change_return: '',
    with_print: false,
  })

  const { storePayment } = useOrder()

  const loading = ref(false)
  const meta = ref<{
    paymentMethods: { id: string, name: string }[]
    paymentModes: any[]
    order: Record<string, any>
  }>({
    paymentMethods: [],
    paymentModes: [],
    order: {},
  })

  const dialogModel = computed({
    get: () => props.modelValue,
    set: (val: boolean) => emit('update:modelValue', val),
  })

  const close = () => emit('update:modelValue', false)

  const loadMeta = async () => {
    try {
      loading.value = true
      const response = (await getPaymentMeta(props.orderId)).data.body
      meta.value.paymentMethods = response.payment_methods
      meta.value.paymentModes = response.payment_modes
      meta.value.order = response.order
      addPayment(Number.parseFloat(response.order.due_amount.amount.toFixed(3)))
    } catch (error) {
      toast.error((error as AxiosError<{
        message?: string
      }>).response?.data?.message || t('core::errors.an_unexpected_error_occurred'))
      close()
    } finally {
      loading.value = false
    }
  }

  onBeforeMount(async () => {
    await loadMeta()
  })

  const finalDueAmount = computed(() => {
    return (Math.round(meta.value.order?.due_amount.amount * 1000) / 1000) - (Math.round(currentTotalPaid.value * 1000) / 1000)
  })

  const totalCashPayment = computed(() => {
    return (form.state.payments
      .filter(p => p.method === 'cash')
      .reduce((total, p) => total + (Number(p.amount) || 0), 0))
  })

  watch(
    () => form.state.customer_given_amount,
    newVal => {
      const amountToBePaid = totalCashPayment.value
      const customerGivenAmount = Number.parseFloat(newVal)

      form.state.change_return
        = (Number.isNaN(customerGivenAmount) || Number.isNaN(amountToBePaid))
          || (customerGivenAmount < amountToBePaid)
          ? '0'
          : (customerGivenAmount - amountToBePaid).toFixed(3)
    },
  )

  const hasCashPayment = computed(() => totalCashPayment.value > 0)

  const currentTotalPaid = computed(() => {
    return (form.state.payments
      .reduce((total, p) => total + (Number(p.amount) || 0), 0))
  })

  watch(
    () => form.state.payments,
    () => {
      if (!hasCashPayment.value) {
        form.state.customer_given_amount = ''
      }
    },
    { deep: true },
  )

  const addPayment = (defaultAmount: number | null = null) => {
    form.state.payments.push({
      method: meta.value.paymentMethods.length > 0
        ? (meta.value.paymentMethods[0]?.id || null)
        : null,
      amount: defaultAmount,
      transaction_id: null,
    })
  }

  const isSubmitDisabled = computed(() => {
    if (!form.loading.value && currentTotalPaid.value > 0) {
      if (hasCashPayment.value && Number.parseFloat(form.state.customer_given_amount || '0') < totalCashPayment.value) {
        return true
      }

      if (form.state.payment_mode == 'full' && finalDueAmount.value == 0) {
        return false
      } else if (form.state.payment_mode == 'partial' && finalDueAmount.value > 0) {
        return false
      }
    }
    return true
  })

  const submit = async (withPrint = false) => {
    form.state.with_print = withPrint
    if (
      !form.loading.value
      && await form.submit(() => storePayment(props.orderId, form.state))
    ) {
      emit('payment-added')
      close()
    } else {
      form.state.with_print = false
    }
  }
</script>

<template>
  <VDialog
    v-model="dialogModel"
    height="80vh"
    max-width="80%"
    persistent
    scrollable
  >
    <VCard>
      <div v-if="loading" class="d-flex h-100 justify-center align-center py-16">
        <VProgressCircular color="primary" indeterminate size="50" />
      </div>
      <VRow v-else no-gutters>
        <VCol cols="12" md="9">
          <FinalizePayment
            :final-due-amount="finalDueAmount"
            :form="form"
            :has-cash-payment="hasCashPayment"
            :is-submit-disabled="isSubmitDisabled"
            :meta="meta"
            @add-payment="addPayment"
            @close="close"
            @submit="submit"
          />
        </VCol>
        <VCol cols="12" md="3">
          <OrderSummary
            :change-return="form.state.change_return"
            :current-total-paid="currentTotalPaid"
            :customer-given-amount="form.state.customer_given_amount"
            :final-due-amount="finalDueAmount"
            :has-cash-payment="hasCashPayment"
            :order="meta.order"
          />
        </VCol>
      </VRow>
    </VCard>
  </VDialog>
</template>
