<script lang="ts" setup>
  import type { NavLink } from '@/core/layouts/types'

  const props = defineProps<{ item: NavLink }>()
  const route = useRoute()

  const isActive = computed(() => {
    return route.name.split('.').filter(Boolean).slice(0, 2).join('.') === props.item.to?.name.split('.').filter(Boolean).slice(0, 2).join('.')
  })

</script>

<template>
  <li
    class="nav-link"
    :class="{ disabled: item.disable }"
  >
    <Component
      :is="item.to ? 'RouterLink' : 'a'"
      :class="{'router-main-link-active':isActive}"
      :href="item.href"
      :target="item.target"
      :to="item.to"
    >
      <VIcon
        class="nav-item-icon"
        :icon="item.icon || 'tabler-circle-filled'"
      />
      <!-- 👉 Title -->
      <span class="nav-item-title">
        {{ item.title }}
      </span>
      <span
        class="nav-item-badge"
        :class="item.badgeClass"
      >
        {{ item.badgeContent }}
      </span>
    </Component>
  </li>
</template>

<style lang="scss">
.layout-vertical-nav {
  .nav-link a {
    display: flex;
    align-items: center;
    cursor: pointer;
  }
}
</style>
