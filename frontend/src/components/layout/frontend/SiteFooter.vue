<script setup lang="ts">
import BrandLogo from '../BrandLogo.vue'
import { footerLinks } from '@/data/home'
</script>

<template>
  <footer class="mt-8 border-t border-gray-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-8">
      <BrandLogo class="text-xl" />
      <p class="text-sm text-gray-500">© 2025 MyBlog. All rights reserved.</p>
      <nav aria-label="Footer navigation" class="flex gap-5 text-sm text-gray-600">
        <a v-for="link in footerLinks" :key="link.label" :href="link.href" class="hover:text-blue-600">
          {{ link.label }}
        </a>
      </nav>
    </div>
  </footer>
</template>
