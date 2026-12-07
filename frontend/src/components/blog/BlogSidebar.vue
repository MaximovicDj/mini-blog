<script setup lang="ts">
import CategoryList from './CategoryList.vue'
import PopularPosts from './PopularPosts.vue'
import type { Article, CategorySummary } from '@/types/blog'

defineProps<{
  categories: CategorySummary[]
  totalArticles: number
  popularArticles: Article[]
}>()
</script>

<template>
  <aside aria-label="Blog sidebar" class="flex min-w-0 flex-col gap-6">
    <CategoryList
      :categories="categories"
      :total-articles="totalArticles"
    />
    <PopularPosts :articles="popularArticles" />
  </aside>
</template>
