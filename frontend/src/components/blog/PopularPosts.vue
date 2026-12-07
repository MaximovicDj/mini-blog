<script setup lang="ts">
import PopularPostCard from './PopularPostCard.vue'
import type { Article } from '@/types/blog'

defineProps<{ articles: Article[] }>()
</script>

<template>
  <section aria-labelledby="popular-heading" class="rounded-lg border border-gray-200 bg-white p-5">
    <h2 id="popular-heading" class="mb-5 text-xl font-bold">Popular Posts</h2>
    <div class="flex flex-col gap-5">
      <PopularPostCard v-for="article in articles" :key="article.id" :article="article" />
    </div>
  </section>
</template>
