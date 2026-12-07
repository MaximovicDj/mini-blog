<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { RouterView, useRouter } from 'vue-router'
import BrandLogo from './BrandLogo.vue'
import { storeToRefs } from 'pinia'
import { useAuthStore } from '@/stores/auth'
import { authErrors } from '@/utils/authErrors'

const auth = useAuthStore()
const { user } = storeToRefs(auth)
const router = useRouter()
const accountDropdown = ref<HTMLDetailsElement | null>(null)
const isLoggingOut = ref(false)
const logoutError = ref('')

function closeDropdown(event: PointerEvent) {
  if (event.target instanceof Node && !accountDropdown.value?.contains(event.target)) {
    accountDropdown.value?.removeAttribute('open')
  }
}

function closeWithKeyboard() {
  accountDropdown.value?.removeAttribute('open')
  accountDropdown.value?.querySelector('summary')?.focus()
}

async function signOut() {
  if (isLoggingOut.value) return
  isLoggingOut.value = true
  logoutError.value = ''
  try {
    await auth.logout()
    await router.replace({ name: 'login' })
  } catch (error) {
    logoutError.value = authErrors(error).message
  } finally {
    isLoggingOut.value = false
  }
}

watch(user, (currentUser) => {
  if (!currentUser) void router.replace({ name: 'login' })
})

onMounted(() => document.addEventListener('pointerdown', closeDropdown))
onBeforeUnmount(() => document.removeEventListener('pointerdown', closeDropdown))
</script>

<template>
  <div class="flex min-h-screen flex-col bg-gray-50">
    <header class="relative z-10 border-b border-gray-200 bg-white">
      <div class="flex h-20 items-center justify-between gap-4 px-6 sm:px-10 lg:px-12">
        <BrandLogo class="shrink-0 text-2xl" />
        <details ref="accountDropdown" class="group relative" @keydown.esc.prevent="closeWithKeyboard">
          <summary class="flex cursor-pointer list-none items-center gap-3 rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600 [&::-webkit-details-marker]:hidden">
            <span class="max-w-36 truncate sm:max-w-64">{{ user?.name }}</span>
            <svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" class="h-4 w-4 shrink-0 text-gray-500 transition-transform group-open:rotate-180">
              <path stroke-linecap="round" stroke-linejoin="round" d="m5 7.5 5 5 5-5" />
            </svg>
          </summary>
          <div class="absolute right-0 mt-3 w-52 rounded-xl border border-gray-200 bg-white p-2 shadow-sm">
            <button type="button" :disabled="isLoggingOut" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-gray-700 transition-colors hover:bg-blue-50 hover:text-blue-600 disabled:cursor-wait disabled:opacity-60" @click="signOut">
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-4 w-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H5v14h4m6-12 5 5-5 5m-6-5h11" />
              </svg>
              {{ isLoggingOut ? 'Logging out…' : 'Logout' }}
            </button>
            <p v-if="logoutError" role="alert" class="px-3 py-2 text-sm text-red-600">{{ logoutError }}</p>
          </div>
        </details>
      </div>
    </header>
    <div class="flex flex-1">
      <aside aria-label="Backoffice sidebar" class="w-16 shrink-0 border-r border-gray-200 bg-white sm:w-60">
        <nav aria-label="Backoffice navigation" />
      </aside>
      <main class="min-w-0 flex-1 px-6 py-8 sm:px-10 lg:px-12 lg:py-10">
        <RouterView />
      </main>
    </div>
  </div>
</template>
