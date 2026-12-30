import { defineStore } from 'pinia'
import api from '@/services/api'

export const usePublicProjectStore = defineStore('publicProjects', {
  state: () => ({
    items: [] as any[],
    sectors: [] as string[],
    loading: false,
    current: null as any,
    related: [] as any[],
  }),
  actions: {
    async fetch(sector?: string) {
      this.loading = true
      try {
        const { data } = await api.get('/public/projects', { params: sector ? { sector } : {} })
        this.items = data.data
        this.sectors = data.meta?.sectors || []
      } finally {
        this.loading = false
      }
    },
    async fetchOne(slug: string) {
      this.loading = true
      try {
        const { data } = await api.get(`/public/projects/${slug}`)
        this.current = data.data
        this.related = data.related || []
      } finally {
        this.loading = false
      }
    },
    reset() {
      this.items = []
      this.sectors = []
      this.loading = false
      this.current = null
      this.related = []
    },
  },
})
