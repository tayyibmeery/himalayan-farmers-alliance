// frontend/src/stores/partnerStore.ts
import { defineStore } from 'pinia'
import api from '@/services/api'
import type { PaginatedResponse } from '@/types'

export interface Partner {
  id: number
  name: string | null
  logo: string
  logo_url?: string | null
  website: string | null
  description: string | null
  order: number
  status: boolean
  created_at: string
  updated_at: string
}

export const usePartnerStore = defineStore('partners', {
  state: () => ({
    items: [] as Partner[],
    pagination: null as PaginatedResponse<Partner> | null,
    loading: false,
    error: null as string | null,
    search: '',
    perPage: 10,
    sortBy: 'order',
    sortOrder: 'asc' as 'asc' | 'desc',
  }),

  actions: {
    async fetchItems(
      page = 1,
      options: {
        search?: string
        perPage?: number
        sortBy?: string
        sortOrder?: 'asc' | 'desc'
        status?: boolean | null
      } = {}
    ) {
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
        if (options.status !== null && options.status !== undefined) params.status = options.status

        const res = await api.get('/admin/partners', { params })
        const paginator = res.data.data
        this.items = paginator.data
        this.pagination = paginator
      } catch (e: any) {
        this.error = e.message || 'Failed to fetch partners'
        throw e
      } finally {
        this.loading = false
      }
    },

    async fetchAll() { await this.fetchItems(1, { perPage: 1000 }) },

    async create(data: FormData): Promise<Partner> {
      this.loading = true
      this.error = null
      try {
        const res = await api.post('/admin/partners', data)
        return res.data.data
      } catch (e: any) {
        this.error = e.message || 'Failed to create partner'
        throw e
      } finally { this.loading = false }
    },

    async update(id: number, data: FormData): Promise<Partner> {
      this.loading = true
      this.error = null
      try {
        data.append('_method', 'PUT')
        const res = await api.post(`/admin/partners/${id}`, data)
        return res.data.data
      } catch (e: any) {
        this.error = e.message || 'Failed to update partner'
        throw e
      } finally { this.loading = false }
    },

    async delete(id: number): Promise<void> {
      this.loading = true
      this.error = null
      try {
        await api.delete(`/admin/partners/${id}`)
      } catch (e: any) {
        this.error = e.message || 'Failed to delete partner'
        throw e
      } finally { this.loading = false }
    },

    async reorder(items: { id: number; order: number }[]): Promise<void> {
      await api.post('/admin/partners/reorder', { items })
    },

    async bulkStatus(ids: number[], status: boolean): Promise<void> {
      await api.post('/admin/partners/bulk-status', { ids, status })
    },

    async bulkDelete(ids: number[]): Promise<void> {
      await api.delete('/admin/partners/bulk-delete', { data: { ids } })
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
