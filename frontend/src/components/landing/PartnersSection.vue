<template>
  <section id="partners-section" class="pt">
    <div class="pt-wrap">
      <header class="pt-head">
        <p class="pt-kicker">Our Partners</p>
        <h2>{{ sectionTitle || 'Trusted by Organizations Across the Region' }}</h2>
        <p class="pt-sub">
          {{ sectionSubtitle || 'We collaborate with cooperatives, investors, NGOs, and government institutions.' }}
        </p>
      </header>

      <p v-if="loading" class="pt-empty" role="status">Loading partners…</p>
      <p v-else-if="!items.length" class="pt-empty">No partners published yet.</p>

      <div v-else class="pt-grid">
        <component :is="p.website ? 'a' : 'div'" v-for="p in items" :key="p.id" :href="p.website || undefined"
          :target="p.website ? '_blank' : undefined" :rel="p.website ? 'noopener noreferrer' : undefined"
          class="pt-card" :class="{ link: p.website }">
          <div class="pt-logo">
            <img v-if="logo(p) && !broken[p.id]" :src="logo(p)" :alt="p.name || 'Partner'" loading="lazy"
              @error="broken[p.id] = true" />
            <span v-else aria-hidden="true">{{ (p.name || 'P').charAt(0).toUpperCase() }}</span>
          </div>
          <h3 v-if="p.name">{{ p.name }}</h3>
          <p v-if="p.description" class="pt-desc">{{ p.description }}</p>
          <span v-if="p.website" class="pt-visit">Visit website →</span>
        </component>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import api from '@/services/api'
import { resolveImageUrl } from '@/composables/useImageUrl'

defineProps<{ sectionTitle?: string; sectionSubtitle?: string }>()

const items = ref<any[]>([])
const loading = ref(false)
const broken = reactive<Record<string, boolean>>({})

function logo(p: any): string {
  const path = p.logo_url || p.logo
  return path ? resolveImageUrl(path) || '' : ''
}

onMounted(async () => {
  loading.value = true
  try {
    const res = await api.get('/public/partners')
    items.value = res.data?.data || []
  } catch (e) {
    console.error('Failed to load partners:', e)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped>
.pt {
  --green: #0c3323;
  --leaf-c: #2f8f2a;
  --lime: #8fcf22;
  padding: clamp(48px, 7vw, 96px) 0;
  scroll-margin-top: 77px;
  background: radial-gradient(circle at 100% 0, rgba(143, 207, 34, .14), transparent 40%), linear-gradient(#f3f7ee, #fbfaf5);
  color: #4a5b50;
}

.pt-wrap {
  box-sizing: border-box;
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 clamp(16px, 4vw, 32px);
}

.pt-head {
  max-width: 720px;
  margin: 0 auto 48px;
  text-align: center;
}

.pt h2,
.pt h3 {
  color: var(--green);
  font-family: var(--font-display, Georgia, serif);
  line-height: 1.3;
}

.pt h2 {
  margin: 0;
  font-size: clamp(28px, 4vw, 44px);
  text-wrap: balance;
}

.pt .pt-kicker {
  margin: 0 0 10px;
  color: var(--leaf-c);
  font-size: 15px;
  font-weight: 700;
}

.pt .pt-sub {
  margin: 14px 0 0;
  line-height: 1.7;
}

.pt-head::after {
  content: "";
  display: block;
  width: 72px;
  height: 5px;
  margin: 20px auto 0;
  border-radius: 9px;
  background: linear-gradient(90deg, var(--green), var(--leaf-c), var(--lime));
}

.pt-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 24px;
}

.pt-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 270px;
  max-width: 100%;
  box-sizing: border-box;
  padding: 14px 14px 22px;
  background: #fff;
  border: 1px solid #e3e8dc;
  border-radius: 48px 18px;
  box-shadow: 0 18px 40px -32px rgba(12, 40, 24, .55);
  text-align: center;
  text-decoration: none;
  color: inherit;
  transition: transform .3s, box-shadow .3s, border-color .3s;
}

.pt-card:hover {
  transform: translateY(-6px);
  border-color: var(--lime);
  box-shadow: 0 30px 50px -30px rgba(12, 40, 24, .55);
}

.pt-logo {
  display: grid;
  place-items: center;
  width: 100%;
  height: 130px;
  box-sizing: border-box;
  margin-bottom: 18px;
  padding: 20px;
  overflow: hidden;
  border-radius: 38px 10px;
  background: #f5f8f1;
}

.pt-logo img {
  width: 100%;
  height: 90px;
  object-fit: contain;
  transition: transform .3s;
}

.pt-card:hover .pt-logo img {
  transform: scale(1.08);
}

.pt-logo span {
  display: grid;
  place-items: center;
  width: 68px;
  height: 68px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--leaf-c), var(--green));
  color: #fff;
  font: 700 28px var(--font-display, Georgia, serif);
}

.pt h3 {
  margin: 0 0 8px;
  font-size: 17px;
}

.pt .pt-desc {
  display: -webkit-box;
  margin: 0;
  overflow: hidden;
  font-size: 13.5px;
  line-height: 1.65;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
}

.pt-visit {
  margin-top: auto;
  padding-top: 14px;
  color: var(--leaf-c);
  font-size: 13px;
  font-weight: 700;
}

.pt a:focus-visible {
  outline: 3px solid #e3ac45;
  outline-offset: 3px;
}

.pt-empty {
  padding: 32px 0;
  text-align: center;
}

@media (max-width: 600px) {
  .pt-grid {
    gap: 12px;
  }

  .pt-card {
    width: calc(50% - 6px);
    padding: 8px 8px 16px;
    border-radius: 30px 12px;
  }

  .pt-logo {
    height: 100px;
    padding: 12px;
    border-radius: 24px 8px;
  }

  .pt-logo img {
    height: 70px;
  }

  .pt h3 {
    font-size: 14.5px;
  }

  .pt .pt-desc {
    font-size: 12.5px;
  }
}

@media (prefers-reduced-motion: reduce) {

  .pt-card,
  .pt-logo img {
    transition: none;
  }
}
</style>
