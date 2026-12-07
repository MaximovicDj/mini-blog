<script setup lang="ts">
import type { Article } from '@/types/blog'
import { formatDate } from '@/utils/formatDate'

defineProps<{ article: Article }>()
</script>

<template>
  <a :href="`#article-${article.slug}`" class="group flex gap-3">
    <img :src="article.imageUrl" :alt="article.imageAlt" loading="lazy" width="80" height="64" class="h-16 w-20 shrink-0 rounded-md object-cover">
    <div class="min-w-0">
      <h3 class="text-sm leading-tight font-bold group-hover:text-blue-600">{{ article.title }}</h3>
      <time :datetime="article.publishedAt" class="mt-2 block text-xs text-gray-500">{{ formatDate(article.publishedAt) }}</time>
    </div>
  </a>
</template>
