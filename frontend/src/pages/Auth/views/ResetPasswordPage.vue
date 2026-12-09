<script setup lang="ts">
import { computed, reactive, ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import AuthCard from '@/components/auth/AuthCard.vue'
import FormField from '@/components/ui/FormField.vue'
import { useAuthStore } from '@/stores/auth'
import { authErrors } from '@/utils/authErrors'
import type { FormErrors } from '@/types/forms'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const token = computed(() => typeof route.query.token === 'string' ? route.query.token : '')
const form = reactive({
  email: typeof route.query.email === 'string' ? route.query.email : '',
  password: '',
  password_confirmation: '',
})
const errors = ref<FormErrors<keyof typeof form | 'token'>>({})
const message = ref('')
const isSubmitting = ref(false)

async function submit() {
  if (isSubmitting.value || !token.value) return
  errors.value = {}
  message.value = ''
  isSubmitting.value = true
  try {
    await auth.resetPassword({ ...form, token: token.value })
    form.password = ''
    form.password_confirmation = ''
    await router.replace({ name: 'login', query: { passwordReset: '1' } })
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
  <AuthCard title="Reset your password" description="Choose a new password for your MyBlog account.">
    <div v-if="!token" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">
      This reset link is incomplete. Please request a new password reset link.
    </div>
    <form v-else class="flex flex-col gap-5" novalidate :aria-busy="isSubmitting" @submit.prevent="submit">
      <p v-if="message" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ message }}</p>
      <p v-if="errors.token" role="alert" class="text-sm text-red-600">{{ Array.isArray(errors.token) ? errors.token.join(' ') : errors.token }}</p>
      <fieldset :disabled="isSubmitting" class="contents">
        <FormField id="reset-email" v-model="form.email" :error="errors.email" name="email" label="Email address" type="email" autocomplete="email" required />
        <FormField id="reset-password" v-model="form.password" :error="errors.password" name="password" label="New password" type="password" autocomplete="new-password" hint="Use at least 8 characters." required />
        <FormField id="reset-password-confirmation" v-model="form.password_confirmation" :error="errors.password_confirmation" name="password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" required />
        <button type="submit" class="w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700 disabled:cursor-wait disabled:opacity-60">
          {{ isSubmitting ? 'Resetting password…' : 'Reset password' }}
        </button>
      </fieldset>
    </form>
    <template #footer>
      <RouterLink :to="{ name: 'forgot-password' }" class="font-semibold text-blue-600 hover:text-blue-700">Request a new reset link</RouterLink>
    </template>
  </AuthCard>
</template>
