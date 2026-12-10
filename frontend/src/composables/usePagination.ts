import { computed, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import type { PaginationMeta } from '@/types/pagination'

export function usePagination() {
  const route = useRoute()
  const router = useRouter()
  const pagination = ref<PaginationMeta | null>(null)

  const currentPage = computed(() => {
    const page = Number(route.query.page)
    return Number.isSafeInteger(page) && page > 0 ? page : undefined
  })

  async function changePage(page: number): Promise<void> {
    await router.push({
      path: route.path,
      query: { ...route.query, page: String(page) },
      hash: route.hash,
    })
  }

  return { pagination, currentPage, changePage }
}
