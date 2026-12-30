<template>
  <section id="gallery" class="section section-paper">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Gallery</span>
        <h2>{{ sectionTitle || 'Moments from the field' }}</h2>
        <p>{{ sectionSubtitle || 'Photos from farms and communities across Gilgit-Baltistan.' }}</p>
      </div>

      <div v-if="store.categories?.length" class="filters" role="group" aria-label="Filter gallery">
        <button type="button" class="pill" :class="{ active: active === null }" :aria-pressed="active === null"
          @click="filter(null)">All</button>
        <button v-for="cat in store.categories" :key="cat" type="button" class="pill"
          :class="{ active: active === cat }" :aria-pressed="active === cat" @click="filter(cat)">{{ cat }}</button>
      </div>

      <p v-if="store.loading" class="empty-state">Loading gallery…</p>
      <p v-else-if="!store.items.length" class="empty-state">No photos have been added yet.</p>

      <div v-else class="masonry">
        <figure v-for="(item, i) in store.items" :key="item.id" class="tile">
          <button type="button" class="tile-btn" :aria-label="`Open ${item.title}`" @click="openBox(i)">
            <img v-if="item.image_url" :src="item.image_url" :alt="item.title" loading="lazy" />
            <div v-else class="no-img">No image</div>
            <span class="tile-caption">
              <strong>{{ item.title }}</strong>
              <span v-if="item.description">{{ item.description }}</span>
            </span>
          </button>
        </figure>
      </div>
    </div>

    <transition name="fade">
      <div v-if="box !== null" class="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer"
        @click.self="closeBox">
        <button type="button" class="lb-close" aria-label="Close" @click="closeBox">&times;</button>
        <button type="button" class="lb-nav prev" aria-label="Previous image" @click="step(-1)">‹</button>
        <figure class="lb-fig">
          <img :src="current?.image_url" :alt="current?.title" />
          <figcaption>
            <strong>{{ current?.title }}</strong>
            <span v-if="current?.description">{{ current.description }}</span>
          </figcaption>
        </figure>
        <button type="button" class="lb-nav next" aria-label="Next image" @click="step(1)">›</button>
      </div>
    </transition>
  </section>
</template>

<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { usePublicGalleryStore } from '@/stores/publicGalleryStore'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = usePublicGalleryStore()
const active = ref<string | null>(null)
const box = ref<number | null>(null)

const current = computed(() => (box.value === null ? null : (store.items[box.value] as any)))

function filter(cat: string | null) {
  active.value = cat
  store.fetch(cat ?? undefined)
}
function openBox(i: number) { if ((store.items[i] as any).image_url) box.value = i }
function closeBox() { box.value = null }
function step(d: number) {
  if (box.value === null) return
  const n = store.items.length
  let next = box.value
  for (let k = 0; k < n; k++) {
    next = (next + d + n) % n
    if ((store.items[next] as any).image_url) break
  }
  box.value = next
}
function onKey(e: KeyboardEvent) {
  if (box.value === null) return
  if (e.key === 'Escape') closeBox()
  if (e.key === 'ArrowRight') step(1)
  if (e.key === 'ArrowLeft') step(-1)
}

watch(box, (v) => { document.body.style.overflow = v === null ? '' : 'hidden' })
onMounted(() => { store.fetch(); window.addEventListener('keydown', onKey) })
onBeforeUnmount(() => { window.removeEventListener('keydown', onKey); document.body.style.overflow = '' })
</script>

<style scoped>
.filters {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 10px;
  margin-bottom: 36px;
}

.pill {
  padding: 10px 20px;
  border-radius: 999px;
  cursor: pointer;
  font: 600 13.5px var(--font-body);
  background: #fff;
  color: var(--ink-soft);
  border: 1px solid var(--line);
  transition: all .2s;
}

.pill:hover {
  border-color: var(--leaf);
  color: var(--forest-700);
}

.pill.active {
  background: var(--forest-800);
  border-color: var(--forest-800);
  color: #fff;
}

.pill:focus-visible {
  outline: 3px solid var(--wheat);
  outline-offset: 2px;
}

.masonry {
  columns: 4 240px;
  column-gap: 18px;
}

.tile {
  break-inside: avoid;
  margin: 0 0 18px;
}

.tile-btn {
  position: relative;
  display: block;
  width: 100%;
  padding: 0;
  border: 0;
  cursor: zoom-in;
  border-radius: 16px;
  overflow: hidden;
  background: var(--forest-800);
  text-align: left;
}

.tile-btn img {
  width: 100%;
  height: auto;
  display: block;
  transition: transform .6s ease;
}

.tile-btn:hover img {
  transform: scale(1.05);
}

.tile-btn:focus-visible {
  outline: 3px solid var(--wheat);
  outline-offset: 3px;
}

.no-img {
  height: 180px;
  display: grid;
  place-items: center;
  color: rgba(255, 255, 255, .4);
  font-size: 13px;
}

.tile-btn .tile-caption {
  position: absolute;
  inset: auto 0 0 0;
  padding: 40px 16px 14px;
  display: flex;
  flex-direction: column;
  gap: 2px;
  background: linear-gradient(0deg, rgba(7, 23, 14, .88), transparent);
  color: #fff;
  opacity: 0;
  transform: translateY(8px);
  transition: opacity .25s, transform .25s;
}

.tile-btn:hover .tile-caption,
.tile-btn:focus-visible .tile-caption {
  opacity: 1;
  transform: none;
}

.tile-btn .tile-caption strong {
  font-size: 14px;
}

.tile-btn .tile-caption span {
  font-size: 12px;
  opacity: .85;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

@media (hover: none) {
  .tile-btn .tile-caption {
    opacity: 1;
    transform: none;
  }
}

.lightbox {
  position: fixed;
  inset: 0;
  z-index: 200;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  padding: 24px;
  background: rgba(4, 12, 7, .94);
}

.lb-fig {
  margin: 0;
  max-width: min(1100px, 100%);
  text-align: center;
  color: #fff;
}

.lb-fig img {
  max-height: 78vh;
  max-width: 100%;
  width: auto;
  margin: 0 auto;
  border-radius: 12px;
}

.lb-fig figcaption {
  margin-top: 14px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.lb-fig figcaption span {
  font-size: 14px;
  color: rgba(255, 255, 255, .72);
}

.lb-close,
.lb-nav {
  position: absolute;
  display: grid;
  place-items: center;
  width: 46px;
  height: 46px;
  border-radius: 50%;
  border: 1px solid rgba(255, 255, 255, .3);
  background: rgba(255, 255, 255, .08);
  color: #fff;
  font-size: 26px;
  cursor: pointer;
  transition: background .2s, color .2s;
}

.lb-close {
  top: 18px;
  right: 18px;
}

.lb-nav {
  top: 50%;
  transform: translateY(-50%);
}

.lb-nav.prev {
  left: 18px;
}

.lb-nav.next {
  right: 18px;
}

.lb-close:hover,
.lb-nav:hover {
  background: var(--wheat);
  color: var(--forest-950);
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity .2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

@media (max-width: 640px) {
  .masonry {
    columns: 2 140px;
    column-gap: 12px;
  }

  .tile {
    margin-bottom: 12px;
  }

  .lb-nav {
    top: auto;
    bottom: 18px;
    transform: none;
  }

  .lb-nav.prev {
    left: calc(50% - 56px);
  }

  .lb-nav.next {
    right: calc(50% - 56px);
  }
}
</style>
