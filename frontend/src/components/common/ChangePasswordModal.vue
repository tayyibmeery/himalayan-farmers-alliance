<template>
  <Modal :isOpen="isOpen" @close="close" size="md">
    <template #body>
      <div class="relative w-full max-w-md overflow-y-auto rounded-3xl bg-white p-6 dark:bg-[#14341F]">
        <button type="button" aria-label="Close" @click="close"
          class="absolute right-4 top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-[#F6F4EE] text-slate-500 transition hover:bg-[#EDEAE0] hover:text-[#14341F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:bg-white/[0.06] dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white">
          <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>

        <div class="px-2 pr-10">
          <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#F1EEE4] text-[#14341F] dark:bg-white/10 dark:text-amber-300">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>
          </div>
          <h4 class="mb-1 text-xl font-semibold text-[#14341F] dark:text-white">Change password</h4>
          <p class="mb-6 text-sm text-slate-500 dark:text-slate-400">Choose a strong password you don't use on other sites.</p>
        </div>

        <form class="flex flex-col" @submit.prevent="submit">
          <div class="space-y-4 px-2">
            <div v-for="f in fields" :key="f.key">
              <label :for="`cp-${f.key}`" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ f.label }}</label>
              <input :id="`cp-${f.key}`" v-model="form[f.key]" type="password" :placeholder="f.placeholder" :autocomplete="f.autocomplete" required :class="inputClass" />
            </div>
          </div>

          <div v-if="error" role="alert" class="mx-2 mt-4 flex items-start gap-2 rounded-lg bg-red-50 p-3 text-sm text-red-600 dark:bg-red-400/10 dark:text-red-300">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            {{ error }}
          </div>
          <div v-if="success" role="status" class="mx-2 mt-4 flex items-start gap-2 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-300">
            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            {{ success }}
          </div>

          <div class="mt-6 flex items-center gap-3 px-2 lg:justify-end">
            <button type="button" @click="close"
              class="flex w-full justify-center rounded-lg border border-[#DEDACB] bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-[#F6F4EE] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:border-white/10 dark:bg-transparent dark:text-slate-300 dark:hover:bg-white/[0.06] sm:w-auto">
              Cancel
            </button>
            <button type="submit" :disabled="loading"
              class="flex w-full justify-center rounded-lg bg-[#14341F] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1C4A2B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 disabled:cursor-not-allowed disabled:opacity-60 dark:bg-amber-400 dark:text-[#0D2818] dark:hover:bg-amber-300 sm:w-auto">
              {{ loading ? 'Updating…' : 'Update password' }}
            </button>
          </div>
        </form>
      </div>
    </template>
  </Modal>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import Modal from '@/components/Modal.vue'
import { useAuthStore } from '@/stores/authStore'
import { useToast } from '@/composables/useToast'

defineProps<{ isOpen: boolean }>()
const emit = defineEmits(['close'])

const authStore = useAuthStore()
const toast = useToast()
const loading = ref(false)
const error = ref('')
const success = ref('')

type Key = 'current_password' | 'new_password' | 'new_password_confirmation'
const fields: { key: Key; label: string; placeholder: string; autocomplete: string }[] = [
  { key: 'current_password', label: 'Current password', placeholder: 'Enter current password', autocomplete: 'current-password' },
  { key: 'new_password', label: 'New password', placeholder: 'At least 8 characters', autocomplete: 'new-password' },
  { key: 'new_password_confirmation', label: 'Confirm new password', placeholder: 'Confirm new password', autocomplete: 'new-password' },
]
const form = reactive<Record<Key, string>>({ current_password: '', new_password: '', new_password_confirmation: '' })

const inputClass =
  'h-11 w-full rounded-lg border border-[#DEDACB] bg-white px-4 text-sm text-[#15201A] placeholder:text-slate-400 outline-none transition focus:border-[#14341F] focus:ring-4 focus:ring-[#14341F]/10 dark:border-white/10 dark:bg-white/[0.04] dark:text-white dark:focus:border-amber-400 dark:focus:ring-amber-400/15'

const close = () => {
  form.current_password = ''
  form.new_password = ''
  form.new_password_confirmation = ''
  error.value = ''
  success.value = ''
  emit('close')
}

const submit = async () => {
  error.value = ''
  success.value = ''

  if (form.new_password !== form.new_password_confirmation) {
    error.value = 'The new passwords do not match.'
    toast.warning(error.value)
    return
  }
  if (form.new_password.length < 8) {
    error.value = 'Use at least 8 characters for the new password.'
    toast.warning(error.value)
    return
  }

  loading.value = true
  try {
    await authStore.changePassword(form.current_password, form.new_password, form.new_password_confirmation)
    success.value = 'Password updated.'
    toast.success(success.value)
    setTimeout(close, 1200)
  } catch (err: any) {
    error.value = err.response?.data?.message || 'The password could not be updated. Check your current password and try again.'
    toast.error(error.value)
  } finally {
    loading.value = false
  }
}
</script>
