<script setup lang="ts">
import FormLabel from './FormLabel.vue'
</script>

<template>
  <div class="w-full">
    <FormLabel for="article-search" variant="hidden">Search articles</FormLabel>
    <input
      id="article-search"
      type="search"
      placeholder="Search articles..."
      class="w-full rounded-full border border-gray-200 bg-gray-100 px-5 py-2 text-sm placeholder:text-gray-500 focus:ring-2 focus:ring-blue-500 focus:outline-none"
    >
  </div>
</template>
