import { isAxiosError } from 'axios'

interface ValidationResponse {
  errors?: Record<string, string[]>
}

export function authErrors(error: unknown): {
  fields: Record<string, string[]>
  message: string
} {
  if (isAxiosError<ValidationResponse>(error)) {
    if (!error.response) {
      return {
        fields: {},
        message: 'Unable to connect. Please check your connection and try again.',
      }
    }

    switch (error.response.status) {
      case 422:
        return {
          fields: error.response.data.errors ?? {},
          message: 'Please check the highlighted fields.',
        }

      case 429:
        return {
          fields: {},
          message: 'Too many attempts. Please wait a minute and try again.',
        }

      case 419:
        return {
          fields: {},
          message: 'Your session has expired. Please submit the form again.',
        }
    }
  }

  return {
    fields: {},
    message: 'Something went wrong. Please try again.',
  }
}
