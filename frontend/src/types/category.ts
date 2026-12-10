export interface Category {
  id: number
  name: string
  slug: string
  description: string | null
  is_active: boolean
  created_at: string | null
  updated_at: string | null
}

export interface CategoryListParams {
  page?: number
  search?: string
  status?: 'active' | 'inactive' | 'all'
}

export interface CreateCategoryData {
  name: string
  description?: string | null
  is_active?: boolean
}

export type UpdateCategoryData = Partial<CreateCategoryData>
