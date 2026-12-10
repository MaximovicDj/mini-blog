import { isAxiosError } from 'axios'

interface ValidationResponse {
  errors?: Record<string, string[]>
}

interface ApiErrorOptions {
  fallbackMessage?: string
  sessionMessage?: string
}

export function apiErrors(error: unknown, options: ApiErrorOptions = {}): {
  fields: Record<string, string[]>
  message: string
} {
  const fallbackMessage = options.fallbackMessage ?? 'Something went wrong. Please try again.'

  if (!isAxiosError<ValidationResponse>(error)) {
    return { fields: {}, message: fallbackMessage }
  }

  if (!error.response) {
    return { fields: {}, message: 'Unable to connect. Please check your connection and try again.' }
  }

  if (error.response.status === 422) {
    return {
      fields: error.response.data.errors ?? {},
      message: 'Please check the highlighted fields.',
    }
  }

  const messages: Record<number, string> = {
    401: 'Your session has expired. Please sign in again.',
    419: options.sessionMessage ?? 'Your session has expired. Please sign in again.',
    429: 'Too many attempts. Please wait a minute and try again.',
  }

  return { fields: {}, message: messages[error.response.status] ?? fallbackMessage }
}
