<script setup lang="ts">
import { RouterLink } from 'vue-router'
</script>

<template>
  <RouterLink :to="{ name: 'home' }" class="inline-flex items-center gap-2 font-extrabold" aria-label="MyBlog home">
    <span class="text-blue-600" aria-hidden="true">✒</span>
    MyBlog
  </RouterLink>
</template>
