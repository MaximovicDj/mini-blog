<script setup lang="ts">
import { watch } from 'vue'
import { RouterView, useRouter } from 'vue-router'
import { storeToRefs } from 'pinia'
import BackofficeHeader from './BackofficeHeader.vue'
import BackofficeNavigation from './BackofficeNavigation.vue'
import { useAuthStore } from '@/stores/auth'

const { user } = storeToRefs(useAuthStore())
const router = useRouter()

watch(user, (currentUser) => {
  if (!currentUser) void router.replace({ name: 'login' })
})
</script>

<template>
  <div class="flex min-h-screen flex-col bg-gray-50">
    <BackofficeHeader />
    <div class="flex flex-1">
      <aside aria-label="Backoffice sidebar" class="w-16 shrink-0 border-r border-gray-200 bg-white sm:w-60">
        <BackofficeNavigation />
      </aside>
      <main class="min-w-0 flex-1 px-6 py-8 sm:px-10 lg:px-12 lg:py-10">
        <RouterView />
      </main>
    </div>
  </div>
</template>
