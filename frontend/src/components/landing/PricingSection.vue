<template>
  <section id="pricing-section" class="section section-dark">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Ways to partner</span>
        <h2>{{ sectionTitle || 'Flexible ways to work with us' }}</h2>
        <p>{{ sectionSubtitle || 'Choose the partnership model that fits your farm, cooperative or organization.' }}</p>
      </div>

      <div v-if="plans.length" class="grid">
        <article v-for="p in plans" :key="p.id" class="plan" :class="{ featured: p.featured }">
          <span v-if="p.featured" class="ribbon">Most popular</span>
          <h3>{{ p.title }}</h3>
          <p class="sub">{{ p.meta?.subtitle || 'Tailored to your needs' }}</p>

          <div v-if="p.meta?.price" class="price">
            <span class="num">{{ p.meta.price }}</span>
            <span v-if="p.meta?.interval" class="per">/ {{ p.meta.interval }}</span>
          </div>

          <ul class="feats">
            <li v-for="(f, fi) in getFeatures(p)" :key="fi">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 5 5 9-10" /></svg>
              <span>{{ f }}</span>
            </li>
          </ul>

          <router-link :to="linkTo(p.button_link)" class="btn" :class="p.featured ? 'btn-primary' : 'btn-outline'">
            {{ p.button_text || 'Get in touch' }}
          </router-link>
        </article>
      </div>
      <p v-else class="empty-state">Partnership models will be published soon.</p>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { useLandingStore } from '@/stores/landingStore'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = useLandingStore()
const plans = computed(() => store.getPricing || [])

const linkTo = (l) => {
  const p = l || '#contact-section'
  return p.startsWith('#') ? '/' + p : p
}

const getFeatures = (plan) => {
  if (Array.isArray(plan.features) && plan.features.length) return plan.features
  if (plan.content) {
    const m = plan.content.match(/<li[^>]*>([^<]*)<\/li>/g)
    if (m) return m.map((x) => x.replace(/<[^>]*>/g, '').trim())
  }
  return ['Dedicated field coordinator', 'Training and advisory support', 'Regular progress reporting']
}
</script>

<style scoped>
.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 290px), 1fr)); gap: 26px; align-items: stretch; }
.plan { position: relative; display: flex; flex-direction: column; padding: 36px 30px 30px; border-radius: 22px; background: rgba(255, 255, 255, .05); border: 1px solid rgba(255, 255, 255, .12); transition: transform .25s, border-color .25s; }
.plan:hover { transform: translateY(-4px); border-color: rgba(217, 164, 65, .6); }
.plan.featured { background: var(--paper); border-color: var(--wheat); box-shadow: 0 30px 60px -24px rgba(0, 0, 0, .55); }
.plan.featured h3, .plan.featured .price .num { color: var(--forest-900); }
.plan.featured .sub, .plan.featured .feats li { color: var(--ink-soft); }
.plan.featured .feats li svg { color: var(--leaf); }
.plan.featured .price { border-color: var(--line); }
.ribbon { position: absolute; top: -14px; left: 30px; padding: 6px 14px; border-radius: 999px; background: var(--wheat); color: var(--forest-950); font-size: 12px; font-weight: 700; }
.plan h3 { font-size: 24px; margin-bottom: 8px; }
.sub { font-size: 14.5px; margin-bottom: 22px; color: rgba(255, 255, 255, .68); }
.price { display: flex; align-items: baseline; gap: 6px; padding-bottom: 22px; margin-bottom: 22px; border-bottom: 1px dashed rgba(255, 255, 255, .2); }
.price .num { font: 600 40px var(--font-display); color: #fff; }
.price .per { font-size: 14px; color: rgba(255, 255, 255, .6); }
.feats { list-style: none; display: grid; gap: 14px; margin: 0 0 30px; padding: 0; flex: 1; align-content: start; }
.feats li { display: flex; gap: 12px; align-items: flex-start; font-size: 14.5px; line-height: 1.5; color: rgba(255, 255, 255, .88); }
.feats li svg { flex-shrink: 0; margin-top: 2px; color: var(--wheat); }
.plan .btn { width: 100%; }
.plan:not(.featured) .btn-outline { border-color: rgba(255, 255, 255, .35); color: #fff; }
.plan:not(.featured) .btn-outline:hover { background: var(--wheat); border-color: var(--wheat); color: var(--forest-950); }
@media (prefers-reduced-motion: reduce) { .plan { transition: none; } }
</style>
