// frontend/src/stores/galleryItemStore.ts
import { defineStore } from 'pinia'
import api from '@/services/api'
import type { PaginatedResponse } from '@/types'

export interface GalleryItem {
  id: number
  title: string
  description: string | null
  image: string | null
  image_url?: string | null
  category: string | null
  location: string | null
  taken_at: string | null
  order: number
  status: boolean
  created_at: string
  updated_at: string
}

export const useGalleryItemStore = defineStore('galleryItems', {
  state: () => ({
    items: [] as GalleryItem[],
    pagination: null as PaginatedResponse<GalleryItem> | null,
    meta: { categories: [] as string[] },
    loading: false,
    error: null as string | null,
    search: '',
    perPage: 10,
    sortBy: 'order',
    sortOrder: 'asc' as 'asc' | 'desc',
  }),

  getters: {
    activeItems: (state) => state.items.filter((item) => item.status === true),
    orderedItems: (state) => [...state.items].sort((a, b) => a.order - b.order),
  },

  actions: {
    async fetchItems(
      page = 1,
      options: {
        search?: string
        perPage?: number
        sortBy?: string
        sortOrder?: 'asc' | 'desc'
        status?: boolean | null
        category?: string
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
        if (options.status !== null && options.status !== undefined) {
          params.status = options.status
        }
        if (options.category) params.category = options.category

        const res = await api.get('/admin/gallery-items', { params })
        // Response: { success, data: <paginator>, meta: { categories } }
        const paginator = res.data.data
        this.items = paginator.data
        this.pagination = paginator
        this.meta = res.data.meta || { categories: [] }
      } catch (e: any) {
        this.error = e.message || 'Failed to fetch gallery items'
        throw e
      } finally {
        this.loading = false
      }
    },

    async fetchAll() {
      await this.fetchItems(1, { perPage: 1000 })
    },

    async setSearch(search: string) {
      this.search = search
      await this.fetchItems(1)
    },

    async setPerPage(perPage: number) {
      this.perPage = perPage
      await this.fetchItems(1)
    },

    async setSort(sortBy: string) {
      if (this.sortBy === sortBy) {
        this.sortOrder = this.sortOrder === 'asc' ? 'desc' : 'asc'
      } else {
        this.sortBy = sortBy
        this.sortOrder = 'asc'
      }
      await this.fetchItems(1)
    },

    async create(data: FormData): Promise<GalleryItem> {
      this.loading = true
      this.error = null
      try {
        // ⚠️ Do NOT set Content-Type — browser adds the multipart boundary
        const res = await api.post('/admin/gallery-items', data)
        return res.data.data
      } catch (e: any) {
        this.error = e.message || 'Failed to create gallery item'
        throw e
      } finally {
        this.loading = false
      }
    },

    async update(id: number, data: FormData): Promise<GalleryItem> {
      this.loading = true
      this.error = null
      try {
        // Use POST + _method=PUT for multipart-safe update
        data.append('_method', 'PUT')
        const res = await api.post(`/admin/gallery-items/${id}`, data)
        return res.data.data
      } catch (e: any) {
        this.error = e.message || 'Failed to update gallery item'
        throw e
      } finally {
        this.loading = false
      }
    },

    async delete(id: number): Promise<void> {
      this.loading = true
      this.error = null
      try {
        await api.delete(`/admin/gallery-items/${id}`)
      } catch (e: any) {
        this.error = e.message || 'Failed to delete gallery item'
        throw e
      } finally {
        this.loading = false
      }
    },

    async reorder(items: { id: number; order: number }[]): Promise<void> {
      this.loading = true
      this.error = null
      try {
        await api.post('/admin/gallery-items/reorder', { items })
      } catch (e: any) {
        this.error = e.message || 'Failed to reorder gallery items'
        throw e
      } finally {
        this.loading = false
      }
    },

    async bulkStatus(ids: number[], status: boolean): Promise<void> {
      this.loading = true
      this.error = null
      try {
        await api.post('/admin/gallery-items/bulk-status', { ids, status })
      } catch (e: any) {
        this.error = e.message || 'Failed to update status'
        throw e
      } finally {
        this.loading = false
      }
    },

    async bulkDelete(ids: number[]): Promise<void> {
      this.loading = true
      this.error = null
      try {
        await api.delete('/admin/gallery-items/bulk-delete', { data: { ids } })
      } catch (e: any) {
        this.error = e.message || 'Failed to delete gallery items'
        throw e
      } finally {
        this.loading = false
      }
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
