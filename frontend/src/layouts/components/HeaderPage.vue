<script lang="ts" setup>
  import type { BreadcrumbItem } from 'vuetify/lib/components/VBreadcrumbs/VBreadcrumbs.js'
  import { computed } from 'vue'
  import { type RouteLocationMatched, useRoute } from 'vue-router'
  import { useLanguage } from '@/composables/localization/language.ts'
  import { useAppStore } from '@/stores'

  type BreadcrumbWithRootItem = BreadcrumbItem & { isRoot: boolean }

  const route = useRoute()
  const { parseTitlePage } = useLanguage()
  const { isRtl } = useAppStore()

  const parsePathParams = (path: string): { key: string, optional: boolean }[] => {
    const out: { key: string, optional: boolean }[] = []
    const re = /:(\w+)(\?)?/g
    let m: RegExpExecArray | null
    while ((m = re.exec(path))) out.push({ key: m[1], optional: !!m[2] })
    return out
  }

  const resolvePathWithParams = (record: RouteLocationMatched): string | null => {
    let path = record.path
    const specs = parsePathParams(path)

    for (const { key, optional } of specs) {
      const v = (route.params as any)[key]
      if (v == null || v === '') {
        if (optional) {
          path = path.replace(new RegExp(`/(?:\\:${key}\\?)`), '')
          path = path.replace(new RegExp(`\\:${key}\\?`), '')
          continue
        }
        return null
      }
      const val = Array.isArray(v) ? v[0] : String(v)
      path = path.replace(new RegExp(`\\:${key}\\?`), val)
      path = path.replace(new RegExp(`\\:${key}`), val)
    }

    if (path.includes(':')) return null
    return path
  }

  const makeTo = (record: RouteLocationMatched) => {
    const isCurrent = record === route.matched.at(-1)
    if (isCurrent || record.redirect !== undefined) return undefined

    const path = resolvePathWithParams(record)
    if (!path) return undefined

    return { path, query: route.query }
  }

  const icon = computed(() => (route.meta as any)?.icon ?? null)
  const hiddenBreadcrumb = computed(() => (route.meta as any)?.breadcrumb === false)
  const hiddenPageHeader = computed(() => (route.meta as any)?.pageHeader === false)

  const title = computed(() =>
    typeof (route.meta as any)?.title === 'string'
      ? parseTitlePage(
        (route.meta as any).title as string,
        ((route.meta as any)?.transParam || {}) as Record<string, string>,
      )
      : '',
  )

  const breadcrumbs = computed(() => route.matched
    .map(r => {
      if (r.name == 'admin.reports.show') {
        r.meta = route.meta
      }
      return {
        title:
          typeof (r.meta as any).title === 'string'
            ? parseTitlePage(
              (r.meta as any).title,
              ((r.meta as any)?.transParam || {}) as Record<string, string>,
            )
            : null,
        isRoot: r.path === '/admin',
        to: makeTo(r),
      }
    })
    .filter(r => r.title != null || r.isRoot))
</script>

<template>
  <div v-if="!hiddenPageHeader" class="page-header d-flex align-center justify-between flex-wrap gap-2 mb-3">
    <div class="d-flex align-center gap-2">
      <VIcon v-if="icon" class="text-primary" :icon="icon as string" size="24" />
      <h1 class="text-h5 font-weight-bold m-0">{{ title }}</h1>
    </div>
    <div
      v-if="!hiddenBreadcrumb"
      class="d-flex justify-end align-center"
      :class="{
        'ml-auto':!isRtl,
        'mr-auto':isRtl,
      }"
    >
      <VBreadcrumbs
        class=" d-flex justify-end align-center"
        :items="breadcrumbs as unknown as BreadcrumbWithRootItem[]"
      >
        <template #divider>
          <VIcon class=" text-medium-emphasis" icon="tabler-chevron-right" size="18" />
        </template>
        <template #title="{ item }">
          <RouterLink v-if="item.to" class="text-medium-emphasis text-decoration-none" :to="item.to">
            <span v-if="!(item as BreadcrumbWithRootItem).isRoot">
              {{ item.title }}
            </span>
            <VIcon v-else icon="tabler-smart-home" size="22" />
          </RouterLink>
          <span v-else>{{ item.title }}</span>
        </template>
      </VBreadcrumbs>
    </div>
  </div>
</template>
