// frontend/src/stores/socialLinkStore.ts
import { defineStore } from 'pinia'
import api from '@/services/api'
import type { PaginatedResponse } from '@/types'

export interface SocialLink {
  id: number
  platform: string
  label: string | null
  url: string
  icon: string | null
  color: string | null
  show_in_widget: boolean
  order: number
  status: boolean
  created_at: string
  updated_at: string
}

export const useSocialLinkStore = defineStore('socialLinks', {
  state: () => ({
    items: [] as SocialLink[],
    pagination: null as PaginatedResponse<SocialLink> | null,
    meta: { platforms: {} as Record<string, string> },
    loading: false,
    error: null as string | null,
    search: '',
    perPage: 10,
    sortBy: 'order',
    sortOrder: 'asc' as 'asc' | 'desc',
  }),

  actions: {
    async fetchItems(page = 1, options: {
      search?: string
      perPage?: number
      sortBy?: string
      sortOrder?: 'asc' | 'desc'
      status?: boolean | null
      platform?: string
    } = {}) {
      const search = options.search ?? this.search
      const perPage = options.perPage ?? this.perPage
      const sortBy = options.sortBy ?? this.sortBy
      const sortOrder = options.sortOrder ?? this.sortOrder

      if (options.search !== undefined) this.search = options.search
      if (options.perPage !== undefined) this.perPage = options.perPage
      if (options.sortBy !== undefined) this.sortBy = options.sortBy
      if (options.sortOrder !== undefined) this.sortOrder = options.sortOrder

      this.loading = true
      this.error = null

      try {
        const params: any = { page, per_page: perPage, sort_by: sortBy, sort_order: sortOrder }
        if (search) params.search = search
        if (options.platform) params.platform = options.platform
        if (options.status !== null && options.status !== undefined) params.status = options.status

        const res = await api.get('/admin/social-links', { params })
        const paginator = res.data.data
        this.items = paginator.data
        this.pagination = paginator
        this.meta = res.data.meta || { platforms: {} }
      } catch (e: any) {
        this.error = e.message || 'Failed to fetch social links'
        throw e
      } finally {
        this.loading = false
      }
    },

    async fetchAll() { await this.fetchItems(1, { perPage: 1000 }) },

    async create(data: Partial<SocialLink>): Promise<SocialLink> {
      this.loading = true
      this.error = null
      try {
        const res = await api.post('/admin/social-links', data)
        return res.data.data
      } catch (e: any) {
        this.error = e.message || 'Failed to create social link'
        throw e
      } finally { this.loading = false }
    },

    async update(id: number, data: Partial<SocialLink>): Promise<SocialLink> {
      this.loading = true
      this.error = null
      try {
        const res = await api.put(`/admin/social-links/${id}`, data)
        return res.data.data
      } catch (e: any) {
        this.error = e.message || 'Failed to update social link'
        throw e
      } finally { this.loading = false }
    },

    async delete(id: number): Promise<void> {
      this.loading = true
      this.error = null
      try {
        await api.delete(`/admin/social-links/${id}`)
      } catch (e: any) {
        this.error = e.message || 'Failed to delete social link'
        throw e
      } finally { this.loading = false }
    },

    async reorder(items: { id: number; order: number }[]): Promise<void> {
      await api.post('/admin/social-links/reorder', { items })
    },

    async bulkStatus(ids: number[], status: boolean): Promise<void> {
      await api.post('/admin/social-links/bulk-status', { ids, status })
    },

    async bulkDelete(ids: number[]): Promise<void> {
      await api.delete('/admin/social-links/bulk-delete', { data: { ids } })
    },

    reset() {
      this.items = []
      this.pagination = null
      this.loading = false
      this.error = null
      this.search = ''
      this.perPage = 10
      this.sortBy = 'order'
      this.sortOrder = 'asc'
    },
  },
})