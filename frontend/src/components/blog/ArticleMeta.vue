<script setup lang="ts">
import { formatDate } from '@/utils/formatDate'
import type { Article } from '@/types/blog'

withDefaults(defineProps<{
  article: Pick<Article, 'publishedAt' | 'author' | 'commentsCount'>
  featured?: boolean
}>(), { featured: false })
</script>

<template>
  <div class="flex flex-wrap" :class="featured ? 'gap-5 text-sm text-gray-300' : 'gap-3 text-xs text-gray-500'">
    <time :datetime="article.publishedAt">{{ formatDate(article.publishedAt) }}</time>
    <span>{{ featured ? 'By ' : '' }}{{ article.author.name }}</span>
    <span>{{ article.commentsCount }} {{ article.commentsCount === 1 ? 'comment' : 'comments' }}</span>
  </div>
</template>
