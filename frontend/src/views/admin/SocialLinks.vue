<template>
  <div class="space-y-6">
    <PageBreadcrumb :pageTitle="'Social Links'" />
    <DataTable :store="socialLinkStore" :columns="columns" title="Social Links" addButtonLabel="Add Social Link"
      :modalComponent="SocialLinkFormModal">
      <!-- Platform badge -->
      <template #cell-platform="{ item }">
        <span class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-xs font-medium text-white"
          :style="{ background: item.color || '#4b5563' }">
          <i :class="item.icon || 'fas fa-link'"></i>
          {{ item.platform }}
        </span>
      </template>

      <!-- URL -->
      <template #cell-url="{ item }">
        <span class="text-sm text-gray-600 dark:text-gray-400 truncate block max-w-xs" :title="item.url">
          {{ item.url }}
        </span>
      </template>

      <!-- Widget -->
      <template #cell-show_in_widget="{ item }">
        <span :class="item.show_in_widget ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600'"
          class="px-2 py-0.5 rounded-full text-xs">
          {{ item.show_in_widget ? 'Yes' : 'No' }}
        </span>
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
import SocialLinkFormModal from '@/components/admin/SocialLinkFormModal.vue'
import { useSocialLinkStore } from '@/stores/socialLinkStore'
import type { ColumnDefinition } from '@/types/table'

const socialLinkStore = useSocialLinkStore()

const columns: ColumnDefinition[] = [
  { key: 'id', label: 'ID', sortable: true },
  { key: 'platform', label: 'Platform', sortable: true },
  { key: 'label', label: 'Label', sortable: true },
  { key: 'url', label: 'URL', sortable: false },
  { key: 'show_in_widget', label: 'Widget', sortable: false },
  { key: 'order', label: 'Order', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
]

onMounted(() => {
  socialLinkStore.fetchItems(1)
})
</script>