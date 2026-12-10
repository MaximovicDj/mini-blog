import { http } from '@/utils/http'
import type { Category, CategoryListParams, CreateCategoryData, UpdateCategoryData } from '@/types/category'
import type { PaginatedResponse } from '@/types/pagination'

const endpoint = '/api/backoffice/categories'

export const categoryApi = {
  async getAll(params: CategoryListParams = {}, signal?: AbortSignal): Promise<PaginatedResponse<Category>> {
    const response = await http.get<PaginatedResponse<Category>>(endpoint, {
      params,
      signal,
    })

    return response.data
  },

  async getById(id: number, signal?: AbortSignal): Promise<Category> {
    const response = await http.get<{ data: Category }>(`${endpoint}/${id}`, { signal })

    return response.data.data
  },

  async create(data: CreateCategoryData): Promise<Category> {
    const response = await http.post<{ data: Category }>(endpoint, data)

    return response.data.data
  },

  async update(id: number, data: UpdateCategoryData): Promise<Category> {
    const response = await http.patch<{ data: Category }>(`${endpoint}/${id}`, data)

    return response.data.data
  },

  async delete(id: number): Promise<void> {
    await http.delete(`${endpoint}/${id}`)
  },

  async toggleStatus(id: number): Promise<Category> {
    const response = await http.patch<{ data: Category }>(`${endpoint}/${id}/toggle-status`)

    return response.data.data
  },
}
