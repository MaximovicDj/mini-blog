<script setup lang="ts">
import ArticleMeta from './ArticleMeta.vue'
import type { Article } from '@/types/blog'

defineProps<{ article: Article }>()
</script>

<template>
  <section aria-labelledby="featured-heading" class="relative overflow-hidden bg-gray-900 text-white">
    <img :src="article.imageUrl" :alt="article.imageAlt" fetchpriority="high" class="absolute inset-0 h-full w-full object-cover">
    <div class="absolute inset-0 bg-linear-to-r from-gray-900 via-gray-900 to-transparent opacity-80" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-6 py-16 md:py-20">
      <span class="rounded-full bg-blue-600 px-4 py-1 text-sm font-semibold">Featured</span>
      <h1 id="featured-heading" class="mt-5 max-w-3xl text-3xl font-extrabold md:text-5xl">{{ article.title }}</h1>
      <p class="mt-4 max-w-xl text-lg text-gray-200">{{ article.excerpt }}</p>
      <ArticleMeta :article="article" featured class="mt-5" />
      <a :href="`#article-${article.slug}`" class="mt-6 inline-block rounded-lg bg-blue-600 px-6 py-3 font-semibold hover:bg-blue-700">
        Read Article →
      </a>
    </div>
  </section>
</template>
