<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import { useAuthStore } from '@/stores'
  import LogoutDialog from './Dialogs/Logout.vue'
  import MyAccountDialog from './Dialogs/MyAccount.vue'
  import UpdatePassword from './Dialogs/UpdatePassword.vue'

  const authStore = useAuthStore()
  const { t } = useI18n()
  const showLogoutDialog = ref(false)
  const showMyAccountDialog = ref(false)
  const showUpdatePasswordDialog = ref(false)

</script>

<template>
  <div class="user-avatar-container">
    <VAvatar class="cursor-pointer" color="primary">
      <VImg :src="authStore.getUser?.profile_photo_url" />
      <VMenu
        activator="parent"
        location="bottom end"
        offset="14px"
        width="250"
      >
        <VList>
          <VListItem>
            <template #prepend>
              <VListItemAction start>
                <VAvatar color="primary">
                  <VImg :src="authStore.getUser?.profile_photo_url" />
                </VAvatar>
              </VListItemAction>
            </template>

            <VListItemTitle class="font-weight-bold d-flex align-center gap-2">
              {{ authStore.getUser?.name }}
              <RoleBadge v-if="authStore.getUser?.role" :role="authStore.getUser?.role" />
            </VListItemTitle>
            <VListItemSubtitle>{{ authStore.getUser?.email }}</VListItemSubtitle>
          </VListItem>
          <VDivider />
          <VListItem @click="showMyAccountDialog=true">
            <template #prepend>
              <VIcon icon="tabler-user-hexagon" />
            </template>
            <VListItemTitle>{{ t("admin::navbar.my_account") }}</VListItemTitle>
          </VListItem>
          <VListItem @click="showUpdatePasswordDialog=true">
            <template #prepend>
              <VIcon icon="tabler-lock-square-rounded" />
            </template>
            <VListItemTitle>{{ t("admin::navbar.update_password") }}</VListItemTitle>
          </VListItem>
          <VListItem @click="showLogoutDialog=true">
            <template #prepend>
              <VIcon icon="tabler-logout" />
            </template>
            <VListItemTitle>{{ t("admin::navbar.logout") }}</VListItemTitle>
          </VListItem>
        </VList>
      </VMenu>
    </VAvatar>
  </div>
  <MyAccountDialog v-if="showMyAccountDialog" v-model="showMyAccountDialog" />
  <LogoutDialog v-if="showLogoutDialog" v-model="showLogoutDialog" />
  <UpdatePassword v-if="showUpdatePasswordDialog" v-model="showUpdatePasswordDialog" />
</template>

<style scoped>
.user-avatar-container {
  border-radius: 50%;
  border: 1px solid #ededed;
  padding: 0.13rem;
}
</style>
