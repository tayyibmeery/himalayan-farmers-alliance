// frontend/src/stores/publicGalleryStore.ts
import { defineStore } from 'pinia'
import api from '@/services/api'

export const usePublicGalleryStore = defineStore('publicGallery', {
  state: () => ({
    items: [] as any[],
    categories: [] as string[],
    loading: false,
  }),
  actions: {
    async fetch(category?: string) {
      this.loading = true
      try {
        const { data } = await api.get('/public/gallery', {
          params: category ? { category } : {},
        })
        this.items = data.data
        this.categories = data.meta?.categories || []
      } finally {
        this.loading = false
      }
    },
    reset() {
      this.items = []
      this.categories = []
      this.loading = false
    },
  },
})
