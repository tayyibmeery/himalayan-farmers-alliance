<template>
  <section id="about-section" class="section section-paper">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">About us</span>
        <h2>{{ sectionTitle || 'Rooted in the mountains, working for the people who farm them.' }}</h2>
        <p v-if="sectionSubtitle">{{ sectionSubtitle }}</p>
      </div>

      <div v-for="(item, index) in aboutItems" :key="item.id || index" class="row" :class="{ flip: index % 2 === 1 }">
        <div class="media">
          <img v-if="item.image" :src="resolveImageUrl(item.image)" :alt="item.title" loading="lazy" />
          <div v-else class="placeholder" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="56" height="56" fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20 9 9l4 7 3-4 5 8Z" /></svg>
          </div>
          <span v-if="item.meta?.badge" class="badge">{{ item.meta.badge }}</span>
        </div>

        <div class="content">
          <span class="eyebrow">{{ item.subtitle || 'Our story' }}</span>
          <h3>{{ item.title || 'Empowering farmers across the Himalayan region' }}</h3>
          <p class="text">
            {{ item.content || 'We bring training, quality inputs and fair market access to smallholder farmers, so mountain communities can grow food and income sustainably for generations.' }}
          </p>

          <div class="features">
            <div v-for="f in getFeatures(item)" :key="f.title" class="feature">
              <h4>{{ f.title }}</h4>
              <p>{{ f.description }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import { resolveImageUrl } from '@/composables/useImageUrl'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = useLandingStore()
const aboutItems = computed(() => store.getAboutAll || [])

const getFeatures = (item) =>
  Array.isArray(item?.features) && item.features.length
    ? item.features
    : [
      { title: 'Farmer-first programs', description: 'Designed with growers, not just for them.' },
      { title: 'Climate-smart practices', description: 'Methods suited to high-altitude conditions.' },
      { title: 'Fair market access', description: 'Direct links between producers and buyers.' },
      { title: 'Community ownership', description: 'Local leadership at every step.' },
    ]
</script>

<style scoped>
.row { display: grid; grid-template-columns: .95fr 1.05fr; gap: clamp(32px, 6vw, 72px); align-items: center; margin-bottom: clamp(56px, 8vw, 96px); }
.row:last-child { margin-bottom: 0; }
.row.flip { grid-template-columns: 1.05fr .95fr; }
.row.flip .media { order: 2; }
.media { position: relative; aspect-ratio: 4 / 5; border-radius: 24px; overflow: hidden; background: var(--forest-800); box-shadow: var(--shadow-md); }
.media img { width: 100%; height: 100%; object-fit: cover; transition: transform .8s ease; }
.media:hover img { transform: scale(1.04); }
.placeholder { width: 100%; height: 100%; display: grid; place-items: center; color: rgba(255, 255, 255, .35); }
.badge { position: absolute; left: 18px; bottom: 18px; padding: 10px 16px; border-radius: 999px; background: rgba(255, 253, 248, .95); color: var(--forest-900); font-size: 13px; font-weight: 600; }
.content h3 { font-size: clamp(26px, 3.4vw, 38px); margin: 12px 0 18px; }
.text { font-size: 16.5px; max-width: 62ch; }
.features { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; margin: 32px 0 0; }
.feature { padding-left: 16px; border-left: 3px solid var(--leaf); }
.feature h4 { font-family: var(--font-body); font-size: 15.5px; font-weight: 600; margin-bottom: 4px; }
.feature p { font-size: 14px; line-height: 1.55; }
@media (max-width: 900px) { .row, .row.flip { grid-template-columns: 1fr; } .row.flip .media { order: 0; } .media { aspect-ratio: 16 / 11; } }
@media (max-width: 560px) { .features { grid-template-columns: 1fr; gap: 16px; } }
@media (prefers-reduced-motion: reduce) { .media img { transition: none; } }
</style>
