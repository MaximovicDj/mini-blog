<script setup lang="ts">
import SvgIcon from '@/components/ui/SvgIcon.vue'
import { RouterLink } from 'vue-router'
</script>

<template>
  <nav aria-label="Backoffice navigation" class="flex flex-col gap-2 p-3 sm:p-4">
    <RouterLink :to="{ name: 'dashboard' }" aria-label="Dashboard" class="flex items-center gap-3 rounded-lg p-3 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50" exact-active-class="bg-blue-50 text-blue-600">
      <SvgIcon icon="dashboard" class="h-5 w-5 shrink-0" />
      <span class="hidden sm:inline">Dashboard</span>
    </RouterLink>
    <RouterLink :to="{ name: 'categories.index' }" aria-label="Categories" class="flex items-center gap-3 rounded-lg p-3 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-50" active-class="bg-blue-50 text-blue-600">
      <SvgIcon icon="categories" class="h-5 w-5 shrink-0" />
      <span class="hidden sm:inline">Categories</span>
    </RouterLink>
  </nav>
</template>
