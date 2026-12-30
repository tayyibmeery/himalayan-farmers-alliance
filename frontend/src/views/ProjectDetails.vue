<template>
  <PublicLayout>
    <div class="page">
      <div v-if="store.loading" class="container state" role="status">Loading project…</div>

      <div v-else-if="!store.current" class="container state">
        <h1>Project not found</h1>
        <p>This project may have been moved or unpublished.</p>
        <router-link to="/" class="btn btn-outline">Back to home</router-link>
      </div>

      <template v-else>
        <header class="hero" :style="heroStyle">
          <div class="shade"></div>
          <div class="container hero-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
              <router-link to="/">Home</router-link><span aria-hidden="true">/</span>
              <router-link to="/#projects">Projects</router-link>
            </nav>
            <div class="chips">
              <span v-if="p.sector" class="chip">{{ p.sector }}</span>
              <span v-if="p.status_label" class="chip chip-wheat">{{ p.status_label }}</span>
            </div>
            <h1>{{ p.title }}</h1>
            <p v-if="p.excerpt" class="lead">{{ p.excerpt }}</p>
          </div>
        </header>

        <!-- Quick facts strip -->
        <div v-if="facts.length" class="strip">
          <div class="container strip-inner">
            <div v-for="f in facts" :key="f.label" class="fact"><small>{{ f.label }}</small><strong>{{ f.value }}</strong></div>
          </div>
        </div>

        <div class="container layout">
          <article class="main">
            <div class="prose" v-html="html"></div>

            <section v-if="p.highlights?.length" class="block">
              <h2>Highlights</h2>
              <ul class="ticks"><li v-for="(h, i) in p.highlights" :key="i">{{ h }}</li></ul>
            </section>

            <section v-if="p.outcomes?.length" class="block">
              <h2>Outcomes</h2>
              <ul class="ticks wheat"><li v-for="(o, i) in p.outcomes" :key="i">{{ o }}</li></ul>
            </section>

            <section v-if="p.gallery_urls?.length" class="block">
              <h2>Gallery</h2>
              <div class="gallery">
                <button v-for="(g, i) in p.gallery_urls" :key="i" type="button" class="g-item" :aria-label="`View image ${i + 1}`" @click="lightbox = i">
                  <img :src="g" :alt="`${p.title} — image ${i + 1}`" loading="lazy" />
                </button>
              </div>
            </section>
          </article>

          <aside class="side">
            <div class="facts">
              <h3>Project facts</h3>
              <dl>
                <div v-if="p.location"><dt>Location</dt><dd>{{ p.location }}</dd></div>
                <div v-if="p.duration"><dt>Duration</dt><dd>{{ p.duration }}</dd></div>
                <div v-if="p.client"><dt>Client</dt><dd>{{ p.client }}</dd></div>
                <div v-if="p.partners"><dt>Partners</dt><dd>{{ p.partners }}</dd></div>
                <div v-if="p.sector"><dt>Sector</dt><dd>{{ p.sector }}</dd></div>
              </dl>
              <router-link to="/#contact-section" class="btn btn-primary">Partner with us</router-link>
            </div>
          </aside>
        </div>

        <section v-if="store.related?.length" class="related">
          <div class="container">
            <h2>Related projects</h2>
            <div class="rel-grid">
              <router-link v-for="r in store.related" :key="r.id" :to="`/projects/${r.slug}`" class="card rel">
                <span v-if="r.sector" class="chip">{{ r.sector }}</span>
                <h3>{{ r.title }}</h3>
                <p>{{ r.excerpt }}</p>
                <span class="more">View project <span aria-hidden="true">→</span></span>
              </router-link>
            </div>
          </div>
        </section>
      </template>
    </div>

    <ImageModal v-if="p.gallery_urls?.length" :isOpen="lightbox !== null" :imageUrl="p.gallery_urls[lightbox ?? 0]"
      :images="p.gallery_urls" :currentIndex="lightbox ?? 0" @close="lightbox = null"
      @next="lightbox = Math.min((lightbox ?? 0) + 1, p.gallery_urls.length - 1)"
      @prev="lightbox = Math.max((lightbox ?? 0) - 1, 0)" />
  </PublicLayout>
</template>

<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { usePublicProjectStore } from '@/stores/publicProjectStore'
import PublicLayout from '@/components/layout/PublicLayout.vue'
import ImageModal from '@/components/common/ImageModal.vue'
import { renderMarkdown } from '@/composables/useMarkdown'
import '@/assets/public.css'

const store = usePublicProjectStore()
const route = useRoute()
const p = computed<any>(() => store.current || {})
const html = computed(() => renderMarkdown(p.value.content))
const lightbox = ref<number | null>(null)

const heroStyle = computed(() =>
  p.value.image_url
    ? { backgroundImage: `url(${p.value.image_url})` }
    : { backgroundImage: 'linear-gradient(135deg, #07170e, #1b5337)' }
)

const facts = computed(() =>
  [
    { label: 'Location', value: p.value.location },
    { label: 'Duration', value: p.value.duration },
    { label: 'Client', value: p.value.client },
    { label: 'Partners', value: p.value.partners },
  ].filter((f) => f.value)
)

function load() {
  store.fetchOne(String(route.params.slug))
  window.scrollTo({ top: 0 })
}

onMounted(load)
watch(() => route.params.slug, load)
watch(() => p.value.title, (t) => { if (t) document.title = `${t} | Himalayan Farmers Alliance` })
</script>

<style scoped>
.page { background: var(--cream); min-height: 60vh; }
.state { padding: 120px 0; text-align: center; display: grid; gap: 14px; justify-items: center; color: var(--ink-soft); }
.state h1 { font-size: 34px; color: var(--forest-900); }
.hero { position: relative; display: flex; align-items: flex-end; min-height: clamp(380px, 56vh, 540px); background-size: cover; background-position: center; color: #fff; }
.shade { position: absolute; inset: 0; background: linear-gradient(0deg, rgba(7, 23, 14, .95) 0%, rgba(7, 23, 14, .55) 60%, rgba(7, 23, 14, .35) 100%); }
.hero-inner { position: relative; padding-top: 64px; padding-bottom: clamp(32px, 5vw, 56px); max-width: 1200px; }
.crumbs { display: flex; gap: 10px; align-items: center; margin-bottom: 20px; font-size: 14px; color: rgba(255, 255, 255, .75); }
.crumbs a:hover { color: var(--wheat); }
.chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.hero h1 { font-size: clamp(32px, 5.2vw, 56px); color: #fff; max-width: 860px; }
.lead { margin-top: 16px; max-width: 700px; font-size: clamp(16px, 1.8vw, 19px); color: rgba(255, 255, 255, .85); }
.strip { background: var(--forest-900); border-bottom: 3px solid var(--wheat); }
.strip-inner { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 20px; padding-top: 22px; padding-bottom: 22px; }
.fact small { display: block; font-size: 13px; color: var(--wheat); margin-bottom: 3px; }
.fact strong { color: #fff; font-size: 15.5px; font-weight: 600; }
.layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: clamp(28px, 5vw, 56px); padding-top: clamp(40px, 6vw, 72px); padding-bottom: clamp(48px, 7vw, 88px); align-items: start; }
.main { background: #fff; border: 1px solid var(--line); border-radius: 24px; padding: clamp(24px, 4vw, 48px); box-shadow: var(--shadow-sm); }
.prose { font-size: 17px; line-height: 1.8; max-width: 72ch; }
.prose :deep(p) { margin: 0 0 20px; color: var(--ink-soft); }
.prose :deep(h2), .prose :deep(h3), .prose :deep(h4) { margin: 36px 0 14px; color: var(--forest-900); line-height: 1.25; }
.prose :deep(h2) { font-size: 28px; } .prose :deep(h3) { font-size: 22px; } .prose :deep(h4) { font-size: 18px; }
.prose :deep(ul), .prose :deep(ol) { margin: 0 0 20px; padding-left: 24px; color: var(--ink-soft); }
.prose :deep(li) { margin-bottom: 8px; }
.prose :deep(strong) { color: var(--forest-900); }
.prose :deep(a) { color: var(--forest-700); text-decoration: underline; text-underline-offset: 3px; }
.prose :deep(blockquote) { margin: 24px 0; padding: 6px 0 6px 22px; border-left: 4px solid var(--wheat); font-family: var(--font-display); font-size: 20px; color: var(--forest-900); }
.block { margin-top: 40px; padding-top: 32px; border-top: 1px solid var(--line); }
.block h2 { font-size: 26px; color: var(--forest-900); margin-bottom: 18px; }
.ticks { list-style: none; display: grid; gap: 12px; margin: 0; padding: 0; }
.ticks li { position: relative; padding-left: 34px; line-height: 1.6; color: var(--ink-soft); }
.ticks li::before { content: "✓"; position: absolute; left: 0; top: 1px; width: 22px; height: 22px; display: grid; place-items: center; border-radius: 50%; font-size: 12px; font-weight: 700; color: var(--forest-700); background: var(--sage); }
.ticks.wheat li::before { color: #7a5410; background: #f6e8c6; }
.gallery { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 200px), 1fr)); gap: 12px; }
.g-item { padding: 0; border: 0; border-radius: 14px; overflow: hidden; cursor: zoom-in; background: var(--forest-800); }
.g-item img { width: 100%; height: 170px; object-fit: cover; display: block; transition: transform .3s ease; }
.g-item:hover img { transform: scale(1.04); }
.g-item:focus-visible { outline: 3px solid var(--wheat); outline-offset: 3px; }
.side { position: sticky; top: 110px; }
.facts { background: var(--forest-900); color: #fff; border-radius: 24px; padding: 28px; box-shadow: var(--shadow-md); }
.facts h3 { font-size: 20px; color: #fff; margin-bottom: 20px; }
.facts dl { margin: 0 0 24px; display: grid; gap: 16px; }
.facts dl div { padding-bottom: 14px; border-bottom: 1px solid rgba(255, 255, 255, .12); }
.facts dt { font-size: 13px; font-weight: 600; color: var(--wheat); margin-bottom: 4px; }
.facts dd { margin: 0; font-size: 15px; color: rgba(255, 255, 255, .92); }
.facts .btn { width: 100%; }
.related { background: var(--sage); padding: clamp(48px, 7vw, 80px) 0; }
.related h2 { font-size: clamp(26px, 3.5vw, 34px); color: var(--forest-900); margin-bottom: 28px; }
.rel-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 22px; }
.rel { display: flex; flex-direction: column; gap: 10px; padding: 24px; }
.rel .chip { align-self: flex-start; }
.rel h3 { font-size: 19px; color: var(--forest-900); }
.rel p { font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.more { margin-top: auto; padding-top: 6px; font-size: 14px; font-weight: 600; color: var(--forest-700); }
.rel:hover .more { color: var(--wheat-dark); }
@media (max-width: 960px) { .layout { grid-template-columns: 1fr; } .side { position: static; order: -1; } }
@media (prefers-reduced-motion: reduce) { .g-item img { transition: none; } }
</style>
