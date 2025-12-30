<script lang="ts" setup>
  import { useI18n } from 'vue-i18n'
  import { useAuth } from '@/composables/user/auth.ts'
  import VerticalNavGroup from '@/core/layouts/components/VerticalNavGroup.vue'
  import VerticalNavLink from '@/core/layouts/components/VerticalNavLink.vue'
  import VerticalNavSectionTitle from '@/core/layouts/components/VerticalNavSectionTitle.vue'
  import { sidebarItems } from '@/router/sidebar.ts'

  const { t } = useI18n()
  const { hasPermission } = useAuth()
</script>

<template>

  <template v-for="item in sidebarItems" :key="item.key">
    <VerticalNavLink
      v-if="!item.isHeading && !item.children && (!item.permission || hasPermission(item.permission))"
      :item="{
        title: t(item.label),
        to: item.to,
        icon:item.icon||undefined,
        href:item.href,
        target:item.target,
        disable:item.disable,
        badgeContent:item.badgeContent,
        badgeClass:item.badgeClass
      }"
    />
    <VerticalNavGroup
      v-if="!item.isHeading && item.children && (!item.permission || hasPermission(item.permission))"
      :item="{
        title: t(item.label),
        icon:item.icon,
      }"
    >
      <template v-for="subItem in item.children" :key="subItem.key">
        <VerticalNavLink
          v-if="!item.isHeading && (!subItem.permission || hasPermission(subItem.permission))"
          :item="{
            title: t(subItem.label),
            to: subItem.to,
            icon:subItem.icon,
            href:subItem.href,
            target:subItem.target,
            disable:subItem.disable,
            badgeContent:subItem.badgeContent,
            badgeClass:subItem.badgeClass
          }"
        />
      </template>
    </VerticalNavGroup>
    <VerticalNavSectionTitle
      v-if="item.isHeading && (!item.permission || hasPermission(item.permission))"
      :item="{
        heading: t(item.label),
      }"
    />
  </template>

</template>
