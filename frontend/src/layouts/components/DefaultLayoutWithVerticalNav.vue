<script lang="ts" setup>
  import { useAuth } from '@/composables/user/auth.ts'
  import VerticalNavLayout from '@/core/layouts/components/VerticalNavLayout.vue'

  import Footer from '@/layouts/components/Footer.vue'
  import HeaderPage from '@/layouts/components/HeaderPage.vue'
  import KitchenViewer from '@/layouts/components/KitchenViewer.vue'
  import NavbarAction from '@/layouts/components/NavbarAction.vue'
  import NavbarFullscreenSwitcher from '@/layouts/components/NavbarFullscreenSwitcher.vue'
  import NavbarLanguageSwitcher from '@/layouts/components/NavbarLanguageSwitcher.vue'

  import NavbarThemeSwitcher from '@/layouts/components/NavbarThemeSwitcher.vue'
  import NavbarViewPos from '@/layouts/components/NavbarViewPos.vue'

  import NavItems from '@/layouts/components/NavItems.vue'
  import UserProfile from '@/layouts/components/UserProfile/Index.vue'
  import { useAppStore } from '@/stores'

  const appStore = useAppStore()
  const { can } = useAuth()
  const route = useRoute()
  const sidebarLgNone = computed(() => !['admin.pos.kitchen_viewer', 'admin.pos.index'].includes((route.name as string)))
  const isPosScreen = computed(() => ['admin.pos.index', 'admin.pos.kitchen_viewer'].includes((route.name as string)))
</script>

<template>
  <VerticalNavLayout :class="{'pos-layout': isPosScreen}">
    <template #navbar="{ toggleVerticalOverlayNavActive }">
      <div class="d-flex h-100 align-center">
        <div id="main-header-left-content" class="d-flex align-center w-50 gap-3">
          <NavbarAction :class="{'d-lg-none':sidebarLgNone}">
            <IconBtn @click="toggleVerticalOverlayNavActive(true)">
              <VIcon icon="tabler-menu-2" />
            </IconBtn>
          </NavbarAction>
        </div>

        <VSpacer />
        <template v-if="!['admin.pos.kitchen_viewer','admin.pos.index'].includes((route?.name as string))">
          <KitchenViewer
            v-if="can('admin.pos.kitchen_viewer')"
            class="me-2"
          />
          <NavbarViewPos v-if="can('admin.pos.index')" class="me-2" />
        </template>
        <NavbarFullscreenSwitcher class="me-2" />
        <NavbarThemeSwitcher class="me-2" />
        <NavbarLanguageSwitcher class="me-2" />
        <UserProfile />
      </div>

    </template>

    <template #vertical-nav-header="{ toggleIsOverlayNavActive }">
      <RouterLink
        class="app-logo app-title-wrapper"
        to="/admin"
      >
        <img
          v-if="appStore.logo"
          alt="logo"
          :src="appStore.logo"
          width="40px"
        >
        <h1 class="app-logo-title">
          {{ appStore.appName }}
        </h1>
      </RouterLink>
      <IconBtn
        class="d-block"
        :class="{'d-lg-none':sidebarLgNone}"
        @click="toggleIsOverlayNavActive(false)"
      >
        <VIcon icon="bx-x" />
      </IconBtn>
    </template>
    <template #vertical-nav-content>
      <NavItems />
    </template>
    <HeaderPage />
    <slot />
    <template v-if="(route?.name as string) !='admin.pos.index'" #footer>
      <Footer />
    </template>
  </VerticalNavLayout>
</template>

<style lang="scss" scoped>
.meta-key {
  border: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
  border-radius: 6px;
  block-size: 1.5625rem;
  line-height: 1.3125rem;
  padding-block: 0.125rem;
  padding-inline: 0.25rem;
}

.app-logo {
  display: flex;
  align-items: center;
  column-gap: 0.75rem;

  .app-logo-title {
    font-size: 1.25rem;
    font-weight: 500;
    line-height: 1.75rem;
    text-transform: uppercase;
  }
}
</style>
