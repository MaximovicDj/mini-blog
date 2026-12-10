<script setup lang="ts">
import type { PaginationLink, PaginationMeta } from '@/types/pagination'

const props = withDefaults(defineProps<{
  meta: PaginationMeta
  disabled?: boolean
}>(), { disabled: false })

const emit = defineEmits<{ 'page-change': [page: number] }>()

function changePage(link: PaginationLink): void {
  if (props.disabled || link.active || !link.url || link.page == null) return
  emit('page-change', link.page)
}

function linkLabel(label: string): string {
  return label.replace(/&laquo;/g, '«').replace(/&raquo;/g, '»')
}
</script>

<template>
  <nav v-if="meta.total > 0" aria-label="Pagination" class="flex flex-col items-center justify-between gap-4 border-t border-gray-200 px-6 py-4 sm:flex-row">
    <p role="status" class="text-sm text-gray-500">
      Showing <span class="font-medium text-gray-700">{{ meta.from ?? 0 }}–{{ meta.to ?? 0 }}</span>
      of <span class="font-medium text-gray-700">{{ meta.total }}</span> results
    </p>
    <div v-if="meta.total > meta.per_page" class="flex flex-wrap items-center justify-center gap-1">
      <button
        v-for="(link, index) in meta.links"
        :key="index"
        type="button"
        :aria-current="link.active ? 'page' : undefined"
        :disabled="disabled || link.active || !link.url || link.page == null"
        class="min-w-9 rounded-lg border px-3 py-2 text-sm font-medium disabled:cursor-default"
        :class="link.active ? 'border-blue-600 bg-blue-600 text-white' : 'border-gray-200 text-gray-600 hover:bg-gray-50 disabled:opacity-40'"
        @click="changePage(link)"
      >{{ linkLabel(link.label) }}</button>
    </div>
  </nav>
</template>
