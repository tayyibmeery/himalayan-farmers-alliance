<template>
  <FormModal :isOpen="isOpen" :title="formData.id ? 'Edit Partner' : 'Add Partner'"
    :subtitle="formData.id ? 'Update the partner details below.' : 'Fill in the details to add a new partner.'"
    :saveLabel="formData.id ? 'Update' : 'Create'" @close="close" @save="save">
    <template #fields>
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Logo Upload — REQUIRED -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Logo <span class="text-red-500">*</span>
          </label>
          <div
            class="relative flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-lg transition-all duration-200"
            :class="[
              displayImage
                ? 'border-green-400 bg-green-50 dark:bg-green-900/10'
                : 'border-gray-300 dark:border-gray-600 hover:border-brand-400 dark:hover:border-brand-500 bg-[#F6F4EE] dark:bg-gray-700/50',
            ]">
            <div class="space-y-2 text-center w-full">
              <div v-if="displayImage" class="relative inline-block">
                <img :src="displayImage" alt="Preview"
                  class="mx-auto max-h-40 w-auto object-contain rounded-lg shadow-md" @error="handlePreviewError" />
                <button type="button" @click="removeImage"
                  class="absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white rounded-full w-8 h-8 flex items-center justify-center shadow-lg transition-all duration-200 hover:scale-110">
                  <i class="fas fa-times text-sm"></i>
                </button>
              </div>

              <div v-else>
                <div class="flex justify-center">
                  <div class="w-16 h-16 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center">
                    <i class="fas fa-cloud-upload-alt text-3xl text-blue-500 dark:text-blue-400"></i>
                  </div>
                </div>
                <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                  <label for="partner-logo-upload"
                    class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-brand-500 transition-colors duration-200">
                    <span>Upload a file</span>
                    <input id="partner-logo-upload" type="file" accept="image/*" class="sr-only"
                      @change="handleImageUpload" />
                  </label>
                  <p class="pl-1 text-gray-500 dark:text-gray-400">or drag and drop</p>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF, SVG, WEBP up to 2MB</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Name (optional) -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Name <span class="text-xs text-gray-400">(optional)</span>
          </label>
          <input v-model="formData.name" type="text" placeholder="e.g. Local Cooperative Partner"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Website (optional) -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Website <span class="text-xs text-gray-400">(optional)</span>
          </label>
          <input v-model="formData.website" type="text" placeholder="https://example.com"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Description (optional) -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Description <span class="text-xs text-gray-400">(optional)</span>
          </label>
          <textarea v-model="formData.description" rows="3" placeholder="Brief description of the partnership"
            class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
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
import type { Partner } from '@/stores/partnerStore'

const props = defineProps<{
  isOpen: boolean
  initialData?: Partner | null
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'save', data: FormData): void
}>()

const imageFile = ref<File | null>(null)
const imagePreview = ref<string | null>(null)
// Flag: user clicked × to remove the existing logo (must upload a new one before saving)
const logoRemoved = ref(false)

const formData = ref<Partial<Partner>>({
  name: '',
  logo: '',
  website: '',
  description: '',
  order: 0,
  status: true,
})

const getStorageUrl = (imagePath: string | null | undefined): string => {
  if (!imagePath) return ''
  if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) return imagePath
  const baseUrl = (import.meta.env.VITE_BASE_URL as string) || window.location.origin
  if (imagePath.startsWith('/storage/')) return `${baseUrl}${imagePath}`
  if (imagePath.startsWith('storage/')) return `${baseUrl}/${imagePath}`
  return `${baseUrl}/storage/${imagePath}`
}

const displayImage = computed(() => {
  // If user just picked a new file → show that preview
  if (imagePreview.value) return imagePreview.value
  // If user clicked × to remove → show nothing
  if (logoRemoved.value) return null
  // Otherwise show existing logo from DB
  if (formData.value.logo) return getStorageUrl(formData.value.logo)
  return null
})

const resetForm = () => {
  formData.value = {
    name: '',
    logo: '',
    website: '',
    description: '',
    order: 0,
    status: true,
  }
  imageFile.value = null
  imagePreview.value = null
  logoRemoved.value = false
}

const close = () => emit('close')

const handlePreviewError = (event: Event) => {
  const img = event.target as HTMLImageElement
  img.src =
    'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="200" height="200"%3E%3Crect width="200" height="200" fill="%23e5e7eb"/%3E%3Ctext x="50" y="110" font-family="sans-serif" font-size="20" fill="%236b7280"%3ENo Image%3C/text%3E%3C/svg%3E'
}

const handleImageUpload = (event: Event) => {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]
  if (!file) return

  const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp']
  if (!validTypes.includes(file.type)) {
    alert('Please upload a valid image file (JPEG, PNG, GIF, SVG, WEBP)')
    return
  }
  if (file.size > 2 * 1024 * 1024) {
    alert('Image size must be less than 2MB')
    return
  }

  imageFile.value = file
  logoRemoved.value = false          // ← new file → no longer "removed"
  const reader = new FileReader()
  reader.onload = (e) => {
    imagePreview.value = e.target?.result as string
  }
  reader.readAsDataURL(file)
  target.value = ''
}

const removeImage = () => {
  // User clicked × — clear preview and mark the existing logo as removed
  imageFile.value = null
  imagePreview.value = null
  logoRemoved.value = true
}

const save = () => {
  // Logo is mandatory
  const hasExisting = !logoRemoved.value && !!formData.value.logo
  const hasNew = !!imageFile.value

  if (!hasExisting && !hasNew) {
    alert('Please upload a logo — this field is required.')
    return
  }

  const form = new FormData()

  const fields = ['name', 'website', 'description'] as const
  fields.forEach((field) => {
    const value = formData.value[field]
    if (value !== undefined && value !== null && value !== '') {
      form.append(field, String(value))
    }
  })

  if (formData.value.order !== undefined && formData.value.order !== null) {
    form.append('order', String(formData.value.order))
  }
  form.append('status', formData.value.status ? '1' : '0')

  // If user removed the logo but did NOT upload a new one, tell backend to clear it.
  // (The backend will reject this anyway due to mandatory validation — but this makes intent explicit.)
  if (logoRemoved.value && !imageFile.value) {
    form.append('logo_removed', '1')
  }

  if (imageFile.value) {
    form.append('logo', imageFile.value)
  }

  emit('save', form)
}

watch(
  () => props.initialData,
  (newVal) => {
    if (newVal) {
      formData.value = { ...newVal, status: !!newVal.status }
      logoRemoved.value = false
      imageFile.value = null
      imagePreview.value = null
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
