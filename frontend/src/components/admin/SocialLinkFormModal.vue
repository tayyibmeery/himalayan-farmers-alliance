<template>
  <FormModal :isOpen="isOpen" :title="formData.id ? 'Edit Social Link' : 'Add Social Link'"
    :subtitle="formData.id ? 'Update the social link details.' : 'Fill in the details to add a new social link.'"
    :saveLabel="formData.id ? 'Update' : 'Create'" @close="close" @save="save">
    <template #fields>
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Platform -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Platform <span class="text-red-500">*</span>
          </label>
          <select v-model="formData.platform"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            required>
            <option value="">Select platform</option>
            <option v-for="(label, key) in platforms" :key="key" :value="key">{{ label }}</option>
          </select>
        </div>

        <!-- Label -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Label
          </label>
          <input v-model="formData.label" type="text" placeholder="e.g. Facebook"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- URL -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            URL <span class="text-red-500">*</span>
          </label>
          <input v-model="formData.url" type="text" :placeholder="urlPlaceholder"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            required />
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ urlHint }}</p>
        </div>

        <!-- Icon -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Icon Class
          </label>
          <input v-model="formData.icon" type="text" placeholder="e.g. fab fa-facebook-f"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            Leave empty to auto-pick a Font Awesome icon
          </p>
        </div>

        <!-- Color -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Brand Color
          </label>
          <input v-model="formData.color" type="text" placeholder="e.g. #1877f2"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            Hex color for the icon background
          </p>
        </div>

        <!-- Show in widget -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Show in Widget
          </label>
          <select v-model="formData.show_in_widget"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option :value="true">Yes — show in widget</option>
            <option :value="false">No — hide from widget</option>
          </select>
        </div>

        <!-- Order -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Order
          </label>
          <input v-model.number="formData.order" type="number" min="0"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Status -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Status
          </label>
          <select v-model="formData.status"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option :value="true">Active</option>
            <option :value="false">Inactive</option>
          </select>
        </div>
      </div>
    </template>
  </FormModal>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue'
import FormModal from '@/components/common/FormModal.vue'
import type { SocialLink } from '@/stores/socialLinkStore'

const props = defineProps<{
  isOpen: boolean
  initialData?: SocialLink | null
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'save', data: Partial<SocialLink>): void
}>()

const platforms: Record<string, string> = {
  facebook: 'Facebook',
  youtube: 'YouTube',
  whatsapp: 'WhatsApp',
  twitter: 'Twitter / X',
  instagram: 'Instagram',
  linkedin: 'LinkedIn',
  tiktok: 'TikTok',
}

const formData = ref<Partial<SocialLink>>({
  platform: '',
  label: '',
  url: '',
  icon: '',
  color: '',
  show_in_widget: true,
  order: 0,
  status: true,
})

const urlPlaceholder = computed(() => {
  if (formData.value.platform === 'whatsapp') return '923015579810'
  return 'https://www.facebook.com/your-page'
})

const urlHint = computed(() => {
  if (formData.value.platform === 'whatsapp') {
    return 'Enter phone number with country code (no + sign). Used to build wa.me link.'
  }
  return 'Full URL including https://'
})

const resetForm = () => {
  formData.value = {
    platform: '',
    label: '',
    url: '',
    icon: '',
    color: '',
    show_in_widget: true,
    order: 0,
    status: true,
  }
}

const close = () => emit('close')

const save = () => {
  emit('save', { ...formData.value })
}

watch(
  () => props.initialData,
  (newVal) => {
    if (newVal) {
      formData.value = {
        ...newVal,
        show_in_widget: !!newVal.show_in_widget,
        status: !!newVal.status,
      }
    } else {
      resetForm()
    }
  },
  { immediate: true }
)

watch(
  () => props.isOpen,
  (open) => { if (!open) resetForm() }
)
</script>