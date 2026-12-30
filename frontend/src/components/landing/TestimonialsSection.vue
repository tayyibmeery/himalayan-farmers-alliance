<template>
  <section id="testimonials-section" class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Voices from the field</span>
        <h2>{{ sectionTitle || 'What farmers and partners say' }}</h2>
        <p v-if="sectionSubtitle">{{ sectionSubtitle }}</p>
      </div>

      <div v-if="items.length" class="carousel" @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false">
        <div class="viewport">
          <div class="track" :style="{ transform: `translateX(-${index * (100 / perView)}%)` }">
            <div v-for="t in items" :key="t.id" class="slide" :style="{ flex: `0 0 ${100 / perView}%` }">
              <figure class="t-card">
                <span class="qmark" aria-hidden="true">“</span>
                <div class="stars" role="img" :aria-label="`${t.rating || 5} out of 5`">
                  <span v-for="n in 5" :key="n" :class="{ on: n <= (t.rating || 5) }">★</span>
                </div>
                <blockquote>{{ t.content || 'Wonderful work with our community.' }}</blockquote>
                <figcaption>
                  <div class="avatar">
                    <img v-if="t.image && !t.image.includes('/depot/')" :src="resolveImageUrl(t.image)" :alt="t.name || t.title" @error="onImgError" />
                    <span v-else>{{ getInitials(t.name || t.title) }}</span>
                  </div>
                  <div>
                    <strong>{{ t.name || t.title }}</strong>
                    <small>{{ t.name ? t.title : 'Community member' }}</small>
                  </div>
                </figcaption>
              </figure>
            </div>
          </div>
        </div>

        <div v-if="canScroll" class="nav">
          <button type="button" aria-label="Previous testimonials" @click="go(index <= 0 ? maxIndex : index - 1)">‹</button>
          <div class="dots">
            <button v-for="n in maxIndex + 1" :key="n" type="button" :class="{ active: n - 1 === index }" :aria-label="`Go to slide ${n}`" @click="go(n - 1)"></button>
          </div>
          <button type="button" aria-label="Next testimonials" @click="go(index >= maxIndex ? 0 : index + 1)">›</button>
        </div>
      </div>
      <p v-else class="empty-state">Stories from our community will appear here.</p>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import { resolveImageUrl, getInitials } from '@/composables/useImageUrl'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = useLandingStore()
const items = computed(() => store.getTestimonials || [])

const index = ref(0)
const perView = ref(3)
const paused = ref(false)
let timer = null
const reduceMotion = typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches

const maxIndex = computed(() => Math.max(0, items.value.length - perView.value))
const canScroll = computed(() => items.value.length > perView.value)

const measure = () => {
  const w = window.innerWidth
  const next = w < 700 ? 1 : w < 1020 ? 2 : 3
  if (next !== perView.value) { perView.value = next; index.value = 0 }
}
const go = (i) => { index.value = Math.min(Math.max(i, 0), maxIndex.value) }
const onImgError = (e) => { e.target.style.display = 'none' }
const start = () => {
  clearInterval(timer)
  if (reduceMotion) return
  timer = setInterval(() => {
    if (!paused.value && canScroll.value) index.value = index.value >= maxIndex.value ? 0 : index.value + 1
  }, 5500)
}

watch(items, () => { index.value = 0 })
onMounted(() => { measure(); window.addEventListener('resize', measure); start() })
onBeforeUnmount(() => { clearInterval(timer); window.removeEventListener('resize', measure) })
</script>

<style scoped>
.viewport { overflow: hidden; margin: 0 -14px; padding: 14px 0 22px; }
.track { display: flex; transition: transform .55s cubic-bezier(.4, 0, .2, 1); }
.slide { padding: 0 14px; }
.t-card { position: relative; margin: 0; height: 100%; display: flex; flex-direction: column; padding: 34px 30px 28px; background: #fff; border: 1px solid var(--line); border-radius: 20px; box-shadow: var(--shadow-sm); transition: box-shadow .25s, border-color .25s; }
.t-card:hover { box-shadow: var(--shadow-md); border-color: var(--wheat); }
.qmark { position: absolute; top: 10px; right: 24px; font: 700 84px/1 var(--font-display); color: var(--wheat); opacity: .2; }
.stars { display: flex; gap: 3px; margin-bottom: 16px; font-size: 15px; color: #e4dfcf; }
.stars .on { color: var(--wheat); }
blockquote { margin: 0 0 26px; flex: 1; font-size: 16px; line-height: 1.75; color: var(--ink); }
figcaption { display: flex; align-items: center; gap: 14px; padding-top: 20px; border-top: 1px solid var(--line); }
.avatar { width: 50px; height: 50px; border-radius: 50%; overflow: hidden; flex-shrink: 0; display: grid; place-items: center; background: linear-gradient(145deg, var(--forest-700), var(--forest-900)); color: var(--wheat); font: 600 15px var(--font-display); }
.avatar img { width: 100%; height: 100%; object-fit: cover; }
figcaption strong { display: block; font-size: 15px; color: var(--forest-900); }
figcaption small { font-size: 13px; color: var(--ink-soft); }
.nav { display: flex; align-items: center; justify-content: center; gap: 20px; margin-top: 8px; }
.nav > button { width: 44px; height: 44px; border-radius: 50%; cursor: pointer; font-size: 22px; line-height: 1; background: #fff; border: 1px solid var(--line); color: var(--forest-900); transition: all .2s; }
.nav > button:hover { background: var(--forest-900); border-color: var(--forest-900); color: var(--wheat); }
.nav button:focus-visible { outline: 3px solid var(--wheat); outline-offset: 2px; }
.dots { display: flex; gap: 8px; align-items: center; }
.dots button { width: 8px; height: 8px; padding: 0; border: 0; border-radius: 8px; background: #d8d3c0; cursor: pointer; transition: all .25s; }
.dots button.active { width: 28px; background: var(--wheat); }
@media (max-width: 640px) { .t-card { padding: 28px 22px 22px; } .viewport { margin: 0 -8px; } .slide { padding: 0 8px; } }
@media (prefers-reduced-motion: reduce) { .track { transition: none; } }
</style>
