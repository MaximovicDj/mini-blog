<script setup lang="ts">
import BrandLogo from '../BrandLogo.vue'
import { RouterLink } from 'vue-router'
import { headerLinks } from '@/data/home'
import { storeToRefs } from 'pinia'
import { useAuthStore } from '@/stores/auth'

const { user } = storeToRefs(useAuthStore())
</script>

<template>
  <header class="border-b border-gray-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-4">
      <BrandLogo class="text-2xl" />
      <nav aria-label="Main navigation" class="flex flex-wrap items-center gap-6 text-sm font-semibold">
        <RouterLink
          v-for="link in headerLinks"
          :key="link.label"
          v-slot="{ href, navigate }"
          :to="link.href"
          custom
        >
          <a
            :href="href"
            :aria-current="link.active ? 'page' : undefined"
            :class="link.active ? 'text-blue-600' : 'hover:text-blue-600'"
            @click="navigate"
          >
            {{ link.label }}
          </a>
        </RouterLink>
      </nav>
      <nav aria-label="Account navigation" class="flex items-center gap-4 text-sm font-semibold">
        <RouterLink v-if="user" :to="{ name: 'dashboard' }" class="rounded-full bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">Dashboard</RouterLink>
        <template v-else>
          <RouterLink :to="{ name: 'login' }" class="text-blue-600 hover:text-blue-700">Login</RouterLink>
          <RouterLink :to="{ name: 'register' }" class="rounded-full bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">Register</RouterLink>
        </template>
      </nav>
    </div>
  </header>
</template>
