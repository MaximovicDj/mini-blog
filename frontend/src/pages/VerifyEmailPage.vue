<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { isAxiosError } from 'axios'
import AuthCard from '@/components/auth/AuthCard.vue'
import { useAuthStore } from '@/stores/auth'
import { authErrors } from '@/utils/authErrors'

const auth = useAuthStore()
const route = useRoute()
const router = useRouter()
const message = ref('')
const success = ref('')
const isVerifying = ref(false)
const isResending = ref(false)
const isChecking = ref(false)
const isLoggingOut = ref(false)
const isBusy = computed(() => isVerifying.value || isResending.value || isChecking.value || isLoggingOut.value)

async function showError(error: unknown) {
  if (isAxiosError(error) && [401, 419].includes(error.response?.status ?? 0)) {
    await router.replace({ name: 'login', query: { redirect: route.fullPath } })
    return
  }
  message.value = isAxiosError(error) && error.response?.status === 403
    ? 'This verification link is invalid or has expired. Please request a new one below.'
    : authErrors(error).message
}

async function verifyLink() {
  if (auth.isEmailVerified) {
    await router.replace({ name: 'dashboard' })
    return
  }
  const { id, hash } = route.params
  if (!id && !hash) return
  const { expires, signature } = route.query
  if (typeof id !== 'string' || !/^\d+$/.test(id) || typeof hash !== 'string' || !/^[a-f0-9]{40}$/.test(hash)
    || typeof expires !== 'string' || !/^\d+$/.test(expires) || typeof signature !== 'string' || !/^[a-f0-9]{64}$/.test(signature)) {
    message.value = 'This verification link is incomplete. Please request a new one below.'
    return
  }
  message.value = ''
  isVerifying.value = true
  try {
    await auth.verifyEmail({ id, hash, expires, signature })
    await router.replace({ name: 'dashboard' })
  } catch (error) {
    await showError(error)
  } finally {
    isVerifying.value = false
  }
}

async function resend() {
  if (isBusy.value) return
  message.value = ''
  success.value = ''
  isResending.value = true
  try {
    await auth.resendVerificationEmail()
    success.value = 'A new verification link has been sent. Please check your inbox.'
  } catch (error) {
    await showError(error)
  } finally {
    isResending.value = false
  }
}

async function checkVerification() {
  if (isBusy.value) return
  message.value = ''
  success.value = ''
  isChecking.value = true
  try {
    await auth.fetchCurrentUser()
    if (auth.isEmailVerified) await router.replace({ name: 'dashboard' })
    else success.value = 'Your email is not verified yet. Open the link in your inbox, then check again.'
  } catch (error) {
    await showError(error)
  } finally {
    isChecking.value = false
  }
}

async function signOut() {
  if (isBusy.value) return
  message.value = ''
  isLoggingOut.value = true
  try {
    await auth.logout()
    await router.replace({ name: 'login' })
  } catch (error) {
    await showError(error)
  } finally {
    isLoggingOut.value = false
  }
}

watch(() => route.fullPath, verifyLink, { immediate: true })
</script>

<template>
  <AuthCard title="Verify your email" description="One more step before you can access your dashboard.">
    <div class="flex flex-col gap-5" :aria-busy="isBusy">
      <p class="text-center text-sm leading-relaxed text-gray-600">
        We've sent a verification link to <strong class="break-all font-semibold text-gray-900">{{ auth.user?.email }}</strong>.
        Open the link in your inbox to confirm your email address.
      </p>
      <p v-if="isVerifying" role="status" class="rounded-lg bg-blue-50 p-3 text-sm text-blue-700">Verifying your email…</p>
      <p v-if="success" role="status" class="rounded-lg bg-blue-50 p-3 text-sm text-blue-700">{{ success }}</p>
      <p v-if="message" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>
      <button type="button" :disabled="isBusy" class="w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60" @click="resend">
        {{ isResending ? 'Sending email…' : 'Resend verification email' }}
      </button>
      <button type="button" :disabled="isBusy" class="w-full rounded-lg border border-gray-200 bg-white px-6 py-3 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-wait disabled:opacity-60" @click="checkVerification">
        {{ isChecking ? 'Checking…' : "I've verified my email" }}
      </button>
    </div>
    <template #footer>
      <button type="button" :disabled="isBusy" class="font-semibold text-blue-600 hover:text-blue-700 disabled:opacity-60" @click="signOut">
        {{ isLoggingOut ? 'Logging out…' : 'Logout' }}
      </button>
    </template>
  </AuthCard>
</template>
