<template>
  <Modal :isOpen="isOpen" :size="size" @close="close">
    <template #body>
      <div class="relative flex w-full flex-col rounded-2xl bg-white dark:bg-[#14341F]" style="max-height: calc(100vh - 2rem)">
        <header class="flex flex-shrink-0 items-start justify-between gap-4 border-b border-[#EFEBDF] px-5 py-4 dark:border-white/10 lg:px-6">
          <div class="min-w-0">
            <h4 class="truncate text-base font-semibold tracking-tight text-[#14341F] dark:text-white">{{ title }}</h4>
            <p v-if="subtitle" class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ subtitle }}</p>
          </div>
          <button type="button" @click="close" aria-label="Close"
            class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-[#F6F4EE] text-slate-500 transition hover:bg-[#EDEAE0] hover:text-[#14341F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:bg-white/[0.06] dark:text-slate-400 dark:hover:bg-white/10 dark:hover:text-white">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>
        </header>

        <div class="custom-scrollbar min-h-0 flex-1 overflow-y-auto px-5 py-4 lg:px-6">
          <div v-if="$slots.top"><slot name="top" /></div>
          <form :id="formId" class="flex flex-col" @submit.prevent="handleSave"><slot name="fields" /></form>
        </div>

        <footer class="flex-shrink-0 border-t border-[#EFEBDF] px-5 py-3 dark:border-white/10 lg:px-6">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0 text-sm text-slate-500 dark:text-slate-400"><slot name="footer-start" /></div>
            <div class="flex flex-col gap-2.5 sm:flex-row">
              <button type="button" @click="close"
                class="flex w-full justify-center rounded-lg border border-[#DEDACB] bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-[#F6F4EE] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:border-white/10 dark:bg-transparent dark:text-slate-300 dark:hover:bg-white/[0.06] sm:w-auto">
                {{ cancelLabel }}
              </button>
              <button type="submit" :form="formId" :disabled="loading"
                class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#14341F] px-6 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1C4A2B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 disabled:cursor-not-allowed disabled:opacity-60 dark:bg-amber-400 dark:text-[#0D2818] dark:hover:bg-amber-300 sm:w-auto">
                <svg v-if="loading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" /><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" /></svg>
                {{ loading ? 'Saving…' : saveLabel }}
              </button>
            </div>
          </div>
        </footer>
      </div>
    </template>
  </Modal>
</template>

<script setup lang="ts">
import Modal from '@/components/Modal.vue'

withDefaults(
  defineProps<{
    isOpen: boolean
    title: string
    subtitle?: string
    saveLabel?: string
    cancelLabel?: string
    loading?: boolean
    size?: 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full'
  }>(),
  { saveLabel: 'Save', cancelLabel: 'Cancel', loading: false, size: 'full' }
)

const emit = defineEmits<{ (e: 'close'): void; (e: 'save'): void }>()

// Unique per instance so the footer button always submits ITS form
const formId = `form-modal-${Math.random().toString(36).slice(2, 9)}`
const close = () => emit('close')
const handleSave = () => emit('save')
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background-color: #dedacb; border-radius: 3px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #cfc9b4; }
:global(.dark) .custom-scrollbar::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.12); }
</style>
