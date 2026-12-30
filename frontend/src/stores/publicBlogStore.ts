// frontend/src/stores/publicBlogStore.ts
import { defineStore } from 'pinia'
import api from '@/services/api'

export interface BlogPostPublic {
  id: number
  title: string
  slug: string
  excerpt: string | null
  content: string
  image: string | null
  image_url?: string | null
  section_title: string | null
  section_content: string | null
  published_at: string | null
  author: string | null
  comment_count?: number
  created_at: string
}

export interface BlogCommentPublic {
  id: number
  name: string
  content: string
  created_at: string
}

export const usePublicBlogStore = defineStore('publicBlog', {
  state: () => ({
    items: [] as BlogPostPublic[],
    current: null as BlogPostPublic | null,
    comments: [] as BlogCommentPublic[],
    related: [] as BlogPostPublic[],
    loading: false,
    error: null as string | null,
  }),

  actions: {
    async fetchAll() {
      this.loading = true
      try {
        const res = await api.get('/public/blog')
        this.items = res.data.data || []
      } finally {
        this.loading = false
      }
    },

    async fetchOne(slug: string) {
      this.loading = true
      this.error = null
      try {
        const res = await api.get(`/public/blog/${slug}`)
        this.current = res.data.data
        this.comments = res.data.comments || []
        this.related = res.data.related || []
      } catch (e: any) {
        this.error = e.response?.data?.message || 'Failed to load blog post'
        throw e
      } finally {
        this.loading = false
      }
    },

    async postComment(slug: string, payload: { name?: string; email?: string; content: string }) {
      const res = await api.post(`/public/blog/${slug}/comments`, payload)
      return res.data
    },
  },
})
