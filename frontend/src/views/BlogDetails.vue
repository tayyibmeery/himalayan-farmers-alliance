<template>
  <PublicLayout>
    <div class="reading-bar" :style="{ width: progress + '%' }" aria-hidden="true"></div>

    <div class="page">
      <div v-if="store.loading" class="container state" role="status">Loading article…</div>

      <div v-else-if="!store.current" class="container state">
        <h1>Article not found</h1>
        <p>This article may have been moved or unpublished.</p>
        <router-link to="/" class="btn btn-outline">Back to home</router-link>
      </div>

      <template v-else>
        <header class="hero" :style="heroStyle">
          <div class="shade"></div>
          <div class="container hero-inner">
            <nav class="crumbs" aria-label="Breadcrumb">
              <router-link to="/">Home</router-link><span aria-hidden="true">/</span>
              <router-link to="/#blog">Blog</router-link>
            </nav>
            <h1>{{ post.title }}</h1>
            <p v-if="post.excerpt" class="lead">{{ post.excerpt }}</p>
            <div class="meta">
              <span v-if="post.author" class="who"><span class="av">{{ (post.author || '?').charAt(0).toUpperCase() }}</span>{{ post.author }}</span>
              <time v-if="post.published_at" :datetime="post.published_at">{{ formatDate(post.published_at) }}</time>
              <span>{{ minutes }} min read</span>
            </div>
          </div>
        </header>

        <div class="container layout">
          <article class="main" ref="articleEl">
            <div class="prose" v-html="html"></div>
            <ShareButtons :url="shareUrl" :title="post.title" :description="post.excerpt || ''" />
            <CommentSection :slug="post.slug" :comments="store.comments" />
          </article>

          <aside class="side">
            <div class="facts">
              <h3>About this article</h3>
              <dl>
                <div v-if="post.author"><dt>Author</dt><dd>{{ post.author }}</dd></div>
                <div v-if="post.published_at"><dt>Published</dt><dd>{{ formatDate(post.published_at) }}</dd></div>
                <div><dt>Reading time</dt><dd>{{ minutes }} min</dd></div>
                <div><dt>Comments</dt><dd>{{ store.comments.length }}</dd></div>
              </dl>
              <router-link to="/#contact-section" class="btn btn-primary">Get in touch</router-link>
            </div>
          </aside>
        </div>

        <section v-if="store.related.length" class="related">
          <div class="container">
            <h2>More articles</h2>
            <div class="rel-grid">
              <router-link v-for="r in store.related" :key="r.id" :to="`/blog/${r.slug}`" class="card rel">
                <div v-if="r.image_url" class="rel-img"><img :src="r.image_url" :alt="r.title" loading="lazy" /></div>
                <h3>{{ r.title }}</h3>
                <p>{{ r.excerpt }}</p>
                <span class="more">Read article <span aria-hidden="true">→</span></span>
              </router-link>
            </div>
          </div>
        </section>
      </template>
    </div>
  </PublicLayout>
</template>

<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { usePublicBlogStore } from '@/stores/publicBlogStore'
import PublicLayout from '@/components/layout/PublicLayout.vue'
import CommentSection from '@/components/blog/CommentSection.vue'
import ShareButtons from '@/components/blog/ShareButtons.vue'
import { renderMarkdown, readingTime } from '@/composables/useMarkdown'
import '@/assets/public.css'

const store = usePublicBlogStore()
const route = useRoute()
const post = computed<any>(() => store.current || {})
const html = computed(() => renderMarkdown(post.value.content))
const minutes = computed(() => readingTime(post.value.content))
const shareUrl = computed(() => (typeof window !== 'undefined' ? window.location.href : ''))
const articleEl = ref<HTMLElement | null>(null)
const progress = ref(0)

const heroStyle = computed(() =>
  post.value.image_url
    ? { backgroundImage: `url(${post.value.image_url})` }
    : { backgroundImage: 'linear-gradient(135deg, #07170e, #1b5337)' }
)

const formatDate = (date: string) => {
  const d = new Date(date)
  return isNaN(d.getTime()) ? '' : d.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' })
}

const onScroll = () => {
  const el = articleEl.value
  if (!el) { progress.value = 0; return }
  const rect = el.getBoundingClientRect()
  const total = rect.height - window.innerHeight * 0.6
  progress.value = Math.min(100, Math.max(0, (-rect.top / Math.max(total, 1)) * 100))
}

function load() {
  const slug = String(route.params.slug || '')
  if (slug) {
    store.fetchOne(slug)
    window.scrollTo({ top: 0 })
  }
}

onMounted(() => { load(); window.addEventListener('scroll', onScroll, { passive: true }) })
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll))
watch(() => route.params.slug, load)
watch(() => post.value.title, (t) => { if (t) document.title = `${t} | Himalayan Farmers Alliance` })
</script>

<style scoped>
.reading-bar { position: fixed; top: 0; left: 0; height: 3px; z-index: 300; background: var(--wheat); transition: width .1s linear; }
.page { background: var(--cream); min-height: 60vh; }
.state { padding: 120px 0; text-align: center; display: grid; gap: 14px; justify-items: center; color: var(--ink-soft); }
.state h1 { font-size: 34px; color: var(--forest-900); }
.hero { position: relative; display: flex; align-items: flex-end; min-height: clamp(340px, 50vh, 480px); background-size: cover; background-position: center; color: #fff; }
.shade { position: absolute; inset: 0; background: linear-gradient(0deg, rgba(7, 23, 14, .95) 0%, rgba(7, 23, 14, .6) 60%, rgba(7, 23, 14, .4) 100%); }
.hero-inner { position: relative; padding-top: 64px; padding-bottom: clamp(32px, 5vw, 56px); max-width: 1200px; }
.crumbs { display: flex; gap: 10px; align-items: center; margin-bottom: 22px; font-size: 14px; color: rgba(255, 255, 255, .75); }
.crumbs a:hover { color: var(--wheat); }
.hero h1 { font-size: clamp(30px, 4.8vw, 52px); color: #fff; max-width: 860px; line-height: 1.15; }
.lead { margin-top: 16px; max-width: 700px; font-size: clamp(15px, 1.6vw, 18px); color: rgba(255, 255, 255, .85); }
.meta { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 22px; margin-top: 22px; font-size: 14px; color: rgba(255, 255, 255, .8); }
.who { display: inline-flex; align-items: center; gap: 10px; color: #fff; font-weight: 600; }
.av { width: 32px; height: 32px; display: grid; place-items: center; border-radius: 50%; background: var(--wheat); color: var(--forest-950); font-size: 14px; }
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
.prose :deep(a:hover) { color: var(--wheat-dark); }
.prose :deep(blockquote) { margin: 24px 0; padding: 6px 0 6px 22px; border-left: 4px solid var(--wheat); font-family: var(--font-display); font-size: 20px; color: var(--forest-900); }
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
.rel-img { width: 100%; aspect-ratio: 16 / 10; border-radius: 12px; overflow: hidden; margin-bottom: 8px; }
.rel-img img { width: 100%; height: 100%; object-fit: cover; }
.rel h3 { font-size: 19px; color: var(--forest-900); }
.rel p { font-size: 14px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.more { margin-top: auto; padding-top: 6px; font-size: 14px; font-weight: 600; color: var(--forest-700); }
.rel:hover .more { color: var(--wheat-dark); }
@media (max-width: 960px) { .layout { grid-template-columns: 1fr; } .side { position: static; order: -1; } }
@media (prefers-reduced-motion: reduce) { .reading-bar { transition: none; } }
</style>
