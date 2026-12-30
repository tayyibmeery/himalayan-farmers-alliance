<template>
  <section id="blog" class="section blog">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">From the Journal</span>
        <h2>{{ sectionTitle || 'Stories, Updates, and Field Insights' }}</h2>
        <p>{{ sectionSubtitle || 'The latest news and learning from Himalayan Farmers Alliance.' }}</p>
      </div>

      <p v-if="store.loading" class="empty-state">Loading articles…</p>
      <p v-else-if="!store.items.length" class="empty-state">No articles published yet.</p>

      <div v-else class="grid">
        <article v-for="post in store.items" :key="post.id" class="card">
          <router-link :to="`/blog/${post.slug}`" class="thumb" :aria-label="post.title">
            <img v-if="post.image_url" :src="post.image_url" :alt="post.title" loading="lazy" />
            <div v-else class="thumb-fallback" aria-hidden="true"><i class="fas fa-newspaper"></i></div>
          </router-link>
          <div class="body">
            <time class="date">{{ formatDate(post) }}</time>
            <h3><router-link :to="`/blog/${post.slug}`">{{ post.title }}</router-link></h3>
            <p class="excerpt">{{ stripHtml(post.excerpt || post.content) }}</p>
            <router-link :to="`/blog/${post.slug}`" class="more">
              Read article <span aria-hidden="true">→</span>
            </router-link>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { usePublicBlogStore } from '@/stores/publicBlogStore'

defineProps<{ sectionTitle?: string; sectionSubtitle?: string }>()

const store = usePublicBlogStore()
onMounted(() => store.fetchAll())

const stripHtml = (html: string) =>
  html ? html.replace(/<[^>]*>/g, ' ').replace(/&nbsp;/g, ' ').replace(/\s+/g, ' ').trim() : ''

const formatDate = (post: any) => {
  const d = new Date(post?.published_at || post?.created_at)
  return isNaN(d.getTime())
    ? ''
    : d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>

<style scoped>
.blog {
  background: #fff;
}

.section-head {
  text-align: center;
  max-width: 720px;
  margin: 0 auto 48px;
}

.section-head .eyebrow {
  display: inline-block;
  font-size: 13px;
  font-weight: 600;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #16a34a;
  margin-bottom: 12px;
}

.section-head h2 {
  font-size: clamp(28px, 4vw, 44px);
  font-weight: 700;
  color: #14532d;
  margin: 0 0 14px;
  letter-spacing: -0.02em;
}

.section-head p {
  font-size: 16px;
  line-height: 1.6;
  color: #4b5563;
  margin: 0;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr));
  gap: 24px;
}

.card {
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  border-radius: 18px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: transform .2s, box-shadow .2s;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 40px rgba(20, 83, 45, 0.08);
}

.thumb {
  display: block;
  aspect-ratio: 16 / 10;
  overflow: hidden;
  background: #dcfce7;
}

.thumb img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .5s;
}

.card:hover .thumb img {
  transform: scale(1.06);
}

.thumb-fallback {
  height: 100%;
  display: grid;
  place-items: center;
  color: #16a34a;
  font-size: 52px;
  opacity: 0.5;
  background: linear-gradient(135deg, #dcfce7, #bbf7d0);
}

.body {
  padding: 22px 24px 26px;
  display: flex;
  flex-direction: column;
  flex: 1;
}

.date {
  font-size: 11.5px;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #16a34a;
  margin-bottom: 10px;
}

.body h3 {
  font-size: 18px;
  font-weight: 700;
  color: #14532d;
  margin: 0 0 10px;
  line-height: 1.3;
}

.body h3 a {
  color: inherit;
  text-decoration: none;
}

.body h3 a:hover {
  color: #16a34a;
}

.excerpt {
  font-size: 14px;
  line-height: 1.55;
  color: #6b7280;
  margin: 0 0 16px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.more {
  margin-top: auto;
  font-size: 14px;
  font-weight: 600;
  color: #16a34a;
  text-decoration: none;
  display: inline-flex;
  gap: 6px;
  align-items: center;
}

.more span {
  transition: transform .2s;
}

.more:hover span {
  transform: translateX(4px);
}

.empty-state {
  text-align: center;
  color: #9ca3af;
  font-size: 15px;
}
</style>