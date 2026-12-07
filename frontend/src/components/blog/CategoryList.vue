<script setup lang="ts">
import type { CategorySummary } from '@/types/blog'

defineProps<{
  categories: CategorySummary[]
  totalArticles: number
}>()
</script>

<template>
  <section id="categories" aria-labelledby="categories-heading" class="rounded-lg border border-gray-200 bg-white p-5">
    <h2 id="categories-heading" class="mb-4 text-xl font-bold">Categories</h2>
    <ul class="flex flex-col gap-1 text-sm">
      <li class="flex w-full justify-between gap-3 rounded-md bg-blue-50 px-3 py-3 font-semibold text-blue-600">
        <span>All Articles</span>
        <span>{{ totalArticles }}</span>
      </li>
      <li
        v-for="category in categories"
        :key="category.id"
        class="flex w-full justify-between gap-3 rounded-md px-3 py-2 text-left"
      >
        <span>{{ category.name }}</span>
        <span class="text-gray-500">{{ category.articlesCount }}</span>
      </li>
    </ul>
  </section>
</template>
