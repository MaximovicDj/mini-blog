<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { reactive, ref } from 'vue'
import AuthCard from '@/components/auth/AuthCard.vue'
import FormField from '@/components/ui/FormField.vue'
import type { FormErrors } from '@/types/forms'

const form = reactive({ email: '', password: '', remember: false })
const errors = ref<FormErrors<keyof typeof form>>({})
</script>

<template>
  <AuthCard title="Welcome back" description="Log in to your MyBlog account.">
    <form class="flex flex-col gap-5" @submit.prevent>
      <FormField id="login-email" v-model="form.email" :error="errors.email" name="email" label="Email address" type="email" autocomplete="username" placeholder="you@example.com" />
      <FormField id="login-password" v-model="form.password" :error="errors.password" name="password" label="Password" type="password" autocomplete="current-password" placeholder="Enter your password" />
      <label class="flex items-center gap-2 text-sm text-gray-600">
        <input v-model="form.remember" type="checkbox" name="remember" class="h-4 w-4 rounded border-gray-300 accent-blue-600">
        Remember me
      </label>
      <button type="submit" class="mt-1 w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700">
        Login
      </button>
    </form>
    <template #footer>
      Don't have an account?
      <RouterLink :to="{ name: 'register' }" class="ml-1 font-semibold text-blue-600 hover:text-blue-700">Register</RouterLink>
    </template>
  </AuthCard>
</template>
