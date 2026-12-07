export type CategoryTone = 'blue' | 'green' | 'pink' | 'purple' | 'yellow' | 'emerald'

export interface Category {
  id: number
  slug: string
  name: string
  tone: CategoryTone
}

export interface CategorySummary extends Category {
  articlesCount: number
}

export interface Article {
  id: number
  slug: string
  title: string
  excerpt: string
  imageUrl: string
  imageAlt: string
  publishedAt: string
  author: { id: number; name: string }
  commentsCount: number
  category: Category
}

export interface NavigationLink {
  label: string
  href: string
  active?: boolean
}
