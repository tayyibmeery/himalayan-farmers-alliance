<template>
  <Teleport to="body">
    <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100" leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
      <div v-if="isOpen" role="dialog" aria-modal="true" aria-labelledby="comments-modal-title"
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-[#04100a]/60 p-4 backdrop-blur-sm" @click.self="close">
        <div class="relative flex max-h-[80vh] w-full max-w-lg flex-col rounded-2xl bg-white shadow-2xl dark:bg-[#14341F]">
          <div class="flex items-center justify-between border-b border-[#E7E3D6] px-6 py-4 dark:border-white/10">
            <h3 id="comments-modal-title" class="flex items-center gap-2 text-lg font-semibold text-[#14341F] dark:text-white">
              <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
              Comments
              <span class="text-sm font-normal text-slate-400">({{ commentCount }})</span>
            </h3>
            <button ref="closeBtn" type="button" aria-label="Close" @click="close"
              class="rounded-md p-1.5 text-slate-400 transition hover:bg-[#F6F4EE] hover:text-[#14341F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:hover:bg-white/10 dark:hover:text-white">
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>

          <div class="flex-1 space-y-3 overflow-y-auto p-6">
            <p v-if="!comments.length" class="py-8 text-center text-sm text-slate-400">There are no comments yet.</p>
            <div v-for="(comment, index) in comments" :key="index"
              class="flex items-start gap-3 rounded-xl border border-[#EFEBDF] bg-[#F6F4EE] p-3 dark:border-white/10 dark:bg-white/[0.04]">
              <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[#14341F] text-sm font-semibold text-amber-300">
                {{ comment.charAt(0).toUpperCase() }}
              </div>
              <div class="min-w-0 flex-1">
                <p class="whitespace-pre-wrap break-words text-sm text-slate-700 dark:text-slate-200">{{ comment }}</p>
                <span class="mt-1 block text-xs text-slate-400">Comment #{{ index + 1 }}</span>
              </div>
            </div>
          </div>

          <div class="border-t border-[#E7E3D6] px-6 py-4 dark:border-white/10">
            <button type="button" @click="close"
              class="w-full rounded-lg bg-[#F1EEE4] px-4 py-2.5 text-sm font-medium text-[#14341F] transition hover:bg-[#E7E3D6] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:bg-white/10 dark:text-white dark:hover:bg-white/20">
              Close
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { computed, nextTick, onUnmounted, ref, watch } from 'vue'

const props = defineProps<{ isOpen: boolean; comments: string | string[] | null }>()
const emit = defineEmits<{ (e: 'close'): void }>()

const closeBtn = ref<HTMLButtonElement | null>(null)

const comments = computed<string[]>(() => {
  if (!props.comments) return []
  if (Array.isArray(props.comments)) return props.comments.filter((c) => c && c.trim())
  return props.comments.split(/\n+/).map((c) => c.trim()).filter(Boolean)
})
const commentCount = computed(() => comments.value.length)

const close = () => emit('close')
const handleKeydown = (e: KeyboardEvent) => { if (e.key === 'Escape' && props.isOpen) close() }

watch(() => props.isOpen, async (open) => {
  if (open) {
    document.addEventListener('keydown', handleKeydown)
    document.body.style.overflow = 'hidden'
    await nextTick()
    closeBtn.value?.focus()
  } else {
    document.removeEventListener('keydown', handleKeydown)
    document.body.style.overflow = ''
  }
}, { immediate: true })

onUnmounted(() => { document.removeEventListener('keydown', handleKeydown); document.body.style.overflow = '' })
</script>
