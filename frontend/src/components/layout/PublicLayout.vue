<template>
  <div class="hfa">
    <a href="#main-content" class="skip">Skip to content</a>
    <NavbarSection />

    <main id="main-content" :class="{ 'is-home': isHome }">
      <slot />
    </main>

    <FooterSection />

    <!-- Back to top (bottom left, so it never overlaps the WhatsApp button) -->
    <button type="button" class="to-top" :class="{ visible: showTop }" aria-label="Back to top" @click="scrollToTop">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m18 15-6-6-6 6" />
      </svg>
    </button>

    <!-- WhatsApp widget -->
    <div class="wa-widget">
      <transition name="tip">
        <div v-if="showTooltip" class="wa-tip" role="status">
          <button class="wa-tip-close" type="button" aria-label="Close" @click.stop="dismissTooltip">&times;</button>
          <div class="wa-tip-head">
            <span class="wa-avatar">
              <svg viewBox="0 0 448 512" width="18" height="18" fill="#fff">
                <path :d="waPath" />
              </svg>
            </span>
            <div>
              <strong>{{ brandName }}</strong>
              <span class="wa-status"><i></i> Online now</span>
            </div>
          </div>
          <p>Hi there! Questions about our programs, produce or partnerships? Chat with us on WhatsApp.</p>
        </div>
      </transition>

      <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer" class="wa-btn" :class="{ visible: isMounted }"
        aria-label="Chat on WhatsApp" @mouseenter="showTooltip = true" @mouseleave="showTooltip = false"
        @click="trackWhatsAppClick">
        <span class="wa-ring"></span>
        <svg viewBox="0 0 448 512" width="30" height="30" fill="#fff">
          <path :d="waPath" />
        </svg>
      </a>
    </div>
  </div>
</template>

<script setup>
import { onMounted, onBeforeUnmount, computed, ref } from 'vue'
import { useRoute } from 'vue-router'
import { useLandingStore } from '@/stores/landingStore'
import NavbarSection from '@/components/landing/NavbarSection.vue'
import FooterSection from '@/components/landing/FooterSection.vue'
import '@/assets/public.css'

const landingStore = useLandingStore()
const route = useRoute()

const footerData = computed(() => landingStore.getPublicFooter)
const brandName = computed(() => footerData.value?.title || 'Himalayan Farmers Alliance')
const isHome = computed(() => route.path === '/')

const waPath =
  'M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z'

const whatsappNumber = computed(() => footerData.value?.whatsapp_number || '923015579810')
const whatsappMessage = 'Hello Himalayan Farmers Alliance! I would like to learn more about your programs.'
const whatsappUrl = computed(() => {
  const number = String(whatsappNumber.value).replace(/[^0-9]/g, '')
  return `https://wa.me/${number}?text=${encodeURIComponent(whatsappMessage)}`
})

// Meta Pixel: WhatsApp click tracking
function trackWhatsAppClick() {
  if (typeof window.fbq === 'function') {
    window.fbq('track', 'Contact', {
      content_name: 'WhatsApp Chat',
      content_category: 'Customer Support',
    })
  }
}

const isMounted = ref(false)
const showTooltip = ref(false)
const showTop = ref(false)
let timer = null

const onScroll = () => { showTop.value = window.scrollY > 600 }
const scrollToTop = () => window.scrollTo({ top: 0, behavior: 'smooth' })

function dismissTooltip() {
  showTooltip.value = false
  if (timer) clearTimeout(timer)
}

onMounted(async () => {
  onScroll()
  window.addEventListener('scroll', onScroll, { passive: true })
  try {
    await Promise.all([landingStore.fetchSettings(), landingStore.fetchLandingData()])
  } catch (error) {
    console.error('Error fetching landing data:', error)
  }
  isMounted.value = true
  timer = setTimeout(() => {
    showTooltip.value = true
    timer = setTimeout(() => (showTooltip.value = false), 6000)
  }, 2500)
})

onBeforeUnmount(() => {
  window.removeEventListener('scroll', onScroll)
  if (timer) clearTimeout(timer)
})
</script>

<style scoped>
.skip {
  position: absolute;
  left: -9999px;
  top: 8px;
  z-index: 300;
  padding: 10px 16px;
  border-radius: 8px;
  background: var(--wheat);
  color: var(--forest-950);
  font-weight: 600;
}

.skip:focus {
  left: 12px;
}

/* Home page only: the navbar is see-through, so the hero slides up underneath it.
   76px / 64px = navbar height in NavbarSection.vue. Delete these two lines if you
   would rather keep the page below the navbar. */
main.is-home {
  margin-top: -76px;
}

@media (max-width: 480px) {
  main.is-home {
    margin-top: -64px;
  }
}

/* Back to top */
.to-top {
  position: fixed;
  left: 24px;
  bottom: 24px;
  z-index: 90;
  width: 46px;
  height: 46px;
  display: grid;
  place-items: center;
  border-radius: 50%;
  border: 1px solid rgba(255, 255, 255, .15);
  cursor: pointer;
  color: var(--wheat);
  background: var(--forest-900);
  box-shadow: 0 10px 24px -8px rgba(7, 23, 14, .5);
  opacity: 0;
  transform: translateY(14px);
  pointer-events: none;
  transition: opacity .25s, transform .25s, background .2s, color .2s;
}

.to-top.visible {
  opacity: 1;
  transform: none;
  pointer-events: auto;
}

.to-top:hover {
  background: var(--wheat);
  color: var(--forest-950);
}

.to-top:focus-visible {
  outline: 3px solid var(--wheat);
  outline-offset: 3px;
}

/* WhatsApp widget (unchanged from the old layout) */
.wa-widget {
  position: fixed;
  right: 24px;
  bottom: 24px;
  z-index: 90;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 14px;
}

.wa-btn {
  position: relative;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  background: linear-gradient(145deg, #25d366, #128c7e);
  box-shadow: 0 12px 26px rgba(18, 140, 126, .4);
  transform: scale(.4);
  opacity: 0;
  transition: transform .45s cubic-bezier(.34, 1.56, .64, 1), opacity .3s ease;
}

.wa-btn.visible {
  transform: scale(1);
  opacity: 1;
}

.wa-btn.visible:hover {
  transform: scale(1.08);
}

.wa-btn:focus-visible {
  outline: 3px solid var(--wheat);
  outline-offset: 3px;
}

.wa-ring {
  position: absolute;
  inset: 0;
  border-radius: 50%;
  border: 2px solid rgba(37, 211, 102, .55);
  animation: ripple 2.4s ease-out infinite;
  pointer-events: none;
}

@keyframes ripple {
  from {
    transform: scale(1);
    opacity: .6;
  }

  to {
    transform: scale(1.6);
    opacity: 0;
  }
}

.wa-tip {
  position: relative;
  width: 264px;
  background: #fff;
  border-radius: 16px;
  padding: 16px;
  box-shadow: 0 16px 40px rgba(0, 0, 0, .2);
}

.wa-tip::after {
  content: "";
  position: absolute;
  bottom: -7px;
  right: 24px;
  width: 14px;
  height: 14px;
  background: #fff;
  transform: rotate(45deg);
}

.wa-tip-close {
  position: absolute;
  top: 8px;
  right: 10px;
  border: 0;
  background: transparent;
  font-size: 20px;
  line-height: 1;
  color: #9ca3af;
  cursor: pointer;
}

.wa-tip-head {
  display: flex;
  gap: 10px;
  align-items: center;
  margin-bottom: 8px;
  padding-right: 16px;
}

.wa-avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  flex-shrink: 0;
  background: linear-gradient(145deg, #25d366, #128c7e);
}

.wa-tip-head strong {
  display: block;
  font-size: 13.5px;
  color: #111827;
}

.wa-status {
  display: flex;
  align-items: center;
  gap: 5px;
  font-size: 11px;
  color: #6b7280;
}

.wa-status i {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #22c55e;
}

.wa-tip p {
  font-size: 12.5px;
  line-height: 1.55;
  color: #4b5563;
}

.tip-enter-active,
.tip-leave-active {
  transition: opacity .25s ease, transform .25s ease;
}

.tip-enter-from,
.tip-leave-to {
  opacity: 0;
  transform: translateY(8px) scale(.96);
}

@media (max-width: 640px) {
  .wa-widget {
    right: 14px;
    bottom: 14px;
  }

  .wa-btn {
    width: 52px;
    height: 52px;
  }

  .wa-btn svg {
    width: 25px;
    height: 25px;
  }

  .wa-tip {
    display: none;
  }

  .to-top {
    left: 14px;
    bottom: 14px;
    width: 42px;
    height: 42px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .wa-ring {
    animation: none;
  }

  .to-top {
    transition: opacity .2s;
    transform: none;
  }
}
</style>
