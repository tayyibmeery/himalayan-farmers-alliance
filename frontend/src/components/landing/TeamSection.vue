<template>
  <section id="team-section" class="tm">
    <div class="tm-wrap">
      <header class="tm-head">
        <p class="tm-kicker">Leadership</p>
        <h2>{{ sectionTitle || 'Meet the Team Behind the Alliance' }}</h2>
        <p class="tm-sub">
          {{ sectionSubtitle || 'Experienced leaders in agriculture, livestock, aquaculture, and value-chain development.' }}
        </p>
      </header>

      <div v-if="team.length" class="tm-grid">
        <article v-for="m in team" :key="m.id" class="tm-card">
          <div class="tm-photo">
            <img v-if="photo(m)" :key="photo(m)" :src="photo(m)" :alt="m.name" loading="lazy" @error="onError(m)" />
            <span v-else class="tm-initials" aria-hidden="true">{{ initials(m.name) }}</span>
          </div>

          <div class="tm-info">
            <h3>{{ m.name }}</h3>
            <p class="tm-role">{{ m.position || 'Team Member' }}</p>

            <template v-if="m.bio">
              <h4>About</h4>
              <p class="tm-bio">{{ m.bio }}</p>
            </template>

            <div v-if="socials(m).length" class="tm-social">
              <a v-for="s in socials(m)" :key="s.label" :href="s.url" target="_blank" rel="noopener noreferrer"
                :aria-label="`${m.name} on ${s.label}`" :title="s.label"><i :class="s.icon"></i></a>
            </div>
          </div>
        </article>
      </div>

      <p v-else class="tm-empty">No team members published yet.</p>
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed, reactive } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import { resolveImageUrl } from '@/composables/useImageUrl'

defineProps<{ sectionTitle?: string; sectionSubtitle?: string }>()

const store = useLandingStore()

const isActive = (s: any) => !(s === false || s === 0 || s === '0' || s === 'inactive')

// Only active members, lowest "order" first
const team = computed<any[]>(() =>
  [...((store.getTeam as any[]) || [])]
    .filter((m) => isActive(m.status))
    .sort((a, b) => (a.order ?? 0) - (b.order ?? 0))
)

// A photo can arrive as "image_url" (full address from the API) or "image" (path like team/abc.jpg).
// Both are tried in turn; if neither loads, the initials are shown.
const candidates = (m: any): string[] => {
  const list = [m.image_url, m.image]
    .filter(Boolean)
    .map((p: string) => resolveImageUrl(p) || '')
    .filter(Boolean)
  return [...new Set(list)]
}

const attempt = reactive<Record<string, number>>({})

function photo(m: any): string {
  return candidates(m)[attempt[m.id] ?? 0] || ''
}

function onError(m: any) {
  console.warn(`Team photo failed to load for ${m.name}: ${photo(m)}`)
  attempt[m.id] = (attempt[m.id] ?? 0) + 1 // move on to the next address, or fall back to initials
}

function initials(name?: string) {
  if (!name) return '?'
  return name.trim().split(/\s+/).slice(0, 2).map((w) => w[0]).join('').toUpperCase()
}

function socials(m: any) {
  return [
    { label: 'Facebook', icon: 'fab fa-facebook-f', url: m.facebook },
    { label: 'X', icon: 'fab fa-x-twitter', url: m.twitter },
    { label: 'Instagram', icon: 'fab fa-instagram', url: m.instagram },
    { label: 'LinkedIn', icon: 'fab fa-linkedin-in', url: m.linkedin },
  ].filter((s) => s.url)
}
</script>

<style scoped>
.tm {
  --green: #0c3323;
  --leaf-c: #2f8f2a;
  --lime: #8fcf22;
  padding: clamp(48px, 7vw, 96px) 0;
  scroll-margin-top: 77px;
  background: linear-gradient(#f3f7ee, #fff);
  color: #4a5b50;
}

.tm-wrap {
  box-sizing: border-box;
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 clamp(16px, 4vw, 32px);
}

.tm-head {
  max-width: 720px;
  margin: 0 auto 48px;
  text-align: center;
}

.tm h2,
.tm h3,
.tm h4 {
  margin: 0;
  color: var(--green);
  font-family: var(--font-display, Georgia, serif);
  line-height: 1.25;
}

.tm h2 {
  font-size: clamp(28px, 4vw, 44px);
  text-wrap: balance;
}

.tm .tm-kicker {
  margin: 0 0 10px;
  color: var(--leaf-c);
  font-size: 15px;
  font-weight: 700;
}

.tm .tm-sub {
  margin: 14px 0 0;
  line-height: 1.7;
}

.tm-head::after {
  content: "";
  display: block;
  width: 72px;
  height: 5px;
  margin: 20px auto 0;
  border-radius: 9px;
  background: linear-gradient(90deg, var(--green), var(--leaf-c), var(--lime));
}

.tm-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 28px;
}

.tm-card {
  display: flex;
  flex-direction: column;
  width: 360px;
  max-width: 100%;
  box-sizing: border-box;
  padding: 14px;
  background: #fff;
  border: 1px solid #e3e8dc;
  border-radius: 28px;
  box-shadow: 0 18px 40px -30px rgba(12, 40, 24, .55);
  transition: transform .3s, box-shadow .3s;
}

.tm-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 30px 50px -28px rgba(12, 40, 24, .55);
}

.tm-photo {
  position: relative;
  aspect-ratio: 1;
  overflow: hidden;
  border-radius: 90px 18px;
  background: linear-gradient(160deg, var(--leaf-c), var(--green));
}

.tm-photo img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top;
  transition: transform .5s;
}

.tm-card:hover .tm-photo img {
  transform: scale(1.05);
}

.tm-initials {
  position: absolute;
  inset: 0;
  display: grid;
  place-items: center;
  color: #fff;
  font: 600 56px var(--font-display, Georgia, serif);
}

.tm-info {
  display: flex;
  flex: 1;
  flex-direction: column;
  padding: 22px 12px 10px;
}

.tm h3 {
  font-size: 22px;
  text-align: center;
}

.tm .tm-role {
  margin: 6px 0 0;
  color: var(--leaf-c);
  font-size: 14px;
  font-weight: 700;
  text-align: center;
}

.tm h4 {
  margin-top: 20px;
  padding-top: 18px;
  border-top: 1px solid #e3e8dc;
  font-size: 16px;
}

.tm .tm-bio {
  margin: 8px 0 0;
  font-size: 14.5px;
  line-height: 1.75;
  white-space: pre-line;
  overflow-wrap: break-word;
}

.tm-social {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-top: auto;
  padding-top: 20px;
}

.tm .tm-social a {
  display: grid;
  place-items: center;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 1px solid #dbe5d3;
  color: var(--green);
  text-decoration: none;
  transition: background .2s, color .2s;
}

.tm .tm-social a:hover {
  background: var(--green);
  color: #fff;
}

.tm a:focus-visible {
  outline: 3px solid #e3ac45;
  outline-offset: 3px;
}

.tm-empty {
  text-align: center;
}

@media (max-width: 480px) {
  .tm-card {
    width: 100%;
  }
}

@media (prefers-reduced-motion: reduce) {

  .tm-card,
  .tm-photo img {
    transition: none;
  }
}
</style>
