<template>
  <div class="sw-widget">
    <transition name="tip">
      <div v-if="showTooltip" class="wa-tip" role="status">
        <button class="wa-tip-close" type="button" aria-label="Close" @click.stop="dismissTooltip">&times;</button>
        <div class="wa-tip-head">
          <span class="wa-avatar"><svg viewBox="0 0 448 512" width="18" height="18" fill="#fff"><path :d="waPath" /></svg></span>
          <div><strong>{{ brandName }}</strong><span class="wa-status"><i></i> Online now</span></div>
        </div>
        <p>Hi there! Questions about our programs, produce or partnerships? Chat with us on WhatsApp.</p>
      </div>
    </transition>

    <div class="sw-column">
      <a v-for="item in items" :key="item.id" :href="item.href"
        :target="item.platform === 'whatsapp' ? '_self' : '_blank'"
        :rel="item.platform === 'whatsapp' ? undefined : 'noopener noreferrer'" class="sw-btn"
        :class="{ visible: isMounted, [`sw-${item.platform}`]: true }" :style="{ background: item.color }"
        :aria-label="item.label || item.platform" :title="item.label || item.platform"
        @mouseenter="onHover(item)" @mouseleave="onLeave" @click="onClick(item)">
        <span class="sw-ring"></span>
        <i :class="item.icon"></i>
      </a>
    </div>
  </div>
</template>

<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref, computed } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import api from '@/services/api'

const landingStore = useLandingStore()
const brandName = computed(() => (landingStore.getPublicFooter as any)?.title || 'Himalayan Farmers Alliance')

const waPath = 'M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z'

const items = ref<any[]>([])
const isMounted = ref(false)
const showTooltip = ref(false)
let timer: ReturnType<typeof setTimeout> | null = null

function onHover(item: any) {
  if (item.platform !== 'whatsapp') return
  showTooltip.value = true
  if (timer) clearTimeout(timer)
}
function onLeave() { showTooltip.value = false }
function dismissTooltip() { showTooltip.value = false; if (timer) clearTimeout(timer) }
function onClick(item: any) {
  const w = window as any
  if (item.platform === 'whatsapp' && typeof w.fbq === 'function') {
    w.fbq('track', 'Contact', { content_name: 'WhatsApp Chat', content_category: 'Customer Support' })
  }
}

async function loadIcons() {
  try {
    const res = await api.get('/public/social-links')
    items.value = res.data?.data || []
  } catch (e) {
    console.error('Failed to load social links:', e)
  }
}

onMounted(async () => {
  // Layout already loads landing data; only the icons are needed here.
  await loadIcons()
  isMounted.value = true
  timer = setTimeout(() => {
    showTooltip.value = true
    timer = setTimeout(() => (showTooltip.value = false), 6000)
  }, 2500)
})
onBeforeUnmount(() => { if (timer) clearTimeout(timer) })
</script>

<style scoped>
.sw-widget { position: fixed; right: 24px; bottom: 24px; z-index: 90; display: flex; flex-direction: column; align-items: flex-end; gap: 14px; }
.sw-column { display: flex; flex-direction: column; gap: 10px; align-items: center; }
.sw-btn { position: relative; width: 52px; height: 52px; border-radius: 50%; display: grid; place-items: center; color: #fff; font-size: 22px; text-decoration: none; box-shadow: 0 10px 22px rgba(0, 0, 0, .3); transform: scale(.4); opacity: 0; transition: transform .45s cubic-bezier(.34, 1.56, .64, 1), opacity .3s ease; }
.sw-btn.visible { transform: scale(1); opacity: 1; }
.sw-btn.visible:hover { transform: scale(1.1); }
.sw-btn:focus-visible { outline: 3px solid var(--wheat, #d9a441); outline-offset: 3px; }
.sw-ring { position: absolute; inset: 0; border-radius: 50%; border: 2px solid rgba(255, 255, 255, .3); animation: ripple 2.4s ease-out infinite; pointer-events: none; }
@keyframes ripple { from { transform: scale(1); opacity: .55; } to { transform: scale(1.6); opacity: 0; } }
.wa-tip { position: relative; width: 264px; background: #fff; border-radius: 16px; padding: 16px; box-shadow: 0 16px 40px rgba(0, 0, 0, .2); }
.wa-tip::after { content: ""; position: absolute; bottom: -7px; right: 24px; width: 14px; height: 14px; background: #fff; transform: rotate(45deg); }
.wa-tip-close { position: absolute; top: 6px; right: 8px; width: 28px; height: 28px; border: 0; background: transparent; font-size: 20px; line-height: 1; color: #6b7280; cursor: pointer; }
.wa-tip-head { display: flex; gap: 10px; align-items: center; margin-bottom: 8px; padding-right: 16px; }
.wa-avatar { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; flex-shrink: 0; background: linear-gradient(145deg, #25d366, #128c7e); }
.wa-tip-head strong { display: block; font-size: 13.5px; color: #111827; }
.wa-status { display: flex; align-items: center; gap: 5px; font-size: 11.5px; color: #6b7280; }
.wa-status i { width: 7px; height: 7px; border-radius: 50%; background: #22c55e; }
.wa-tip p { font-size: 13px; line-height: 1.55; color: #4b5563; margin: 0; }
.tip-enter-active, .tip-leave-active { transition: opacity .25s ease, transform .25s ease; }
.tip-enter-from, .tip-leave-to { opacity: 0; transform: translateY(8px) scale(.96); }
@media (max-width: 640px) { .sw-widget { right: 14px; bottom: 14px; } .sw-btn { width: 44px; height: 44px; font-size: 18px; } .wa-tip { display: none; } }
@media (prefers-reduced-motion: reduce) { .sw-ring { animation: none; } .sw-btn { transition: opacity .2s; } }
</style>
