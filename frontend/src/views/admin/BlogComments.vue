<template>
  <div class="space-y-6">
    <PageBreadcrumb :pageTitle="'Blog Comments'" />

    <div class="flex flex-wrap gap-3">
      <button @click="filter('all')" :class="filterBtn(filterType === 'all')">All</button>
      <button @click="filter('pending')" :class="filterBtn(filterType === 'pending')">Pending</button>
      <button @click="filter('approved')" :class="filterBtn(filterType === 'approved')">Approved</button>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-[#F6F4EE] dark:bg-white/[0.03] text-left">
          <tr>
            <th class="p-3">Author</th>
            <th class="p-3">Comment</th>
            <th class="p-3">Post</th>
            <th class="p-3">Status</th>
            <th class="p-3">Date</th>
            <th class="p-3"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in items" :key="c.id" class="border-t border-gray-200 dark:border-gray-700">
            <td class="p-3">
              <div class="font-medium">{{ c.name }}</div>
              <div class="text-xs text-gray-500">{{ c.email }}</div>
            </td>
            <td class="p-3 max-w-md">
              <p class="line-clamp-3">{{ c.content }}</p>
            </td>
            <td class="p-3 text-xs">
              <router-link :to="`/blog/${c.blog_post?.slug || ''}`" class="text-blue-600" target="_blank">
                {{ c.blog_post?.title || '—' }}
              </router-link>
            </td>
            <td class="p-3">
              <span :class="c.is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
                class="px-2 py-0.5 rounded-full text-xs">
                {{ c.is_approved ? 'Approved' : 'Pending' }}
              </span>
            </td>
            <td class="p-3 text-xs">{{ new Date(c.created_at).toLocaleDateString() }}</td>
            <td class="p-3 text-right whitespace-nowrap">
              <button v-if="!c.is_approved" @click="approve(c)" class="text-green-600 mr-3 text-sm">Approve</button>
              <button v-else @click="unapprove(c)" class="text-yellow-600 mr-3 text-sm">Unapprove</button>
              <button @click="remove(c)" class="text-red-600 text-sm">Delete</button>
            </td>
          </tr>
          <tr v-if="!items.length">
            <td colspan="6" class="p-6 text-center text-gray-500">No comments.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import PageBreadcrumb from '@/components/common/PageBreadcrumb.vue'
import api from '@/services/api'
import { useToast } from '@/composables/useToast'

const toast = useToast()
const items = ref<any[]>([])
const filterType = ref<'all' | 'pending' | 'approved'>('all')

function filterBtn(active: boolean) {
  return active
    ? 'px-4 py-2 rounded-lg bg-[#14532D] text-white text-sm'
    : 'px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 text-sm'
}

async function load() {
  try {
    const params: any = {}
    if (filterType.value !== 'all') params.status = filterType.value
    const res = await api.get('/admin/blog-comments', { params })
    items.value = res.data.data
  } catch (e: any) {
    toast.error(e.message || 'Failed to load comments')
  }
}

function filter(t: 'all' | 'pending' | 'approved') {
  filterType.value = t
  load()
}

async function approve(c: any) {
  try {
    await api.post(`/admin/blog-comments/${c.id}/approve`)
    load()
  } catch { toast.error('Failed to approve') }
}

async function unapprove(c: any) {
  try {
    await api.post(`/admin/blog-comments/${c.id}/unapprove`)
    load()
  } catch { toast.error('Failed to unapprove') }
}

async function remove(c: any) {
  if (!confirm('Delete this comment?')) return
  try {
    await api.delete(`/admin/blog-comments/${c.id}`)
    load()
  } catch { toast.error('Failed to delete') }
}

onMounted(load)
</script>
