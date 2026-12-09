<script setup lang="ts">
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { reactive, ref } from 'vue'
import AuthCard from '@/components/auth/AuthCard.vue'
import FormField from '@/components/ui/FormField.vue'
import FormLabel from '@/components/ui/FormLabel.vue'
import type { FormErrors } from '@/types/forms'
import { useAuthStore } from '@/stores/auth'
import { authErrors } from '@/utils/authErrors'

const form = reactive({ email: '', password: '', remember: false })
const errors = ref<FormErrors<keyof typeof form>>({})
const message = ref('')
const isSubmitting = ref(false)
const router = useRouter()
const route = useRoute()
const auth = useAuthStore()

async function submit() {
  if (isSubmitting.value) return
  errors.value = {}
  message.value = ''
  isSubmitting.value = true
  try {
    await auth.login({ ...form })
    form.password = ''
    const destination = route.query.redirect
    await router.replace(typeof destination === 'string' && destination.startsWith('/verify-email/')
      ? destination
      : { name: 'dashboard' })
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
  <AuthCard title="Welcome back" description="Log in to your MyBlog account.">
    <form class="flex flex-col gap-5" novalidate :aria-busy="isSubmitting" @submit.prevent="submit">
      <p v-if="route.query.passwordReset === '1'" role="status" class="rounded-lg bg-blue-50 p-3 text-sm text-blue-700">Your password has been reset. You can now log in with your new password.</p>
      <p v-if="message" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>
      <fieldset :disabled="isSubmitting" class="contents">
        <FormField id="login-email" v-model="form.email" :error="errors.email" name="email" label="Email address" type="email" autocomplete="username" placeholder="you@example.com" required />
        <FormField id="login-password" v-model="form.password" :error="errors.password" name="password" label="Password" type="password" autocomplete="current-password" placeholder="Enter your password" required />
        <FormLabel variant="inline">
          <input v-model="form.remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 accent-blue-600">
          Remember me
        </FormLabel>
        <RouterLink :to="{ name: 'forgot-password' }" class="self-end text-sm font-semibold text-blue-600 hover:text-blue-700">Forgot password?</RouterLink>
        <button type="submit" class="mt-1 w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
          {{ isSubmitting ? 'Logging in…' : 'Login' }}
        </button>
      </fieldset>
    </form>
    <template #footer>
      Don't have an account?
      <RouterLink :to="{ name: 'register' }" class="ml-1 font-semibold text-blue-600 hover:text-blue-700">Register</RouterLink>
    </template>
  </AuthCard>
</template>
