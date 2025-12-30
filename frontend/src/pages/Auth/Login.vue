<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import authV1BottomShape from '@/assets/images/svg/auth-v1-bottom-shape.svg?url'
  import authV1TopShape from '@/assets/images/svg/auth-v1-top-shape.svg?url'
  import { useForm } from '@/composables/system/form.ts'
  import { useAuth } from '@/composables/user/auth.ts'
  import { useAppStore } from '@/stores'

  const auth = useAuth()
  const appStore = useAppStore()
  const { t } = useI18n()

  const form = useForm({
    identifier: '',
    password: '',
  })

  const isPasswordVisible = ref(false)

  const disabled = computed(() => form.loading.value || !form.state.identifier || !form.state.password)

  const submit = () => {
    form.submit(() => auth.login(form.state.identifier, form.state.password))
  }
</script>

<template>
  <div class="auth-wrapper d-flex align-center justify-center ">
    <div class="position-relative my-sm-16">
      <VImg
        class="text-primary auth-v1-top-shape d-none d-sm-block"
        :src="authV1TopShape"
      />

      <VImg
        class="text-primary auth-v1-bottom-shape d-none d-sm-block"
        :src="authV1BottomShape"
      />

      <VCard
        class="auth-card"
        :class="$vuetify.display.smAndUp ? 'pa-6' : 'pa-4'"
        max-width="460"
        :width="$vuetify.display.smAndUp ? '28rem' : ''"
      >
        <VCardItem class="justify-center">
          <RouterLink
            class="app-logo"
            to="/"
          >
            <img
              v-if="appStore.logo"
              alt="logo"
              height="50px"
              :src="appStore.logo"
              width="50px"
            >
            <h1 class="app-logo-title">
              {{ appStore.appName }}
            </h1>
          </RouterLink>
        </VCardItem>

        <VCardText>
          <h4 class="text-h4 mb-1">
            {{ t('user::auth.welcome_to_app', {app_name: appStore.appName}) }}
          </h4>
          <p class="mb-0">
            {{ t('user::auth.description', {app_name: appStore.appName}) }}
          </p>
        </VCardText>

        <VCardText>
          <VForm @submit.prevent="submit">
            <VRow>
              <VCol cols="12">
                <VTextField
                  v-model="form.state.identifier"
                  autofocus
                  :error="!!form.errors.value?.identifier"
                  :error-messages="form.errors.value?.identifier"
                  :label="t('user::attributes.auth.identifier')"
                  placeholder="admin@forkiva.app"
                  type="email"
                />
              </VCol>

              <VCol cols="12">
                <VTextField
                  v-model="form.state.password"
                  :append-inner-icon="isPasswordVisible ? 'tabler-eye' : 'tabler-eye-off'"
                  autocomplete="password"
                  :error="!!form.errors.value?.password"
                  :error-messages="form.errors.value?.password"
                  :label="t('user::attributes.auth.password')"
                  :placeholder="t('user::attributes.auth.password')"
                  :type="isPasswordVisible ? 'text' : 'password'"
                  @click:append-inner="isPasswordVisible = !isPasswordVisible"
                />

              </VCol>
              <VCol cols="12">
                <VBtn
                  block
                  :disabled="disabled"
                  :loading="form.loading.value"
                  type="submit"
                >
                  {{ t('user::auth.login') }}
                </VBtn>
              </VCol>

            </VRow>
          </VForm>
        </VCardText>
      </VCard>
    </div>
  </div>
</template>

<style lang="scss" scoped>
@use "@/core/scss/template/pages/page-auth";
</style>
