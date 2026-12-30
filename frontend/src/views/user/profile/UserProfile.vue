<template>
  <div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-semibold tracking-tight text-[#14341F] dark:text-white">My profile</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">View and update your personal information.</p>
      </div>
      <div class="flex gap-3">
        <router-link to="/user/settings"
          class="inline-flex items-center gap-2 rounded-lg border border-[#DEDACB] bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-[#F6F4EE] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:border-white/10 dark:bg-transparent dark:text-slate-300 dark:hover:bg-white/[0.06]">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>
          Security
        </router-link>
        <button type="button" @click="openEditModal"
          class="inline-flex items-center gap-2 rounded-lg bg-[#14341F] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1C4A2B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:bg-amber-400 dark:text-[#0D2818] dark:hover:bg-amber-300">
          <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
          Edit profile
        </button>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center py-16" role="status" aria-label="Loading">
      <div class="h-8 w-8 animate-spin rounded-full border-4 border-[#E7E3D6] border-t-[#14341F] dark:border-white/10 dark:border-t-amber-400" />
    </div>

    <div v-else class="overflow-hidden rounded-2xl border border-[#E7E3D6] bg-white shadow-sm dark:border-white/10 dark:bg-[#0D2818]">
      <div class="relative h-24 bg-[#14341F]">
        <div class="absolute inset-0 opacity-[0.08]" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 18px 18px" />
        <div class="absolute -right-10 -top-16 h-44 w-44 rounded-full bg-amber-400/20 blur-3xl" />
      </div>

      <div class="px-6 pb-6">
        <div class="-mt-12 flex flex-col gap-4 sm:flex-row sm:items-end">
          <div class="group relative shrink-0">
            <div class="h-24 w-24 overflow-hidden rounded-full border-4 border-white bg-[#F6F4EE] shadow-md dark:border-[#0D2818] dark:bg-white/10">
              <img :src="userAvatar" alt="Your profile photo" class="h-full w-full object-cover" @error="handleImageError" />
            </div>
            <label for="avatar-upload" title="Change photo"
              class="absolute bottom-0 right-0 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border-2 border-white bg-amber-400 text-[#14341F] shadow-sm transition hover:bg-amber-300 focus-within:ring-2 focus-within:ring-amber-500 dark:border-[#0D2818]">
              <svg v-if="!uploading" class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
              <svg v-else class="h-3.5 w-3.5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" /></svg>
              <span class="sr-only">Change profile photo</span>
            </label>
            <input id="avatar-upload" type="file" accept="image/*" class="sr-only" :disabled="uploading" @change="handleAvatarUpload" />
          </div>

          <div class="pb-1">
            <h2 class="text-xl font-semibold text-[#14341F] dark:text-white">{{ user?.name || 'N/A' }}</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ user?.email || 'N/A' }}</p>
          </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-2">
          <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium capitalize text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" />{{ user?.role || 'User' }}
          </span>
          <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium capitalize" :class="statusBadgeClass">
            <span class="h-1.5 w-1.5 rounded-full" :class="statusDotClass" />{{ user?.status || 'Active' }}
          </span>
        </div>

        <div v-if="uploadError" role="alert" class="mt-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-600 dark:bg-red-400/10 dark:text-red-300">{{ uploadError }}</div>

        <div class="mt-8">
          <h3 class="mb-4 text-sm font-semibold text-[#14341F] dark:text-white">Personal information</h3>
          <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <InfoField label="Full name" :value="user?.name" />
            <InfoField label="Email address" :value="user?.email" locked />
            <InfoField label="Phone number" :value="user?.phone" />
            <InfoField label="Country" :value="user?.country" />
            <InfoField label="Postal code" :value="user?.postal_code" />
            <InfoField label="Account type" :value="user?.role" locked class-value="capitalize" />
            <InfoField label="Address" :value="user?.address" class="sm:col-span-2" />
            <InfoField v-if="user?.bio" label="Bio" :value="user?.bio" class="sm:col-span-2" />
            <InfoField label="Member since" :value="formatDate(user?.created_at)" locked />
          </div>
          <p class="mt-4 flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Fields with a lock icon are managed by our team and can't be edited here.
          </p>
        </div>
      </div>
    </div>

    <FormModal :isOpen="showEditModal" title="Edit profile" subtitle="Update your personal information" :loading="savingProfile"
      save-label="Save changes" @close="showEditModal = false" @save="submitProfile">
      <template #fields>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
          <div>
            <label for="ep-name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Full name</label>
            <input id="ep-name" v-model="editForm.name" type="text" autocomplete="name" :class="inputClass" />
          </div>
          <div>
            <label for="ep-email" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Email <span class="text-xs text-slate-400">(read-only)</span></label>
            <input id="ep-email" :value="user?.email" type="email" disabled class="w-full cursor-not-allowed rounded-lg border border-[#DEDACB] bg-[#F6F4EE] px-3 py-2.5 text-sm text-slate-500 dark:border-white/10 dark:bg-white/[0.03] dark:text-slate-400" />
          </div>
          <div>
            <label for="ep-phone" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Phone</label>
            <input id="ep-phone" v-model="editForm.phone" type="tel" autocomplete="tel" :class="inputClass" />
          </div>
          <div>
            <label for="ep-bio" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Bio</label>
            <input id="ep-bio" v-model="editForm.bio" type="text" :class="inputClass" />
          </div>
          <div class="md:col-span-2">
            <label for="ep-address" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">Address</label>
            <textarea id="ep-address" v-model="editForm.address" rows="2" autocomplete="street-address" :class="inputClass" />
          </div>
        </div>
      </template>
    </FormModal>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, defineComponent, h } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useUserProfileStore } from '@/stores/userProfileStore'
import { useToast } from '@/composables/useToast'
import FormModal from '@/components/common/FormModal.vue'

const InfoField = defineComponent({
  props: { label: String, value: [String, Number], locked: Boolean, classValue: String },
  setup(props) {
    return () =>
      h('div', { class: 'flex flex-col rounded-lg border border-[#EFEBDF] bg-[#F6F4EE] p-3 dark:border-white/10 dark:bg-white/[0.03]' }, [
        h('span', { class: 'flex items-center gap-1 text-xs font-medium text-slate-500 dark:text-slate-400' }, [
          props.label,
          props.locked
            ? h('svg', { class: 'h-3 w-3', fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'aria-label': 'Locked' }, [
                h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z' }),
              ])
            : null,
        ]),
        h('span', { class: `mt-0.5 break-words font-medium text-[#14341F] dark:text-white ${props.classValue || ''}` }, props.value || 'N/A'),
      ])
  },
})

const authStore = useAuthStore()
const profileStore = useUserProfileStore()
const toast = useToast()

const loading = ref(false)
const uploading = ref(false)
const uploadError = ref('')
const savingProfile = ref(false)
const showEditModal = ref(false)

const user = computed<any>(() => authStore.user)
const editForm = ref({ name: '', phone: '', bio: '', address: '' })

const inputClass =
  'w-full rounded-lg border border-[#DEDACB] bg-white px-3 py-2.5 text-sm text-[#15201A] outline-none transition focus:border-[#14341F] focus:ring-4 focus:ring-[#14341F]/10 dark:border-white/10 dark:bg-white/[0.04] dark:text-white dark:focus:border-amber-400 dark:focus:ring-amber-400/15'

const approved = computed(() => ['approved', 'verified'].includes(String(user.value?.status || '').toLowerCase()))
const statusBadgeClass = computed(() => (approved.value ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400' : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400'))
const statusDotClass = computed(() => (approved.value ? 'bg-emerald-500' : 'bg-amber-500'))

const userAvatar = computed(() => {
  const a = user.value?.avatar
  if (!a) return '/images/user/owner.jpg'
  return a.startsWith('avatars/') ? `${import.meta.env.VITE_BASE_URL || ''}/storage/${a}` : a
})

const handleImageError = (e: Event) => {
  const img = e.target as HTMLImageElement
  if (!img.src.includes('owner.jpg')) img.src = '/images/user/owner.jpg'
}

const formatDate = (date?: string) => {
  if (!date) return 'N/A'
  const d = new Date(date)
  return isNaN(d.getTime()) ? 'N/A' : d.toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' })
}

const handleAvatarUpload = async (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  if (file.size > 5 * 1024 * 1024) {
    uploadError.value = 'Choose a photo smaller than 5 MB.'
    toast.warning(uploadError.value)
    input.value = ''
    return
  }
  uploading.value = true
  uploadError.value = ''
  try {
    await authStore.updateAvatar(file)
    toast.success('Photo updated')
    await authStore.fetchUser()
  } catch (error: any) {
    uploadError.value = error.response?.data?.message || 'The photo could not be uploaded. Try a different image.'
    toast.error(uploadError.value)
  } finally {
    uploading.value = false
    input.value = ''
  }
}

const openEditModal = () => {
  editForm.value = {
    name: user.value?.name || '',
    phone: user.value?.phone || '',
    bio: user.value?.bio || '',
    address: user.value?.address || '',
  }
  showEditModal.value = true
}

const submitProfile = async () => {
  savingProfile.value = true
  try {
    await profileStore.updateProfile(editForm.value)
    await authStore.fetchUser()
    toast.success('Profile saved')
    showEditModal.value = false
  } catch (error: any) {
    toast.error(error.response?.data?.message || profileStore.error || 'Your profile could not be saved. Please try again.')
  } finally {
    savingProfile.value = false
  }
}

onMounted(async () => {
  loading.value = true
  try { await authStore.fetchUser() } finally { loading.value = false }
})
</script>
