<template>
  <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <!-- Change password -->
    <section class="rounded-2xl border border-[#E7E3D6] bg-white p-6 shadow-sm dark:border-white/10 dark:bg-[#14341F]">
      <h3 class="mb-1 flex items-center gap-2 text-lg font-semibold text-[#14341F] dark:text-white">
        <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>
        Change password
      </h3>
      <p class="mb-5 text-sm text-slate-500 dark:text-slate-400">Update your password to keep your account secure.</p>

      <form class="space-y-4" @submit.prevent="updatePassword">
        <div v-for="f in fields" :key="f.key">
          <label :for="`us-${f.key}`" class="mb-1 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ f.label }}</label>
          <input :id="`us-${f.key}`" v-model="passwordForm[f.key]" type="password" :placeholder="f.placeholder" :autocomplete="f.autocomplete" required :class="inputClass" />
        </div>
        <div v-if="passwordError" role="alert" class="rounded-lg bg-red-50 p-2.5 text-sm text-red-600 dark:bg-red-400/10 dark:text-red-300">{{ passwordError }}</div>
        <div v-if="passwordSuccess" role="status" class="rounded-lg bg-emerald-50 p-2.5 text-sm text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-300">{{ passwordSuccess }}</div>
        <button type="submit" :disabled="submitting"
          class="w-full rounded-lg bg-[#14341F] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1C4A2B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 disabled:cursor-not-allowed disabled:opacity-60 dark:bg-amber-400 dark:text-[#0D2818] dark:hover:bg-amber-300">
          {{ submitting ? 'Updating…' : 'Update password' }}
        </button>
      </form>
    </section>

    <!-- Account actions -->
    <section class="rounded-2xl border border-[#E7E3D6] bg-white p-6 shadow-sm dark:border-white/10 dark:bg-[#14341F]">
      <h3 class="mb-1 flex items-center gap-2 text-lg font-semibold text-[#14341F] dark:text-white">
        <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /></svg>
        Account actions
      </h3>
      <p class="mb-5 text-sm text-slate-500 dark:text-slate-400">Manage your account and data.</p>

      <div class="space-y-3">
        <button type="button" @click="exportData"
          class="group flex w-full items-center justify-between rounded-lg border border-[#DEDACB] px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-[#F6F4EE] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:border-white/10 dark:text-slate-300 dark:hover:bg-white/[0.05]">
          <span class="flex items-center gap-2">
            <svg class="h-5 w-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            Export my data
          </span>
          <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>

        <button type="button" @click="deleteAccount"
          class="group flex w-full items-center justify-between rounded-lg border border-red-200 px-4 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500/70 dark:border-red-400/30 dark:text-red-300 dark:hover:bg-red-400/10">
          <span class="flex items-center gap-2">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
            Delete account
          </span>
          <svg class="h-4 w-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>
      </div>
    </section>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useToast } from '@/composables/useToast'

const authStore = useAuthStore()
const toast = useToast()

type Key = 'current_password' | 'new_password' | 'new_password_confirmation'
const fields: { key: Key; label: string; placeholder: string; autocomplete: string }[] = [
  { key: 'current_password', label: 'Current password', placeholder: 'Enter current password', autocomplete: 'current-password' },
  { key: 'new_password', label: 'New password', placeholder: 'At least 8 characters', autocomplete: 'new-password' },
  { key: 'new_password_confirmation', label: 'Confirm new password', placeholder: 'Confirm new password', autocomplete: 'new-password' },
]
const inputClass =
  'w-full rounded-lg border border-[#DEDACB] bg-white px-4 py-2.5 text-sm text-[#15201A] placeholder:text-slate-400 outline-none transition focus:border-[#14341F] focus:ring-4 focus:ring-[#14341F]/10 dark:border-white/10 dark:bg-white/[0.04] dark:text-white dark:focus:border-amber-400 dark:focus:ring-amber-400/15'

const submitting = ref(false)
const passwordForm = ref<Record<Key, string>>({ current_password: '', new_password: '', new_password_confirmation: '' })
const passwordError = ref('')
const passwordSuccess = ref('')

const updatePassword = async () => {
  passwordError.value = ''
  passwordSuccess.value = ''

  if (passwordForm.value.new_password !== passwordForm.value.new_password_confirmation) {
    passwordError.value = 'The new passwords do not match.'
    toast.warning(passwordError.value)
    return
  }
  if (passwordForm.value.new_password.length < 8) {
    passwordError.value = 'Use at least 8 characters for the new password.'
    toast.warning(passwordError.value)
    return
  }

  submitting.value = true
  try {
    await authStore.changePassword(passwordForm.value.current_password, passwordForm.value.new_password, passwordForm.value.new_password_confirmation)
    passwordSuccess.value = 'Password updated.'
    toast.success(passwordSuccess.value)
    passwordForm.value = { current_password: '', new_password: '', new_password_confirmation: '' }
  } catch (error: any) {
    passwordError.value = error.response?.data?.message || 'The password could not be updated. Check your current password and try again.'
    toast.error(passwordError.value)
  } finally {
    submitting.value = false
  }
}

const exportData = () => toast.info('Data export is coming soon.')

const deleteAccount = () => {
  if (confirm('Delete your account? This cannot be undone.')) {
    toast.warning('Account deletion is coming soon. Contact support to delete your account now.')
  }
}
</script>
