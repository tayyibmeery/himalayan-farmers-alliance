<template>
  <section id="services-section" class="section section-sage">
    <span id="services" class="alias" aria-hidden="true"></span>
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">What we do</span>
        <h2>{{ sectionTitle || 'Support for every stage of the farming journey' }}</h2>
        <p>{{ sectionSubtitle || 'From preparing the soil to reaching the market, we work alongside farmers at each step.' }}</p>
      </div>

      <div v-if="services.length" class="grid">
        <article v-for="(s, i) in services" :key="s.id" class="card service" :class="{ open: isOpen(s.id) }">
          <div class="icon">
            <img v-if="s.image" :src="resolveImageUrl(s.image)" :alt="s.title" loading="lazy" @error="onImgError" />
            <i v-else :class="icons[i % icons.length]" aria-hidden="true"></i>
          </div>

          <h3>{{ s.title }}</h3>
          <p class="summary">{{ s.content || s.meta?.description || 'Service description' }}</p>

          <button type="button" class="toggle" :aria-expanded="isOpen(s.id)" :aria-controls="`svc-${s.id}`" @click="toggle(s.id)">
            {{ isOpen(s.id) ? 'Show less' : 'Learn more' }}
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
          </button>

          <div :id="`svc-${s.id}`" class="detail">
            <div class="detail-inner">
              <p>{{ detail(s) }}</p>
              <ul v-if="highlights(s).length">
                <li v-for="(h, hi) in highlights(s)" :key="hi">{{ h }}</li>
              </ul>
            </div>
          </div>
        </article>
      </div>
      <p v-else class="empty-state">Our services will be listed here soon.</p>
    </div>
  </section>
</template>

<script setup>
import { computed, reactive } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import { resolveImageUrl } from '@/composables/useImageUrl'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = useLandingStore()
const services = computed(() => store.getServices || [])
const icons = ['fas fa-seedling', 'fas fa-tractor', 'fas fa-leaf', 'fas fa-tree', 'fas fa-fish', 'fas fa-hand-holding-heart']

const openIds = reactive(new Set())
const isOpen = (id) => openIds.has(id)
const toggle = (id) => (openIds.has(id) ? openIds.delete(id) : openIds.add(id))
const onImgError = (e) => { e.target.style.display = 'none' }

const detail = (s) =>
  s.meta?.details || s.meta?.long_description || s.meta?.description ||
  "Our team supports this step end to end. Get in touch and we'll explain how it works for your farm or community."
const highlights = (s) => {
  const list = s.meta?.highlights || s.meta?.features
  return Array.isArray(list) ? list : []
}
</script>

<style scoped>
.section { position: relative; }
.alias { position: absolute; top: -88px; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr)); gap: 24px; align-items: start; }
.service { padding: 30px; display: flex; flex-direction: column; }
.service.open:hover { transform: none; }
.icon { width: 58px; height: 58px; border-radius: 16px; overflow: hidden; display: grid; place-items: center; margin-bottom: 22px; background: var(--sage); color: var(--forest-700); font-size: 22px; transition: background .25s, color .25s; }
.icon img { width: 100%; height: 100%; object-fit: cover; }
.service:hover .icon { background: var(--forest-800); color: var(--wheat); }
.service h3 { font-size: 21px; margin-bottom: 10px; color: var(--forest-900); }
.summary { font-size: 14.5px; margin-bottom: 20px; }
.toggle { align-self: flex-start; display: inline-flex; align-items: center; gap: 7px; cursor: pointer; background: none; border: 0; padding: 4px 0; font: 600 13.5px var(--font-body); color: var(--forest-700); }
.toggle svg { transition: transform .25s; }
.service.open .toggle svg { transform: rotate(180deg); }
.toggle:hover { color: var(--wheat-dark); }
.toggle:focus-visible { outline: 2px solid var(--leaf); outline-offset: 4px; border-radius: 4px; }
.detail { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .35s ease; }
.service.open .detail { grid-template-rows: 1fr; }
.detail-inner { overflow: hidden; }
.detail-inner p { margin-top: 18px; padding-top: 18px; border-top: 1px dashed var(--line); font-size: 14px; }
.detail-inner ul { list-style: none; margin: 12px 0 0; padding: 0; display: grid; gap: 8px; }
.detail-inner li { position: relative; padding-left: 20px; font-size: 13.5px; color: var(--forest-900); }
.detail-inner li::before { content: ""; position: absolute; left: 0; top: 7px; width: 7px; height: 7px; border-radius: 50%; background: var(--leaf); }
@media (max-width: 560px) { .service { padding: 24px; } }
@media (prefers-reduced-motion: reduce) { .detail, .toggle svg { transition: none; } }
</style>
