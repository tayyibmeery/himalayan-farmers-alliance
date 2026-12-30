<template>
  <div class="space-y-6">
    <PageBreadcrumb :pageTitle="'Landing Settings'" />

    <!-- Header -->
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <h1 class="text-2xl font-semibold text-[#14532D] dark:text-white">Landing Page Sections</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
          Enable/disable sections, control their order, and manage what appears in the navbar and footer.
        </p>
      </div>
      <div class="flex gap-2">
        <button type="button" @click="resetSettings"
          class="inline-flex items-center gap-2 rounded-lg border border-[#BBF7D0] bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-[#ECFDF5] dark:border-white/10 dark:bg-transparent dark:text-slate-300 dark:hover:bg-white/[0.06]">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Reset to Defaults
        </button>
      </div>
    </div>

    <!-- Loading -->
    <div v-if="store.loading && !store.items.length" class="flex justify-center py-16">
      <div class="h-8 w-8 animate-spin rounded-full border-4 border-[#BBF7D0] border-t-[#16A34A]" />
    </div>

    <!-- Table -->
    <div v-else
      class="overflow-hidden rounded-2xl border border-[#BBF7D0] bg-white dark:border-white/5 dark:bg-[#0B3D1F]">
      <table class="w-full text-sm">
        <thead
          class="bg-[#ECFDF5] text-left text-xs uppercase tracking-wider text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
          <tr>
            <th class="px-4 py-3">Order</th>
            <th class="px-4 py-3">Section</th>
            <th class="px-4 py-3">Title / Subtitle</th>
            <th class="px-4 py-3">Nav Label</th>
            <th class="px-4 py-3 text-center">Navbar</th>
            <th class="px-4 py-3 text-center">Footer</th>
            <th class="px-4 py-3 text-center">Enabled</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in store.orderedItems" :key="item.id" class="border-t border-[#BBF7D0] dark:border-white/5">
            <!-- Order -->
            <td class="px-4 py-3">
              <input v-model.number="item.order" type="number" min="0" @change="saveItem(item)"
                class="w-16 rounded-lg border border-[#BBF7D0] bg-white px-2 py-1.5 text-center text-sm dark:border-white/10 dark:bg-white/[0.04] dark:text-white" />
            </td>

            <!-- Section name -->
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                <i :class="[item.icon, 'text-base text-[#16A34A] dark:text-green-400']"></i>
                <div>
                  <div class="font-medium text-[#14532D] dark:text-white">{{ item.section_name }}</div>
                  <div class="font-mono text-xs text-slate-400 dark:text-slate-500">{{ item.section_key }}</div>
                </div>
              </div>
            </td>

            <!-- Title / Subtitle -->
            <td class="px-4 py-3">
              <input v-model="item.section_title" type="text" placeholder="Section title" @blur="saveItem(item)"
                class="mb-1.5 w-full rounded-lg border border-[#BBF7D0] bg-white px-3 py-1.5 text-sm dark:border-white/10 dark:bg-white/[0.04] dark:text-white" />
              <input v-model="item.section_subtitle" type="text" placeholder="Section subtitle" @blur="saveItem(item)"
                class="w-full rounded-lg border border-[#BBF7D0] bg-white px-3 py-1.5 text-xs dark:border-white/10 dark:bg-white/[0.04] dark:text-white" />
            </td>

            <!-- Nav label -->
            <td class="px-4 py-3">
              <input v-model="item.nav_label" type="text" placeholder="Nav label" @blur="saveItem(item)"
                class="w-full rounded-lg border border-[#BBF7D0] bg-white px-3 py-1.5 text-sm dark:border-white/10 dark:bg-white/[0.04] dark:text-white" />
            </td>

            <!-- Navbar toggle -->
            <td class="px-4 py-3 text-center">
              <button type="button" @click="toggle(item, 'show_in_navbar')" :class="[
                'inline-flex h-6 w-11 items-center rounded-full transition-colors',
                item.show_in_navbar ? 'bg-[#16A34A]' : 'bg-slate-300 dark:bg-white/10',
              ]">
                <span :class="[
                  'inline-block h-4 w-4 transform rounded-full bg-white transition',
                  item.show_in_navbar ? 'translate-x-6' : 'translate-x-1',
                ]" />
              </button>
            </td>

            <!-- Footer toggle -->
            <td class="px-4 py-3 text-center">
              <button type="button" @click="toggle(item, 'show_in_footer')" :class="[
                'inline-flex h-6 w-11 items-center rounded-full transition-colors',
                item.show_in_footer ? 'bg-[#16A34A]' : 'bg-slate-300 dark:bg-white/10',
              ]">
                <span :class="[
                  'inline-block h-4 w-4 transform rounded-full bg-white transition',
                  item.show_in_footer ? 'translate-x-6' : 'translate-x-1',
                ]" />
              </button>
            </td>

            <!-- Enabled toggle -->
            <td class="px-4 py-3 text-center">
              <button type="button" @click="toggle(item, 'enabled')" :class="[
                'inline-flex h-6 w-11 items-center rounded-full transition-colors',
                item.enabled ? 'bg-[#16A34A]' : 'bg-slate-300 dark:bg-white/10',
              ]">
                <span :class="[
                  'inline-block h-4 w-4 transform rounded-full bg-white transition',
                  item.enabled ? 'translate-x-6' : 'translate-x-1',
                ]" />
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import { useLandingSettingStore } from '@/stores/landingSettingStore'
import { useToast } from '@/composables/useToast'

const store = useLandingSettingStore()
const toast = useToast()

onMounted(async () => {
  try {
    await store.fetchItems()
  } catch (e: any) {
    toast.error(e.message || 'Failed to load landing settings')
  }
})

const saveItem = async (item: any) => {
  try {
    await store.updateItem(item.id, {
      order: item.order,
      section_title: item.section_title,
      section_subtitle: item.section_subtitle,
      nav_label: item.nav_label,
    })
  } catch (e: any) {
    toast.error(e.message || 'Failed to update setting')
  }
}

const toggle = async (
  item: any,
  field: 'enabled' | 'show_in_navbar' | 'show_in_footer'
) => {
  const newValue = !item[field]
  item[field] = newValue
  try {
    await store.updateItem(item.id, { [field]: newValue } as any)
  } catch (e: any) {
    item[field] = !newValue // revert on error
    toast.error(e.message || 'Failed to update setting')
  }
}

const resetSettings = async () => {
  if (!confirm('Reset all landing settings to their defaults?')) return
  try {
    await store.resetSettings()
    toast.success('Settings reset to defaults')
  } catch (e: any) {
    toast.error(e.message || 'Failed to reset settings')
  }
}
</script>
