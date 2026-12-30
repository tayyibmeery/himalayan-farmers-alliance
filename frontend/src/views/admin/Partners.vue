<template>
  <div class="space-y-6">
    <PageBreadcrumb :pageTitle="'Partners'" />
    <DataTable :store="partnerStore" :columns="columns" title="Partners" addButtonLabel="Add Partner"
      :modalComponent="PartnerFormModal">
      <!-- Logo column -->
      <template #cell-logo="{ item }">
        <div class="flex-shrink-0">
          <img v-if="item.logo_url || item.logo" :src="item.logo_url || getImageUrl(item.logo)"
            :alt="item.name || 'Partner'"
            class="w-16 h-12 rounded-lg object-contain bg-white border border-gray-200 dark:border-gray-600 shadow-sm p-1"
            @error="handleImageError" />
          <div v-else
            class="w-16 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center border border-gray-200 dark:border-gray-600">
            <i class="fas fa-image text-gray-400 dark:text-gray-500"></i>
          </div>
        </div>
      </template>

      <!-- Name -->
      <template #cell-name="{ item }">
        <span class="text-sm text-gray-700 dark:text-gray-300">{{ item.name || '—' }}</span>
      </template>

      <!-- Website -->
      <template #cell-website="{ item }">
        <a v-if="item.website" :href="item.website" target="_blank" rel="noopener noreferrer"
          class="text-sm text-blue-600 hover:underline truncate block max-w-xs">
          {{ item.website }}
        </a>
        <span v-else class="text-gray-400 text-xs">—</span>
      </template>

      <!-- Status -->
      <template #cell-status="{ item }">
        <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-full" :class="item.status
          ? 'bg-[#E3EDD6] text-[#1C4A2B] dark:bg-green-900/30 dark:text-green-400'
          : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'">
          <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="item.status ? 'bg-green-500' : 'bg-red-500'"></span>
          {{ item.status ? 'Active' : 'Inactive' }}
        </span>
      </template>
    </DataTable>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import DataTable from '@/components/common/DataTable.vue'
import PartnerFormModal from '@/components/admin/PartnerFormModal.vue'
import { usePartnerStore } from '@/stores/partnerStore'
import type { ColumnDefinition } from '@/types/table'

const partnerStore = usePartnerStore()

const getImageUrl = (imagePath: string | null | undefined): string => {
  if (!imagePath) return ''
  if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) return imagePath
  const baseUrl = (import.meta.env.VITE_BASE_URL as string) || window.location.origin
  if (imagePath.startsWith('/storage/')) return `${baseUrl}${imagePath}`
  if (imagePath.startsWith('storage/')) return `${baseUrl}/${imagePath}`
  if (imagePath.startsWith('partners/')) return `${baseUrl}/storage/${imagePath}`
  return `${baseUrl}/storage/${imagePath}`
}

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement
  img.style.display = 'none'
  const parent = img.parentElement
  if (parent) {
    const fallback = document.createElement('div')
    fallback.className =
      'w-16 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center border border-gray-200 dark:border-gray-600'
    fallback.innerHTML = '<i class="fas fa-image text-gray-400 dark:text-gray-500"></i>'
    parent.appendChild(fallback)
  }
}

const columns: ColumnDefinition[] = [
  { key: 'id', label: 'ID', sortable: true },
  { key: 'logo', label: 'Logo', sortable: false },
  { key: 'name', label: 'Name', sortable: true },
  { key: 'website', label: 'Website', sortable: false },
  { key: 'order', label: 'Order', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
]

onMounted(() => {
  partnerStore.fetchItems(1)
})
</script>
