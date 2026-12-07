<script setup lang="ts">
import ArticleCard from './ArticleCard.vue'
import type { Article } from '@/types/blog'

defineProps<{ articles: Article[] }>()
</script>

<template>
  <div v-if="articles.length" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
    <ArticleCard v-for="article in articles" :key="article.id" :article="article" />
  </div>
  <p v-else role="status" class="rounded-lg border border-gray-200 bg-white p-8 text-gray-500">
    No articles available.
  </p>
</template>
