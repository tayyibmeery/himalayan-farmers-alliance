<template>
  <section id="why-us-section" class="section section-dark wu">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Why choose us</span>
        <h2>{{ sectionTitle || 'Built on trust, experience and the land itself' }}</h2>
        <p>
          {{ sectionSubtitle || 'A transparent, community-led approach that keeps farmers at the center of every decision.' }}
        </p>
      </div>

      <div v-for="(item, index) in items" :key="item.id || index" class="row" :class="{ flip: index % 2 === 1 }">
        <div class="media">
          <img v-if="item.image" :src="resolveImageUrl(item.image)" :alt="item.title || 'Why choose us'"
            loading="lazy" />
          <div v-else class="placeholder" aria-hidden="true">
            <img src="/images/logo/logo.png" alt="" />
          </div>
        </div>

        <div class="content">
          <span class="eyebrow">{{ item.subtitle || 'Our difference' }}</span>
          <h3>{{ item.title || 'Farming knowledge you can rely on' }}</h3>
          <p class="text">
            {{ item.content || 'Our programs are shaped by farmers in the field and backed by agronomists who understand mountain conditions.' }}
          </p>

          <ul class="cards">
            <li v-for="(f, n) in getFeatures(item)" :key="n">
              <span class="icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path :d="icons[f.icon] || icons.check" />
                </svg>
              </span>
              <div>
                <h4>{{ f.title }}</h4>
                <p v-if="f.description">{{ f.description }}</p>
              </div>
            </li>
          </ul>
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
const items = computed(() => store.getWhyUsAll || store.sections?.whyus || [])

const icons = {
  mountain: 'M3 20 9 8l4 7 3-4 5 9Z',
  shield: 'M12 3 4 6v6c0 5 3.500 8 8 9 4.500-1 8-4 8-9V6Z M8.500 12l2.500 2.500 4.500-5',
  globe: 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18',
  handshake: 'M2 8l4-2 6 2 6-2 4 2v7l-4 1-5 4-7-5-4-1Z M12 8l-4 4 2 2 4-3 4 5',
  check: 'M5 12.500 10 17l9-10',
}

// A feature may be plain text, an object, or an object saved as text
function toFeature(f) {
  if (typeof f !== 'string') return f
  try {
    const parsed = JSON.parse(f)
    if (parsed && typeof parsed === 'object') return parsed
  } catch {
    // ordinary text
  }
  return { title: f }
}

const getFeatures = (item) =>
  (Array.isArray(item?.features) && item.features.length
    ? item.features
    : [
      'Practical training delivered in the farmers’ own communities',
      'Quality seeds, inputs and tools sourced responsibly',
      'Direct linkages to fair-price markets',
      'Sustainable practices that protect soil and water',
    ]
  ).map(toFeature)
</script>

<style scoped>
.wu {
  background: linear-gradient(160deg, #0f3d26, #082418);
  scroll-margin-top: 77px;
}

.row {
  display: grid;
  grid-template-columns: .9fr 1.1fr;
  gap: clamp(32px, 5vw, 64px);
  align-items: start;
  margin-bottom: clamp(56px, 8vw, 90px);
}

.row:last-child {
  margin-bottom: 0;
}

.row.flip {
  grid-template-columns: 1.1fr .9fr;
}

.row.flip .media {
  order: 2;
}

.media {
  position: sticky;
  top: 100px;
  aspect-ratio: 4 / 5;
  overflow: hidden;
  border-radius: 90px 24px;
  background: linear-gradient(160deg, #2f8f2a, #0c3323);
  box-shadow: 0 30px 60px -30px rgba(0, 0, 0, .7);
}

.media>img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.placeholder {
  height: 100%;
  display: grid;
  place-items: center;
}

.placeholder img {
  width: 180px;
  max-width: 60%;
  padding: 24px;
  border-radius: 20px;
  background: rgba(255, 255, 255, .95);
}

.content h3 {
  margin: 12px 0 16px;
  color: #fff;
  font-size: clamp(26px, 3.4vw, 38px);
  line-height: 1.2;
}

.text {
  max-width: 62ch;
  margin-bottom: 28px;
  color: rgba(255, 255, 255, .82);
  font-size: 16.5px;
  line-height: 1.8;
}

.cards {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin: 0;
  padding: 0;
  list-style: none;
}

.cards li {
  padding: 22px;
  border: 1px solid rgba(255, 255, 255, .14);
  border-radius: 18px;
  background: rgba(255, 255, 255, .06);
  transition: transform .2s, background .2s, border-color .2s;
}

.cards li:hover {
  transform: translateY(-4px);
  background: rgba(255, 255, 255, .1);
  border-color: #8fcf22;
}

.icon {
  display: grid;
  place-items: center;
  width: 46px;
  height: 46px;
  margin-bottom: 14px;
  border-radius: 16px 4px;
  background: linear-gradient(135deg, #8fcf22, #2f8f2a);
  color: #fff;
}

.cards h4 {
  margin: 0 0 6px;
  color: #fff;
  font-size: 16.5px;
  line-height: 1.35;
}

.cards p {
  margin: 0;
  color: rgba(255, 255, 255, .72);
  font-size: 14px;
  line-height: 1.65;
}

@media (max-width: 900px) {

  .row,
  .row.flip {
    grid-template-columns: 1fr;
  }

  .row.flip .media {
    order: 0;
  }

  .media {
    position: relative;
    top: 0;
    aspect-ratio: 16 / 11;
  }
}

@media (max-width: 560px) {
  .cards {
    grid-template-columns: 1fr;
  }
}

@media (prefers-reduced-motion: reduce) {
  .cards li {
    transition: none;
  }
}
</style>
