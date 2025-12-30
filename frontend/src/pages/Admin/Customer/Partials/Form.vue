<script lang="ts" setup>
  import type { RouteLocationRaw } from 'vue-router'
  import { defineProps } from 'vue'
  import { useI18n } from 'vue-i18n'
  import { useForm } from '@/composables/system/form.ts'
  import { useCustomer } from '@/composables/user/customer.ts'

  const props = defineProps<{
    item?: Record<string, any> | null
    action: 'update' | 'create'
  }>()

  const { t } = useI18n()

  const { getFormMeta, update, store } = useCustomer()
  const router = useRouter()

  const meta = ref({ genders: [], countries: [] })
  const form = useForm({
    name: props.item?.name,
    username: props.item?.username,
    phone_country_iso_code: props.item?.phone_country_iso_code,
    phone: props.item?.national_phone,
    email: props.item?.email,
    gender: props.item?.gender?.id,
    is_active: props.item?.is_active || false,
    password: null,
    password_confirmation: null,
  })

  const submit = async () => {
    if (
      !form.loading.value
      && await form.submit(() => props.action == 'create' ? store(form.state) : update(props.item?.id, form.state))
    ) {
      await router.push({ name: 'admin.customers.index' } as unknown as RouteLocationRaw)
    }
  }

  onBeforeMount(async () => {
    try {
      const response = (await getFormMeta()).data.body
      meta.value.genders = response.genders
      meta.value.countries = response.countries
    } catch {
    /* Empty */
    }
  })
</script>

<template>
  <BaseForm
    :action="action"
    :loading="form.loading.value"
    resource="customers"
    @submit="submit"
  >
    <VRow>
      <VCol cols="12" md="8">
        <VRow>
          <VCol cols="12">
            <VCard>
              <VCardTitle class="d-flex justify-space-between align-center mb-2">
                <div class="d-flex align-center">
                  <VIcon class="me-2" icon="tabler-id" size="20" />
                  <span>{{ t('user::customers.form.cards.user_information') }}</span>
                </div>
              </VCardTitle>
              <VCardText>
                <VRow>
                  <VCol cols="12">
                    <VTextField
                      v-model="form.state.name"
                      :error="!!form.errors.value?.name"
                      :error-messages="form.errors.value?.name"
                      :label="t('user::attributes.users.name')"
                    />
                  </VCol>
                  <VCol cols="12" md="6">
                    <VSelect
                      v-model="form.state.phone_country_iso_code"
                      :error="!!form.errors.value?.phone_country_iso_code"
                      :error-messages="form.errors.value?.phone_country_iso_code"
                      item-title="name"
                      item-value="id"
                      :items="meta.countries"
                      :label="t('user::attributes.users.phone_country_iso_code')"
                    />
                  </VCol>
                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.state.phone"
                      :error="!!form.errors.value?.phone"
                      :error-messages="form.errors.value?.phone"
                      :label="t('user::attributes.users.phone')"
                    />
                  </VCol>
                  <VCol cols="12">
                    <VCheckbox
                      v-model="form.state.is_active"
                      :label="t('user::attributes.users.is_active')"
                    />
                  </VCol>
                </VRow>
              </VCardText>
            </VCard>
          </VCol>
          <VCol cols="12">
            <VCard>
              <VCardTitle class="d-flex justify-space-between align-center mb-2">
                <div class="d-flex align-center">
                  <VIcon class="me-2" icon="tabler-info-circle" size="20" />
                  <span>{{ t('user::customers.form.cards.user_details') }}</span>
                </div>
              </VCardTitle>
              <VCardText>
                <VRow>
                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.state.username"
                      :error="!!form.errors.value?.username"
                      :error-messages="form.errors.value?.username"
                      :label="t('user::attributes.users.username')"
                    />
                  </VCol>
                  <VCol cols="12" md="6">
                    <VTextField
                      v-model="form.state.email"
                      :error="!!form.errors.value?.email"
                      :error-messages="form.errors.value?.email"
                      :label="t('user::attributes.users.email')"
                    />
                  </VCol>
                  <VCol cols="12" md="6">
                    <VSelect
                      v-model="form.state.gender"
                      :error="!!form.errors.value?.gender"
                      :error-messages="form.errors.value?.gender"
                      item-title="name"
                      item-value="id"
                      :items="meta.genders"
                      :label="t('user::attributes.users.gender')"
                    />
                  </VCol>
                </VRow>
              </VCardText>
            </VCard>
          </VCol>
        </VRow>
      </VCol>
      <VCol cols="12" md="4">
        <VCard>
          <VCardTitle class="d-flex justify-space-between align-center mb-2">
            <div class="d-flex align-center">
              <VIcon class="me-2" icon="tabler-key" size="20" />
              <span>{{ t('user::customers.form.cards.security') }}</span>
            </div>
          </VCardTitle>
          <VCardText>
            <VRow>
              <VCol cols="12">
                <VTextField
                  v-model="form.state.password"
                  :error="!!form.errors.value?.password"
                  :error-messages="form.errors.value?.password"
                  :label="t('user::attributes.users.password')"
                  type="password"
                />
              </VCol>
              <VCol cols="12">
                <VTextField
                  v-model="form.state.password_confirmation"
                  :error="!!form.errors.value?.password_confirmation"
                  :error-messages="form.errors.value?.password_confirmation"
                  :label="t('user::attributes.users.password_confirmation')"
                  type="password"
                />
              </VCol>
            </VRow>
          </VCardText>
        </VCard>

      </VCol>
    </VRow>
  </BaseForm>
</template>
