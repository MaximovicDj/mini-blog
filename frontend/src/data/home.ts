import type { Article, Category, NavigationLink } from '@/types/blog'

const technology: Category = { id: 1, slug: 'technology', name: 'Technology', tone: 'blue' }
const travel: Category = { id: 2, slug: 'travel', name: 'Travel', tone: 'green' }
const health: Category = { id: 3, slug: 'health', name: 'Health', tone: 'pink' }
const photography: Category = { id: 4, slug: 'photography', name: 'Photography', tone: 'purple' }
const lifestyle: Category = { id: 5, slug: 'lifestyle', name: 'Lifestyle', tone: 'yellow' }
const nature: Category = { id: 6, slug: 'nature', name: 'Nature', tone: 'emerald' }
const author = { id: 1, name: 'Admin' }

export const categories: Category[] = [technology, travel, health, lifestyle, photography, nature]

export const headerLinks: NavigationLink[] = [
  { label: 'Home', href: '/', active: true },
  { label: 'Categories', href: '#categories' },
  { label: 'About', href: '#about' },
  { label: 'Contact', href: '#contact' },
]

export const footerLinks: NavigationLink[] = [
  { label: 'Privacy', href: '#privacy' },
  { label: 'Contact', href: '#contact' },
]

export const featuredArticle: Article = {
  id: 7,
  slug: 'a-guide-to-productive-remote-work',
  title: 'A Guide to Productive Remote Work',
  excerpt: 'Practical tips and tools to stay focused, organized, and productive while working from home.',
  imageUrl: 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=1920&q=85',
  imageAlt: 'Mountain landscape',
  publishedAt: '2025-04-15',
  author,
  commentsCount: 8,
  category: technology,
}

const toolsArticle: Article = {
  id: 1,
  slug: 'top-10-tools-for-web-developers-in-2025',
  title: 'Top 10 Tools for Web Developers in 2025',
  excerpt: '',
  imageUrl: 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&q=80',
  imageAlt: 'Web development',
  publishedAt: '2025-04-12',
  author,
  commentsCount: 3,
  category: technology,
}

const travelArticle: Article = {
  id: 2,
  slug: '5-hidden-gems-to-visit-in-europe',
  title: '5 Hidden Gems to Visit in Europe',
  excerpt: '',
  imageUrl: 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=600&q=80',
  imageAlt: 'Travel destination',
  publishedAt: '2025-04-10',
  author,
  commentsCount: 5,
  category: travel,
}

// Temporary presentation data. Components receive the same typed objects via props.
export const latestArticles: Article[] = [
  toolsArticle,
  travelArticle,
  {
    id: 3,
    slug: 'simple-habits-for-a-healthier-lifestyle',
    title: 'Simple Habits for a Healthier Lifestyle',
    excerpt: '',
    imageUrl: 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&q=80',
    imageAlt: 'Healthy food',
    publishedAt: '2025-04-08',
    author,
    commentsCount: 2,
    category: health,
  },
  {
    id: 4,
    slug: 'beginners-guide-to-photography',
    title: "Beginner's Guide to Photography",
    excerpt: '',
    imageUrl: 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=600&q=80',
    imageAlt: 'Photography camera',
    publishedAt: '2025-04-06',
    author,
    commentsCount: 4,
    category: photography,
  },
  {
    id: 5,
    slug: 'how-to-build-a-daily-reading-habit',
    title: 'How to Build a Daily Reading Habit',
    excerpt: '',
    imageUrl: 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=600&q=80',
    imageAlt: 'Books',
    publishedAt: '2025-04-04',
    author,
    commentsCount: 6,
    category: lifestyle,
  },
  {
    id: 6,
    slug: 'the-benefits-of-spending-time-in-nature',
    title: 'The Benefits of Spending Time in Nature',
    excerpt: '',
    imageUrl: 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?w=600&q=80',
    imageAlt: 'Forest',
    publishedAt: '2025-04-02',
    author,
    commentsCount: 3,
    category: nature,
  },
]

export const popularArticles: Article[] = [
  { ...toolsArticle, title: 'Top 10 Tools for Web Developers' },
  featuredArticle,
  travelArticle,
]
