<script setup lang="ts">
import { computed } from 'vue'
import FeaturedArticle from '@/components/blog/FeaturedArticle.vue'
import ArticleGrid from '@/components/blog/ArticleGrid.vue'
import BlogSidebar from '@/components/blog/BlogSidebar.vue'
import SectionHeading from '@/components/ui/SectionHeading.vue'
import SearchInput from '@/components/ui/SearchInput.vue'
import { categories, featuredArticle, latestArticles, popularArticles } from '@/data/home'
import type { CategorySummary } from '@/types/blog'

// Only this page owns the demo data; display components remain API-independent.
const categorySummaries = computed<CategorySummary[]>(() => categories.map((category) => ({
  ...category,
  articlesCount: latestArticles.filter((article) => article.category.id === category.id).length,
})))

</script>

<template>
  <main>
    <FeaturedArticle :article="featuredArticle" />
    <div class="mx-auto max-w-7xl px-6 py-10">
      <div class="grid grid-cols-1 gap-8 lg:grid-cols-4">
        <section aria-labelledby="latest-heading" class="min-w-0 lg:col-span-3">
          <SectionHeading id="latest-heading" title="Latest Articles" />
          <SearchInput class="mb-6" />
          <ArticleGrid :articles="latestArticles" />
        </section>
        <BlogSidebar
          :categories="categorySummaries"
          :total-articles="latestArticles.length"
          :popular-articles="popularArticles"
        />
      </div>
    </div>
  </main>
</template>
