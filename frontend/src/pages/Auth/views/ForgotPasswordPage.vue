<script setup lang="ts">
import { ref } from 'vue'
import { RouterLink } from 'vue-router'
import AuthCard from '@/components/auth/AuthCard.vue'
import FormField from '@/components/ui/FormField.vue'
import { useAuthStore } from '@/stores/auth'
import { authErrors } from '@/utils/authErrors'
import type { FormErrors } from '@/types/forms'

const auth = useAuthStore()
const email = ref('')
const errors = ref<FormErrors<'email'>>({})
const message = ref('')
const success = ref('')
const isSubmitting = ref(false)

async function submit() {
  if (isSubmitting.value) return
  errors.value = {}
  message.value = ''
  success.value = ''
  isSubmitting.value = true
  try {
    success.value = await auth.sendPasswordResetLink(email.value)
  } catch (error) {
    const failure = authErrors(error)
    errors.value = failure.fields
    message.value = failure.message
  } finally {
    isSubmitting.value = false
  }
}
</script>

<template>
  <AuthCard title="Forgot your password?" description="Enter your email address and we'll send you a link to reset your password.">
    <form class="flex flex-col gap-5" novalidate :aria-busy="isSubmitting" @submit.prevent="submit">
      <p v-if="success" role="status" class="rounded-lg bg-blue-50 p-3 text-sm text-blue-700">{{ success }}</p>
      <p v-if="message" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>
      <FormField id="forgot-email" v-model="email" :error="errors.email" :disabled="isSubmitting" name="email" label="Email address" type="email" autocomplete="email" placeholder="you@example.com" required />
      <button type="submit" :disabled="isSubmitting" class="w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
        {{ isSubmitting ? 'Sending link…' : 'Send reset link' }}
      </button>
    </form>
    <template #footer>
      Remember your password?
      <RouterLink :to="{ name: 'login' }" class="ml-1 font-semibold text-blue-600 hover:text-blue-700">Back to login</RouterLink>
    </template>
  </AuthCard>
</template>
