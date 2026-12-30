<template>
  <FormModal :isOpen="isOpen" :title="formData.id ? 'Edit Project' : 'Add Project'"
    :subtitle="formData.id ? 'Update the project details below.' : 'Fill in the details to add a new project.'"
    :saveLabel="formData.id ? 'Update' : 'Create'" @close="close" @save="save">
    <template #fields>
      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Title -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Title <span class="text-red-500">*</span>
          </label>
          <input v-model="formData.title" type="text" placeholder="e.g. High-Altitude Tunnel Farming Initiative"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            required />
        </div>

        <!-- Slug -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Slug
          </label>
          <input v-model="formData.slug" type="text" placeholder="e.g. high-altitude-tunnel-farming-initiative"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave empty to auto-generate from title</p>
        </div>

        <!-- Excerpt -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Excerpt
          </label>
          <textarea v-model="formData.excerpt" rows="2" placeholder="Brief summary shown in the projects grid"
            class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
        </div>

        <!-- Content -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Content
          </label>
          <textarea v-model="formData.content" rows="8" placeholder="Full project details (markdown supported)"
            class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 font-mono text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
        </div>

        <!-- Image Upload -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Cover Image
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
                  class="mx-auto max-h-48 w-auto object-contain rounded-lg shadow-md" @error="handlePreviewError" />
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
                  <label for="project-image-upload"
                    class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-brand-500 transition-colors duration-200">
                    <span>Upload a file</span>
                    <input id="project-image-upload" type="file" accept="image/*" class="sr-only"
                      @change="handleImageUpload" />
                  </label>
                  <p class="pl-1 text-gray-500 dark:text-gray-400">or drag and drop</p>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF, SVG, WEBP up to 4MB</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sector -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Sector
          </label>
          <input v-model="formData.sector" type="text" placeholder="e.g. Climate-Resilient Agriculture"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Location -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Location
          </label>
          <input v-model="formData.location" type="text" placeholder="e.g. Gilgit-Baltistan"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Status Label -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Status Label
          </label>
          <select v-model="formData.status_label"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option value="">—</option>
            <option value="Ongoing">Ongoing</option>
            <option value="Completed">Completed</option>
            <option value="Planned">Planned</option>
          </select>
        </div>

        <!-- Duration -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Duration
          </label>
          <input v-model="formData.duration" type="text" placeholder="e.g. 2024 – 2026"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Client -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Client
          </label>
          <input v-model="formData.client" type="text" placeholder="e.g. Local Cooperative"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Partners -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Partners
          </label>
          <input v-model="formData.partners" type="text" placeholder="e.g. Local cooperatives, private investors"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Start Date -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Start Date
          </label>
          <input v-model="formData.start_date" type="date"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
        </div>

        <!-- End Date -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            End Date
          </label>
          <input v-model="formData.end_date" type="date"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
        </div>

        <!-- Highlights -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Highlights
          </label>
          <textarea v-model="highlightsText" rows="3"
            placeholder="One highlight per line&#10;e.g. Tunnel farming systems&#10;Climate-adapted seeds"
            class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
        </div>

        <!-- Outcomes -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Outcomes
          </label>
          <textarea v-model="outcomesText" rows="3"
            placeholder="One outcome per line&#10;e.g. Extended growing season&#10;Reduced frost losses"
            class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"></textarea>
        </div>

        <!-- Gallery upload -->
        <div class="sm:col-span-2">
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Gallery Images
          </label>

          <!-- Existing images (already saved) -->
          <div v-if="existingGalleryUrls.length" class="mb-2 flex flex-wrap gap-2">
            <div v-for="(url, i) in existingGalleryUrls" :key="'old-' + i" class="relative w-20 h-20 group">
              <img :src="url" alt=""
                class="w-full h-full object-cover rounded-lg border border-gray-200 dark:border-gray-700" />
            </div>
          </div>

          <!-- New previews -->
          <div v-if="newGalleryPreviews.length" class="mb-2 flex flex-wrap gap-2">
            <div v-for="(preview, index) in newGalleryPreviews" :key="'new-' + index" class="relative w-20 h-20 group">
              <img :src="preview" alt=""
                class="w-full h-full object-cover rounded-lg border border-gray-200 dark:border-gray-700" />
              <button type="button" @click="removeNewGalleryImage(index)"
                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600 transition">
                ×
              </button>
            </div>
          </div>

          <input type="file" accept="image/*" multiple @change="handleGalleryUpload"
            class="dark:bg-dark-900 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs dark:border-gray-700 dark:bg-gray-900 dark:text-white/90" />
          <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
            {{ existingGalleryUrls.length + newGalleryPreviews.length }} image(s). New files are appended to the
            existing gallery.
          </p>
        </div>

        <!-- Order -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Order
          </label>
          <input v-model.number="formData.order" type="number" min="0"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30" />
        </div>

        <!-- Featured -->
        <div>
          <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Featured
          </label>
          <select v-model="formData.featured"
            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90">
            <option :value="true">Yes</option>
            <option :value="false">No</option>
          </select>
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
import type { Project } from '@/stores/projectStore'

const props = defineProps<{
  isOpen: boolean
  initialData?: Project | null
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'save', data: FormData): void
}>()

const imageFile = ref<File | null>(null)
const imagePreview = ref<string | null>(null)

const galleryFiles = ref<File[]>([])
const newGalleryPreviews = ref<string[]>([])

const highlightsText = ref('')
const outcomesText = ref('')

const formData = ref<Partial<Project>>({
  title: '',
  slug: '',
  excerpt: '',
  content: '',
  image: null,
  sector: '',
  location: '',
  status_label: '',
  client: '',
  partners: '',
  duration: '',
  highlights: [],
  outcomes: [],
  gallery: [],
  start_date: '',
  end_date: '',
  order: 0,
  featured: false,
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
  if (imagePreview.value) return imagePreview.value
  if (formData.value.image) return getStorageUrl(formData.value.image)
  return null
})

const existingGalleryUrls = computed(() => {
  const g = formData.value.gallery || []
  return g.map((p) => getStorageUrl(p)).filter(Boolean) as string[]
})

const resetForm = () => {
  formData.value = {
    title: '',
    slug: '',
    excerpt: '',
    content: '',
    image: null,
    sector: '',
    location: '',
    status_label: '',
    client: '',
    partners: '',
    duration: '',
    highlights: [],
    outcomes: [],
    gallery: [],
    start_date: '',
    end_date: '',
    order: 0,
    featured: false,
    status: true,
  }
  imageFile.value = null
  imagePreview.value = null
  galleryFiles.value = []
  newGalleryPreviews.value = []
  highlightsText.value = ''
  outcomesText.value = ''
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
  if (file.size > 4 * 1024 * 1024) {
    alert('Image size must be less than 4MB')
    return
  }

  imageFile.value = file
  const reader = new FileReader()
  reader.onload = (e) => {
    imagePreview.value = e.target?.result as string
  }
  reader.readAsDataURL(file)
  target.value = ''
}

const removeImage = () => {
  formData.value.image = null
  imageFile.value = null
  imagePreview.value = null
}

const handleGalleryUpload = (event: Event) => {
  const target = event.target as HTMLInputElement
  const files = target.files
  if (!files) return

  const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp']
  Array.from(files).forEach((file) => {
    if (!validTypes.includes(file.type)) return
    if (file.size > 4 * 1024 * 1024) return

    galleryFiles.value.push(file)
    const reader = new FileReader()
    reader.onload = (e) => {
      newGalleryPreviews.value.push(e.target?.result as string)
    }
    reader.readAsDataURL(file)
  })
  target.value = ''
}

const removeNewGalleryImage = (index: number) => {
  galleryFiles.value.splice(index, 1)
  newGalleryPreviews.value.splice(index, 1)
}

const save = () => {
  const form = new FormData()

  // Simple fields — always sent
  const fields: (keyof Project)[] = [
    'title',
    'slug',
    'excerpt',
    'content',
    'sector',
    'location',
    'status_label',
    'client',
    'partners',
    'duration',
    'start_date',
    'end_date',
  ]
  fields.forEach((field) => {
    const value = formData.value[field]
    if (value !== undefined && value !== null && value !== '') {
      form.append(field, String(value))
    }
  })

  // Booleans
  form.append('featured', formData.value.featured ? '1' : '0')
  form.append('status', formData.value.status ? '1' : '0')

  // Numbers
  if (formData.value.order !== undefined && formData.value.order !== null) {
    form.append('order', String(formData.value.order))
  }

  // Arrays (highlights, outcomes) — one per line
  const highlights = highlightsText.value
    .split('\n')
    .map((s) => s.trim())
    .filter(Boolean)
  const outcomes = outcomesText.value
    .split('\n')
    .map((s) => s.trim())
    .filter(Boolean)
  form.append('highlights', JSON.stringify(highlights))
  form.append('outcomes', JSON.stringify(outcomes))

  // Files
  if (imageFile.value) {
    form.append('image', imageFile.value)
  }
  galleryFiles.value.forEach((f) => form.append('gallery_files[]', f))

  emit('save', form)
}

watch(
  () => props.initialData,
  (newVal) => {
    if (newVal) {
      formData.value = {
        ...newVal,
        status: !!newVal.status,
        featured: !!newVal.featured,
      }
      highlightsText.value = (newVal.highlights || []).join('\n')
      outcomesText.value = (newVal.outcomes || []).join('\n')
      imageFile.value = null
      imagePreview.value = null
      galleryFiles.value = []
      newGalleryPreviews.value = []
    } else {
      resetForm()
    }
  },
  { immediate: true }
)

watch(
  () => props.isOpen,
  (open) => {
    if (!open) resetForm()
  }
)
</script>
