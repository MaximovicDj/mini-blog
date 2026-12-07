<script setup lang="ts">
import type { Category, CategoryTone } from '@/types/blog'

defineProps<{ category: Category }>()

const tones: Record<CategoryTone, string> = {
  blue: 'bg-blue-600',
  green: 'bg-green-600',
  pink: 'bg-pink-500',
  purple: 'bg-purple-600',
  yellow: 'bg-yellow-600',
  emerald: 'bg-green-700',
}
</script>

<template>
  <span class="rounded-full px-3 py-1 text-xs font-semibold text-white" :class="tones[category.tone]">
    {{ category.name }}
  </span>
</template>
