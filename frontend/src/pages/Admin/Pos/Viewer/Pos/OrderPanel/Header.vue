<script lang="ts" setup>
  import type { UseCart } from '@/contracts/types/cart.ts'
  import type { PosForm, PosMeta } from '@/contracts/types/pos_viewer.ts'
  import { defineProps, ref } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useAuth } from '@/composables/user/auth.ts'
  import AvailableGiftsDialog from '@/pages/Admin/Pos/Viewer/Pos/Dialogs/AvailableGifts/Index.vue'
  import RewardsDialog from '@/pages/Admin/Pos/Viewer/Pos/Dialogs/Rewards/Index.vue'

  const props = defineProps<{
    form: PosForm
    meta: PosMeta
    cart: UseCart
  }>()

  const { t } = useI18n()
  const { can } = useAuth()

  const { processing, data, addCustomer, removeCustomer } = props.cart

  const showRewardsDialog = ref(false)
  const showGiftDialog = ref(false)
  const { form } = toRefs(props)

  watch(
    () => data.value.customer,
    async (newValue, oldValue) => {
      if (form.value.mode === 'edit' && form.value.skipFirst) {
        form.value.skipFirst = false
        return
      }
      if (newValue?.id !== oldValue?.id) {
        await (newValue ? addCustomer(newValue.id) : removeCustomer())
      }
    })

  const showAvailableGifts = () => {
    showGiftDialog.value = true
  }
  const showRewards = () => {
    if (can('admin.loyalty_gifts.index_rewards')) {
      showRewardsDialog.value = true
    }
  }

</script>

<template>
  <div class="mt-2 d-flex align-center ga-2">
    <VAutocomplete
      v-model="form.waiter"
      autocomplete="off"
      class=" flex-grow-1"
      clearable
      item-title="name"
      item-value="id"
      :items="meta.waiters"
      :menu-props="{ maxHeight: 250 }"
      :placeholder="t('pos::pos_viewer.select_waiter')"
      prepend-inner-icon="tabler-user-pentagon"
      return-object
      width="100px"
    />
    <VAutocomplete
      v-model="data.customer"
      autocomplete="off"
      class=" flex-grow-1"
      :clearable="!processing"
      item-title="name"
      item-value="id"
      :items="meta.customers"
      :menu-props="{ maxHeight: 250 }"
      :placeholder="t('pos::pos_viewer.select_customer')"
      prepend-inner-icon="tabler-users"
      :readonly="processing"
      return-object
      width="100px"
    />
    <VMenu>
      <template #activator="{ props:menuProps }">
        <VBtn
          color="error"
          :disabled="processing || !data.customer"
          style="width: 130px"
          v-bind="menuProps"
        >
          <VIcon icon="tabler-gift" start />
          {{ t('admin::admin.buttons.actions') }}
          <VIcon end icon="tabler-chevron-down" />
        </VBtn>
      </template>

      <VList>
        <VListItem v-if="can('admin.loyalty_gifts.index_rewards')" @click="showRewards">
          <VListItemTitle>
            <VIcon class="mr-2" icon="tabler-coins" start />
            {{ t('pos::pos_viewer.redeem_with_points') }}
          </VListItemTitle>
        </VListItem>

        <VListItem @click="showAvailableGifts">
          <VListItemTitle>
            <VIcon class="mr-2" icon="tabler-gift-card" start />
            {{ t('pos::pos_viewer.view_available_gifts') }}
          </VListItemTitle>
        </VListItem>
      </VList>
    </VMenu>
  </div>

  <AvailableGiftsDialog
    v-if="data.customer?.id && showGiftDialog"
    v-model="showGiftDialog"
    :cart="cart"
    :customer-id="data.customer?.id"
  />

  <RewardsDialog
    v-if="data.customer?.id && can('admin.loyalty_gifts.index_rewards') && showRewardsDialog"
    v-model="showRewardsDialog"
    :customer-id="data.customer?.id"
  />
</template>
