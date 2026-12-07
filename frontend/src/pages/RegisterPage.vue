<script setup lang="ts">
import { RouterLink } from 'vue-router'
import { reactive, ref } from 'vue'
import AuthCard from '@/components/auth/AuthCard.vue'
import FormField from '@/components/ui/FormField.vue'
import type { FormErrors } from '@/types/forms'

const form = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const errors = ref<FormErrors<keyof typeof form>>({})
</script>

<template>
  <AuthCard title="Create an account" description="Join MyBlog and discover something new.">
    <form class="flex flex-col gap-5" @submit.prevent>
      <FormField id="register-name" v-model="form.name" :error="errors.name" name="name" label="Full name" autocomplete="name" placeholder="Your full name" required />
      <FormField id="register-email" v-model="form.email" :error="errors.email" name="email" label="Email address" type="email" autocomplete="email" placeholder="you@example.com" required />
      <FormField id="register-password" v-model="form.password" :error="errors.password" name="password" label="Password" type="password" autocomplete="new-password" placeholder="Create a password" required />
      <FormField id="register-password-confirmation" v-model="form.password_confirmation" :error="errors.password_confirmation" name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" placeholder="Repeat your password" required />
      <button type="submit" class="mt-1 w-full rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-blue-700">
        Register
      </button>
    </form>
    <template #footer>
      Already have an account?
      <RouterLink :to="{ name: 'login' }" class="ml-1 font-semibold text-blue-600 hover:text-blue-700">Login</RouterLink>
    </template>
  </AuthCard>
</template>
