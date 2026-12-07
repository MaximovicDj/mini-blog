<script setup lang="ts">
import ArticleMeta from './ArticleMeta.vue'
import CategoryBadge from './CategoryBadge.vue'
import type { Article } from '@/types/blog'

defineProps<{ article: Article }>()
</script>

<template>
  <article class="overflow-hidden rounded-lg border border-gray-200 bg-white transition-shadow hover:shadow-lg">
    <img :src="article.imageUrl" :alt="article.imageAlt" loading="lazy" width="600" height="320" class="h-44 w-full object-cover">
    <div class="px-4 pb-5">
      <CategoryBadge :category="article.category" class="relative -top-3" />
      <h3 class="mb-4 text-lg leading-snug font-bold">
        <a :href="`#article-${article.slug}`" class="hover:text-blue-600">{{ article.title }}</a>
      </h3>
      <ArticleMeta :article="article" />
    </div>
  </article>
</template>
