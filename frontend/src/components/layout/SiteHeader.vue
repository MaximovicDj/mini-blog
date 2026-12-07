<script setup lang="ts">
import BrandLogo from './BrandLogo.vue'
import { headerLinks } from '@/data/home'

</script>

<template>
  <header class="border-b border-gray-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-4">
      <BrandLogo class="text-2xl" />
      <nav aria-label="Main navigation" class="flex flex-wrap items-center gap-6 text-sm font-semibold">
        <a
          v-for="link in headerLinks"
          :key="link.label"
          :href="link.href"
          :aria-current="link.active ? 'page' : undefined"
          :class="link.active ? 'text-blue-600' : 'hover:text-blue-600'"
        >
          {{ link.label }}
        </a>
      </nav>
      <nav aria-label="Account navigation" class="flex items-center gap-4 text-sm font-semibold">
        <a href="#login" class="text-blue-600 hover:text-blue-700">Login</a>
        <a href="#register" class="rounded-full bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">Register</a>
      </nav>
    </div>
  </header>
</template>
