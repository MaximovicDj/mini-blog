import { computed, onBeforeUnmount, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { usePagination } from '@/composables/usePagination'
import { categoryApi } from '@/services/categoryApi'
import type { Category } from '@/types/category'

export function useCategories() {
  const categories = ref<Category[]>([])
  const isLoading = ref(true)
  const errorMessage = ref('')
  const { pagination, currentPage, changePage } = usePagination()
  const route = useRoute()
  const router = useRouter()
  const routeSearch = computed(() => typeof route.query.search === 'string' ? route.query.search.trim() : '')
  const search = ref(routeSearch.value)
  const isSearchPending = computed(() => search.value.trim() !== routeSearch.value)
  let searchTimer: ReturnType<typeof setTimeout> | undefined
  let requestController: AbortController | undefined

  watch(search, (value) => {
    clearTimeout(searchTimer)
    if (value.trim() === routeSearch.value) return

    searchTimer = setTimeout(() => {
      void router.push({
        path: route.path,
        query: { ...route.query, search: value.trim() || undefined, page: undefined },
        hash: route.hash,
      })
    }, 300)
  })

  function truncateDescription(description: string | null): string {
    if (!description) return '—'
    const characters = Array.from(description)
    return characters.length > 100 ? `${characters.slice(0, 100).join('')}....` : description
  }

  async function fetchCategories(): Promise<void> {
    requestController?.abort()
    const controller = new AbortController()
    requestController = controller
    isLoading.value = true
    errorMessage.value = ''

    try {
      const response = await categoryApi.getAll({
        page: currentPage.value,
        search: routeSearch.value || undefined,
      }, controller.signal)
      if (controller.signal.aborted) return
      categories.value = response.data
      pagination.value = response.meta
    } catch {
      if (!controller.signal.aborted) {
        errorMessage.value = 'Unable to load categories. Please try again.'
      }
    } finally {
      if (!controller.signal.aborted) isLoading.value = false
    }
  }

  watch([currentPage, routeSearch], () => {
    clearTimeout(searchTimer)
    search.value = routeSearch.value
    void fetchCategories()
  }, { immediate: true })

  onBeforeUnmount(() => {
    clearTimeout(searchTimer)
    requestController?.abort()
  })

  return {
    categories,
    isLoading,
    search,
    isSearchPending,
    errorMessage,
    pagination,
    changePage,
    fetchCategories,
    truncateDescription,
  }
}
