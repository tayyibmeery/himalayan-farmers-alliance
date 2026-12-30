<template>
  <Teleport to="body">
    <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100" leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
      <div v-if="isOpen" role="dialog" aria-modal="true" aria-label="Image viewer"
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-[#04100a]/90 p-4 backdrop-blur-sm"
        @click.self="close">
        <div class="relative max-h-[90vh] max-w-[90vw]">
          <button ref="closeBtn" type="button" aria-label="Close" @click="close"
            class="absolute -top-12 right-0 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-amber-400 hover:text-[#14341F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>

          <img :src="imageUrl" alt="Full size image" class="max-h-[85vh] max-w-full rounded-xl object-contain shadow-2xl" />

          <button v-if="hasPrev" type="button" aria-label="Previous image" @click="prevImage"
            class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-3 text-white transition hover:bg-amber-400 hover:text-[#14341F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
          </button>
          <button v-if="hasNext" type="button" aria-label="Next image" @click="nextImage"
            class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-black/50 p-3 text-white transition hover:bg-amber-400 hover:text-[#14341F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-400">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
          </button>

          <div v-if="totalImages > 1" class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/55 px-3 py-1 text-sm text-white">
            {{ (currentIndex || 0) + 1 }} / {{ totalImages }}
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup lang="ts">
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue'

const props = defineProps<{ isOpen: boolean; imageUrl: string; images?: string[]; currentIndex?: number }>()
const emit = defineEmits<{ (e: 'close'): void; (e: 'next'): void; (e: 'prev'): void }>()

const closeBtn = ref<HTMLButtonElement | null>(null)
const totalImages = computed(() => props.images?.length || 0)
const hasPrev = computed(() => totalImages.value > 0 && (props.currentIndex || 0) > 0)
const hasNext = computed(() => totalImages.value > 0 && (props.currentIndex || 0) < totalImages.value - 1)

const close = () => emit('close')
const nextImage = () => hasNext.value && emit('next')
const prevImage = () => hasPrev.value && emit('prev')

function handleKeydown(e: KeyboardEvent) {
  if (!props.isOpen) return
  if (e.key === 'Escape') close()
  if (e.key === 'ArrowRight') nextImage()
  if (e.key === 'ArrowLeft') prevImage()
}

onMounted(() => document.addEventListener('keydown', handleKeydown))
onUnmounted(() => { document.removeEventListener('keydown', handleKeydown); document.body.style.overflow = '' })

watch(() => props.isOpen, async (open) => {
  document.body.style.overflow = open ? 'hidden' : ''
  if (open) { await nextTick(); closeBtn.value?.focus() }
})
</script>
