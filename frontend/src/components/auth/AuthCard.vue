<script setup lang="ts">
import { RouterLink } from 'vue-router'
defineProps<{ title: string; description: string }>()
</script>

<template>
  <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col items-center px-6 py-12 sm:py-16">
    <div class="w-full max-w-md">
      <RouterLink :to="{ name: 'home' }" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-blue-600">
        <span aria-hidden="true">←</span> Back to home
      </RouterLink>
      <section aria-labelledby="auth-heading" class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-8 text-center">
          <span aria-hidden="true" class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-2xl text-blue-600">✒</span>
          <h1 id="auth-heading" class="text-2xl font-extrabold text-gray-900 sm:text-3xl">{{ title }}</h1>
          <p class="mt-3 text-sm leading-relaxed text-gray-500">{{ description }}</p>
        </div>
        <slot />
        <div class="mt-7 border-t border-gray-200 pt-6 text-center text-sm text-gray-500">
          <slot name="footer" />
        </div>
      </section>
    </div>
  </main>
</template>
