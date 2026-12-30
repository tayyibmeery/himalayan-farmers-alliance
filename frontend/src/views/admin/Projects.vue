<template>
  <div class="space-y-6">
    <PageBreadcrumb :pageTitle="'Projects'" />
    <DataTable :store="projectStore" :columns="columns" title="Projects" addButtonLabel="Add Project"
      :modalComponent="ProjectFormModal">
      <!-- Image column -->
      <template #cell-image="{ item }">
        <div class="flex-shrink-0">
          <img v-if="item.image" :src="getImageUrl(item.image)" :alt="item.title"
            class="w-12 h-12 rounded-lg object-cover border border-gray-200 dark:border-gray-600 shadow-sm"
            @error="handleImageError" />
          <div v-else
            class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center border border-gray-200 dark:border-gray-600">
            <i class="fas fa-image text-gray-400 dark:text-gray-500"></i>
          </div>
        </div>
      </template>

      <!-- Status column -->
      <template #cell-status="{ item }">
        <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-full" :class="item.status
          ? 'bg-[#E3EDD6] text-[#1C4A2B] dark:bg-green-900/30 dark:text-green-400'
          : 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'">
          <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="item.status ? 'bg-green-500' : 'bg-red-500'"></span>
          {{ item.status ? 'Active' : 'Inactive' }}
        </span>
      </template>

      <!-- Featured column -->
      <template #cell-featured="{ item }">
        <span v-if="item.featured" class="text-yellow-500">
          <i class="fas fa-star"></i>
        </span>
        <span v-else class="text-gray-300 dark:text-gray-600">—</span>
      </template>
    </DataTable>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import DataTable from '@/components/common/DataTable.vue'
import ProjectFormModal from '@/components/admin/ProjectFormModal.vue'
import { useProjectStore } from '@/stores/projectStore'
import type { ColumnDefinition } from '@/types/table'

const projectStore = useProjectStore()

const getImageUrl = (imagePath: string | null | undefined): string => {
  if (!imagePath) return ''
  if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) return imagePath
  const baseUrl = (import.meta.env.VITE_BASE_URL as string) || window.location.origin
  if (imagePath.startsWith('/storage/')) return `${baseUrl}${imagePath}`
  if (imagePath.startsWith('storage/')) return `${baseUrl}/${imagePath}`
  if (imagePath.startsWith('projects/')) return `${baseUrl}/storage/${imagePath}`
  return `${baseUrl}/storage/${imagePath}`
}

const handleImageError = (event: Event) => {
  const img = event.target as HTMLImageElement
  img.style.display = 'none'
  const parent = img.parentElement
  if (parent) {
    const fallback = document.createElement('div')
    fallback.className =
      'w-12 h-12 rounded-lg bg-gray-100 dark:bg-gray-700 flex items-center justify-center border border-gray-200 dark:border-gray-600'
    fallback.innerHTML = '<i class="fas fa-image text-gray-400 dark:text-gray-500"></i>'
    parent.appendChild(fallback)
  }
}

const columns: ColumnDefinition[] = [
  { key: 'id', label: 'ID', sortable: true },
  { key: 'image', label: 'Image', sortable: false },
  { key: 'title', label: 'Title', sortable: true },
  { key: 'sector', label: 'Sector', sortable: true },
  { key: 'location', label: 'Location', sortable: true },
  { key: 'featured', label: 'Featured', sortable: true },
  { key: 'order', label: 'Order', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
]

onMounted(() => {
  projectStore.fetchItems(1)
})
</script>
