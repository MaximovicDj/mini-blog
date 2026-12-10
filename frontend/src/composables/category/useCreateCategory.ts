import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { apiErrors } from '@/utils/apiErrors'
import { categoryApi } from '@/services/categoryApi'
import type { CreateCategoryData } from '@/types/category'

type CategoryErrors = Partial<Record<keyof CreateCategoryData, string[]>>

export function useCreateCategory() {
  const router = useRouter()
  const defaultForm = () => ({ name: '', description: '', is_active: true })
  const form = reactive(defaultForm())
  const errors = ref<CategoryErrors>({})
  const errorMessage = ref('')
  const successMessage = ref('')
  const isSubmitting = ref(false)

  async function submit(createAnother = false): Promise<boolean> {
    if (isSubmitting.value) return false
    errors.value = {}
    errorMessage.value = ''
    successMessage.value = ''
    isSubmitting.value = true

    try {
      await categoryApi.create({ ...form })
    } catch (error) {
      const failure = apiErrors(error, { fallbackMessage: 'Unable to create the category. Please try again.' })
      errors.value = failure.fields
      errorMessage.value = failure.message
      isSubmitting.value = false
      return false
    }

    try {
      if (createAnother) {
        Object.assign(form, defaultForm())
        successMessage.value = 'Category created. You can add another.'
        await router.replace({ name: 'categories.create' })
      } else {
        await router.replace({ name: 'categories.index' })
      }
      return true
    } finally {
      isSubmitting.value = false
    }
  }

  return { form, errors, errorMessage, successMessage, isSubmitting, submit }
}
