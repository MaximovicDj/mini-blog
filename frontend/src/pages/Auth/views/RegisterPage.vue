<script setup lang="ts">
import { RouterLink, useRouter } from 'vue-router'
import { reactive, ref } from 'vue'
import AuthCard from '@/components/auth/AuthCard.vue'
import FormField from '@/components/ui/FormField.vue'
import type { FormErrors } from '@/types/forms'
import { useAuthStore } from '@/stores/auth'
import { authErrors } from '@/utils/authErrors'

const form = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const errors = ref<FormErrors<keyof typeof form>>({})
const message = ref('')
const isSubmitting = ref(false)
const router = useRouter()
const auth = useAuthStore()

async function submit() {
  if (isSubmitting.value) return
  errors.value = {}
  message.value = ''
  isSubmitting.value = true
  try {
    await auth.register({ ...form })
    form.password = ''
    form.password_confirmation = ''
    await router.replace({ name: 'dashboard' })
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
  <AuthCard title="Create an account" description="Join MyBlog and discover something new.">
    <form class="flex flex-col gap-5" novalidate :aria-busy="isSubmitting" @submit.prevent="submit">
      <p v-if="message" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>
      <fieldset :disabled="isSubmitting" class="contents">
        <FormField id="register-name" v-model="form.name" :error="errors.name" name="name" label="Full name" autocomplete="name" placeholder="Your full name" required />
        <FormField id="register-email" v-model="form.email" :error="errors.email" name="email" label="Email address" type="email" autocomplete="email" placeholder="you@example.com" required />
        <FormField id="register-password" v-model="form.password" :error="errors.password" name="password" label="Password" type="password" autocomplete="new-password" placeholder="Create a password" required />
        <FormField id="register-password-confirmation" v-model="form.password_confirmation" :error="errors.password_confirmation" name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" placeholder="Repeat your password" required />
        <button type="submit" class="mt-1 w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
          {{ isSubmitting ? 'Creating account…' : 'Register' }}
        </button>
      </fieldset>
    </form>
    <template #footer>
      Already have an account?
      <RouterLink :to="{ name: 'login' }" class="ml-1 font-semibold text-blue-600 hover:text-blue-700">Login</RouterLink>
    </template>
  </AuthCard>
</template>
