export interface PaginationLink {
  url: string | null
  label: string
  page?: number | null
  active: boolean
}

export interface PaginationMeta {
  current_page: number
  last_page: number
  per_page: number
  from: number | null
  to: number | null
  total: number
  links: PaginationLink[]
}

export interface PaginatedResponse<T> {
  data: T[]
  meta: PaginationMeta
}
