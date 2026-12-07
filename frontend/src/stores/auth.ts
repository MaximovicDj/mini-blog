import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { isAxiosError } from 'axios'
import { http } from '@/utils/http'
import type { AuthUser, LoginData, RegisterData, ResetPasswordData, VerifyEmailData } from '@/types/auth'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<AuthUser | null>(null)
  const initialized = ref(false)
  const isAuthenticated = computed(() => user.value !== null)
  const isEmailVerified = computed(() => Boolean(user.value?.email_verified_at))
  let initialization: Promise<void> | null = null

  async function fetchCurrentUser(): Promise<void> {
    try {
      const response = await http.get<{ data: AuthUser }>('/api/user')
      user.value = response.data.data
      initialized.value = true
    } catch (error) {
      if (isAxiosError(error) && error.response?.status === 401) {
        user.value = null
        initialized.value = true
      }
      throw error
    }
  }

  async function initialize(): Promise<void> {
    if (initialized.value) return
    initialization ??= fetchCurrentUser().catch((error: unknown) => {
      if (isAxiosError(error) && error.response?.status === 401) return
      throw error
    }).finally(() => { initialization = null })
    await initialization
  }

  async function login(data: LoginData): Promise<void> {
    await http.get('/sanctum/csrf-cookie')
    await http.post('/login', data)
    await fetchCurrentUser()
  }

  async function register(data: RegisterData): Promise<void> {
    await http.get('/sanctum/csrf-cookie')
    await http.post('/register', data)
    await fetchCurrentUser()
  }

  async function logout(): Promise<void> {
    try {
      await http.post('/logout')
    } catch (error) {
      if (!isAxiosError(error) || error.response?.status !== 401) throw error
    }
    user.value = null
    initialized.value = true
  }

  async function sendPasswordResetLink(email: string): Promise<string> {
    await http.get('/sanctum/csrf-cookie')
    const response = await http.post<{ message: string }>('/forgot-password', { email })
    return response.data.message
  }

  async function resetPassword(data: ResetPasswordData): Promise<void> {
    await http.get('/sanctum/csrf-cookie')
    await http.post('/reset-password', data)
  }

  async function resendVerificationEmail(): Promise<void> {
    await http.get('/sanctum/csrf-cookie')
    await http.post('/email/verification-notification')
  }

  async function verifyEmail(data: VerifyEmailData): Promise<void> {
    await http.get(`/email/verify/${encodeURIComponent(data.id)}/${encodeURIComponent(data.hash)}`, {
      params: { expires: data.expires, signature: data.signature },
    })
    await fetchCurrentUser()
  }

  async function fetchBackofficeUser(): Promise<void> {
    try {
      const response = await http.get<{ data: AuthUser }>('/api/backoffice/user')
      user.value = response.data.data
    } catch (error) {
      if (isAxiosError(error) && error.response?.status === 403 && user.value) {
        user.value = { ...user.value, email_verified_at: null }
      }
      throw error
    }
  }

  function invalidateSession(): void {
    user.value = null
    initialized.value = false
  }

  return {
    user, initialized, isAuthenticated, isEmailVerified,
    initialize, fetchCurrentUser, login, register, logout, invalidateSession,
    sendPasswordResetLink, resetPassword, resendVerificationEmail, verifyEmail, fetchBackofficeUser,
  }
})
