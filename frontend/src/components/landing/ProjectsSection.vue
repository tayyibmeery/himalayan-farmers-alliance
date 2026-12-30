<template>
  <section id="projects" class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Our projects</span>
        <h2>{{ sectionTitle || 'Field-tested initiatives that make a difference' }}</h2>
        <p>{{ sectionSubtitle || 'Work across agriculture, forestry, livestock and aquaculture in the Himalayan region.' }}</p>
      </div>

      <div v-if="store.sectors?.length" class="filters" role="group" aria-label="Filter projects by sector">
        <button type="button" class="pill" :class="{ active: active === null }" :aria-pressed="active === null" @click="filter(null)">All</button>
        <button v-for="s in store.sectors" :key="s" type="button" class="pill" :class="{ active: active === s }"
          :aria-pressed="active === s" @click="filter(s)">{{ s }}</button>
      </div>

      <div v-if="store.loading" class="grid">
        <div v-for="n in 3" :key="n" class="card skeleton"><div class="sk-img"></div><div class="sk-line"></div><div class="sk-line short"></div></div>
      </div>
      <p v-else-if="!store.items.length" class="empty-state">No projects published yet. Check back soon.</p>

      <div v-else class="grid">
        <article v-for="p in store.items" :key="p.id" class="card project">
          <router-link :to="`/projects/${p.slug}`" class="thumb" :aria-label="p.title" tabindex="-1">
            <img v-if="p.image_url" :src="p.image_url" :alt="p.title" loading="lazy" />
            <div v-else class="thumb-fallback">{{ p.sector || 'Project' }}</div>
          </router-link>
          <div class="body">
            <div class="meta">
              <span v-if="p.sector" class="chip">{{ p.sector }}</span>
              <span v-if="p.status_label" class="chip chip-wheat">{{ p.status_label }}</span>
            </div>
            <h3><router-link :to="`/projects/${p.slug}`">{{ p.title }}</router-link></h3>
            <p class="excerpt">{{ p.excerpt }}</p>
            <div class="foot">
              <span v-if="p.location" class="loc">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" /><circle cx="12" cy="10" r="3" /></svg>
                {{ p.location }}
              </span>
              <router-link :to="`/projects/${p.slug}`" class="more">View project <span aria-hidden="true">→</span></router-link>
            </div>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { usePublicProjectStore } from '@/stores/publicProjectStore'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = usePublicProjectStore()
const active = ref<string | null>(null)

function filter(s: string | null) {
  active.value = s
  store.fetch(s ?? undefined)
}
onMounted(() => store.fetch())
</script>

<style scoped>
.filters { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-bottom: 36px; }
.pill { padding: 10px 20px; border-radius: 999px; cursor: pointer; font: 600 13.5px var(--font-body); background: #fff; color: var(--ink-soft); border: 1px solid var(--line); transition: all .2s; }
.pill:hover { border-color: var(--leaf); color: var(--forest-700); }
.pill.active { background: var(--forest-800); border-color: var(--forest-800); color: #fff; }
.pill:focus-visible { outline: 3px solid var(--wheat); outline-offset: 2px; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 330px), 1fr)); gap: 26px; }
.project { overflow: hidden; display: flex; flex-direction: column; }
.thumb { display: block; aspect-ratio: 16 / 10; overflow: hidden; background: var(--forest-800); }
.thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
.project:hover .thumb img { transform: scale(1.05); }
.thumb-fallback { height: 100%; display: grid; place-items: center; color: var(--wheat); font: 600 20px var(--font-display); background: linear-gradient(135deg, var(--forest-800), var(--forest-700)); }
.body { padding: 24px 26px 26px; display: flex; flex-direction: column; flex: 1; }
.meta { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
.body h3 { font-size: 20px; margin-bottom: 10px; color: var(--forest-900); }
.body h3 a:hover { color: var(--leaf); }
.excerpt { font-size: 14.5px; margin-bottom: 20px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.foot { margin-top: auto; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-top: 16px; border-top: 1px solid var(--line); }
.loc { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--ink-soft); min-width: 0; }
.more { margin-left: auto; font-size: 14px; font-weight: 600; color: var(--forest-700); white-space: nowrap; }
.more span { display: inline-block; transition: transform .2s; }
.more:hover { color: var(--wheat-dark); } .more:hover span { transform: translateX(4px); }
.skeleton { padding-bottom: 24px; overflow: hidden; animation: pulse 1.4s ease-in-out infinite; }
.sk-img { aspect-ratio: 16 / 10; background: #ece8da; margin-bottom: 20px; }
.sk-line { height: 14px; margin: 0 26px 12px; border-radius: 6px; background: #ece8da; }
.sk-line.short { width: 50%; }
@keyframes pulse { 50% { opacity: .55; } }
@media (prefers-reduced-motion: reduce) { .skeleton { animation: none; } .thumb img, .more span { transition: none; } }
</style>
