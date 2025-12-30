<script lang="ts" setup>
  import DefaultLayoutWithVerticalNav from '@/layouts/components/DefaultLayoutWithVerticalNav.vue'

  const route = useRoute()

  const routerViewKey = computed(() => route.name + '-' + JSON.stringify(route.params) + '-' + JSON.stringify(route.query))

</script>

<template>
  <DefaultLayoutWithVerticalNav>
    <RouterView :key="routerViewKey" />
  </DefaultLayoutWithVerticalNav>
</template>

<style lang="scss">
@use "@/core/layouts/styles/default-layout";
</style>
