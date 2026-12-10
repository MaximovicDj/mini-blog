import { apiErrors } from '@/utils/apiErrors'

export function authErrors(error: unknown) {
  return apiErrors(error, {
    sessionMessage: 'Your session has expired. Please submit the form again.',
  })
}
