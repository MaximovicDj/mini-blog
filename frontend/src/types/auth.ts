export interface AuthUser {
  id: number
  name: string
  email: string
  email_verified_at: string | null
}

export interface LoginData {
  email: string
  password: string
  remember: boolean
}

export interface RegisterData {
  name: string
  email: string
  password: string
  password_confirmation: string
}

export interface ResetPasswordData {
  email: string
  token: string
  password: string
  password_confirmation: string
}

export interface VerifyEmailData {
  id: string
  hash: string
  expires: string
  signature: string
}
