<template>
  <header class="nav" :class="{ scrolled }">
    <!-- Utility strip -->
    <div v-if="phone || email" class="topbar">
      <div class="container topbar-inner">
        <span class="tag">Supporting mountain farmers across the Himalayas</span>
        <div class="contacts">
          <a v-if="phone" :href="'tel:' + phone.replace(/\s/g, '')">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path
                d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z" />
            </svg>
            {{ phone }}
          </a>
          <a v-if="email" :href="'mailto:' + email">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="4" width="20" height="16" rx="2" />
              <path d="m22 7-10 6L2 7" />
            </svg>
            {{ email }}
          </a>
        </div>
      </div>
    </div>

    <div class="container nav-inner">
      <router-link to="/" class="brand" aria-label="Himalayan Farmers Alliance home" @click="close">
        <img src="/images/logo/logo.png" :alt="brandName" class="brand-logo" width="180" height="42" />
      </router-link>

      <nav class="nav-links" aria-label="Primary">
        <!-- ★ Plain <a>, not <router-link>. The click handler decides whether to
             let the browser navigate (off-page) or scroll manually (on-page). -->
        <a v-for="item in navbarItems" :key="item.section_key" :href="linkTo(item)" :class="{ active: isActive(item) }"
          @click="onNavClick($event, item)">
          {{ item.nav_label || item.section_name }}
        </a>
      </nav>

      <button class="burger" type="button" :aria-expanded="open" aria-controls="mobile-panel" aria-label="Toggle menu"
        @click="open = !open">
        <span :class="{ x: open }"></span>
      </button>
    </div>

    <transition name="drawer">
      <div v-if="open" id="mobile-panel" class="mobile-panel">
        <div class="container">
          <nav class="m-links" aria-label="Mobile">
            <a v-for="item in navbarItems" :key="'m-' + item.section_key" :href="linkTo(item)"
              @click="onNavClick($event, item)">
              {{ item.nav_label || item.section_name }}
            </a>
          </nav>
          <div class="m-cta">
            <template v-if="!isAuthenticated">
              <router-link to="/signin" class="nb nb-outline" @click="close">Sign in</router-link>
              <router-link to="/signup" class="nb nb-solid" @click="close">Join the Alliance</router-link>
            </template>
            <template v-else>
              <router-link :to="dashboardPath" class="nb nb-outline" @click="close">Dashboard</router-link>
              <a href="#" class="nb nb-solid" @click.prevent="logout">Sign out</a>
            </template>
          </div>
        </div>
      </div>
    </transition>
  </header>
</template>

<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useLandingStore } from '@/stores/landingStore'

const authStore = useAuthStore()
const landingStore = useLandingStore()
const router = useRouter()
const route = useRoute()

const open = ref(false)
const scrolled = ref(false)
const activeId = ref('')

const isAuthenticated = computed(() => authStore.isAuthenticated)
const dashboardPath = computed(() =>
  (authStore.user as any)?.role === 'admin' ? '/admin/dashboard' : '/user/dashboard'
)
const navbarItems = computed<any[]>(() => landingStore.getNavbarItems())
const footer = computed<any>(() => landingStore.getPublicFooter)
const brandName = computed(() => footer.value?.title || 'Himalayan Farmers Alliance')
const phone = computed(() => footer.value?.phone || '')
const email = computed(() => footer.value?.email || '')

// "#about" must become "/#about" so it works from blog / project pages too.
const linkTo = (item: any) => {
  const p: string = item.route_path || '#'
  return p.startsWith('#') ? '/' + p : p
}
const hashOf = (item: any) =>
  String(item.route_path || '').startsWith('#') ? String(item.route_path).slice(1) : ''

/* ---------- ID resolution helpers (handles every naming variant) ---------- */

function buildCandidates(rawId: string): string[] {
  const id = rawId.replace(/^#/, '').trim()
  if (!id) return []

  const out = new Set<string>()
  out.add(id)
  out.add(`${id}-section`)
  // strip trailing -section
  if (id.endsWith('-section')) out.add(id.slice(0, -8))

  // whyus  → why-us, why-us-section, whyus-section
  // why-us → whyus, whyus-section, why-us-section
  const hyphenless = id.replace(/-/g, '')
  out.add(hyphenless)
  out.add(`${hyphenless}-section`)

  // camel → kebab : whyUs → why-us, whyUsSection → why-us-section
  const kebab = id.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase()
  out.add(kebab)
  out.add(`${kebab}-section`)

  return [...out].filter(Boolean)
}

function resolveElement(rawId: string): HTMLElement | null {
  if (!rawId) return null
  for (const c of buildCandidates(rawId)) {
    const el = document.getElementById(c)
    if (el) return el
  }
  return null
}

/* ---------- Active link highlight ---------- */

const isActive = (item: any) => {
  const want = hashOf(item)
  if (!want || route.path !== '/') return false
  const candidates = new Set(buildCandidates(want))
  return candidates.has(activeId.value)
}

/* ---------- Scroll handler ---------- */

async function onNavClick(e: MouseEvent, item: any) {
  close()
  const path = String(item.route_path || '')

  // Only intercept plain-hash links while we're already on "/".
  // Anywhere else, let the browser do the route change and let Landing.vue
  // scroll after mount.
  if (!path.startsWith('#') || route.path !== '/') return

  // We're on "/" → intercept to avoid a redundant router push and to force scroll.
  e.preventDefault()
  const target = resolveElement(path.slice(1))
  if (target) {
    target.scrollIntoView({ behavior: 'smooth', block: 'start' })
    // Reflect the hash in the URL for shareability (does not scroll again).
    history.replaceState(null, '', '#' + path.slice(1))
    return
  }

  // Target not in DOM yet (sections still rendering after a cold load) —
  // retry briefly, then fall back to letting the browser navigate.
  for (let i = 0; i < 20; i++) {
    await new Promise((r) => setTimeout(r, 60))
    const el = resolveElement(path.slice(1))
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' })
      history.replaceState(null, '', '#' + path.slice(1))
      return
    }
  }
}

const close = () => { open.value = false }
const logout = async () => {
  await authStore.logout()
  close()
  router.push('/signin')
}

/* ---------- Scroll-spy ---------- */

let observer: IntersectionObserver | null = null
const setupSpy = async () => {
  observer?.disconnect()
  if (route.path !== '/') { activeId.value = ''; return }
  await nextTick()
  observer = new IntersectionObserver(
    (entries) => entries.forEach((e) => e.isIntersecting && (activeId.value = e.target.id)),
    { rootMargin: '-45% 0px -50% 0px' }
  )
  navbarItems.value
    .map((item) => resolveElement(hashOf(item)))
    .filter((el): el is HTMLElement => !!el)
    .forEach((el) => observer!.observe(el))
}

const onScroll = () => { scrolled.value = window.scrollY > 8 }
const onResize = () => { if (window.innerWidth > 1240) close() }
const onKey = (e: KeyboardEvent) => { if (e.key === 'Escape') close() }

watch([navbarItems, () => route.path], () => {
  setupSpy()
  setTimeout(setupSpy, 800)
})

onMounted(() => {
  onScroll()
  window.addEventListener('scroll', onScroll, { passive: true })
  window.addEventListener('resize', onResize)
  window.addEventListener('keydown', onKey)
})

onBeforeUnmount(() => {
  observer?.disconnect()
  window.removeEventListener('scroll', onScroll)
  window.removeEventListener('resize', onResize)
  window.removeEventListener('keydown', onKey)
})
</script>

<style scoped>
/* ── unchanged styles from your file ── */
.nav {
  --forest-950: #07170e;
  --forest-900: #0c2818;
  --forest-800: #133b25;
  --wheat: #d9a441;
  --cream: #f8f5ec;
  --ink: #13201a;
  --ink-soft: #4c5b52;
  --line: #e2ddcd;
  --font-body: 'Inter', system-ui, sans-serif;
  font-family: var(--font-body);
  position: sticky;
  top: 0;
  z-index: 100;
  background: #fff;
  border-bottom: 1px solid var(--line);
  transition: box-shadow .25s ease;
}

.nav.scrolled {
  box-shadow: 0 10px 30px -12px rgba(12, 40, 24, .2);
}

.nav a {
  text-decoration: none;
}

.container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 clamp(16px, 4vw, 32px);
  box-sizing: border-box;
}

.topbar {
  background: var(--forest-900);
  color: rgba(255, 255, 255, .78);
  font-size: 12.5px;
  max-height: 40px;
  overflow: hidden;
  transition: max-height .25s ease;
}

.nav.scrolled .topbar {
  max-height: 0;
}

.topbar-inner {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  height: 38px;
}

.contacts {
  display: flex;
  gap: 22px;
}

.contacts a {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  color: inherit;
  transition: color .15s;
}

.contacts a:hover {
  color: var(--wheat);
}

.contacts svg {
  color: var(--wheat);
}

.nav-inner {
  display: flex;
  align-items: center;
  gap: 24px;
  height: 76px;
  transition: height .25s ease;
}

.nav.scrolled .nav-inner {
  height: 64px;
}

.brand {
  display: flex;
  align-items: center;
  flex-shrink: 0;
}

.brand-logo {
  display: block;
  height: 44px;
  width: auto;
  max-width: 190px;
  object-fit: contain;
  transition: height .25s ease;
}

.nav.scrolled .brand-logo {
  height: 38px;
}

.nav-links {
  flex: 1;
  min-width: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 24px;
}

.nav-links a {
  position: relative;
  padding: 8px 0;
  white-space: nowrap;
  font-size: 14px;
  font-weight: 500;
  color: var(--ink-soft);
  transition: color .15s;
}

.nav-links a::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: 2px;
  width: 0;
  height: 2px;
  border-radius: 2px;
  background: var(--wheat);
  transition: width .2s ease;
}

.nav-links a:hover,
.nav-links a.active {
  color: var(--forest-900);
}

.nav-links a:hover::after,
.nav-links a.active::after {
  width: 100%;
}

.nav-links a:focus-visible {
  outline: 2px solid var(--wheat);
  outline-offset: 4px;
  border-radius: 4px;
}

.nav-cta {
  display: flex;
  gap: 10px;
  flex-shrink: 0;
}

.nb {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 10px 20px;
  border-radius: 999px;
  font: 600 13.5px var(--font-body);
  border: 1.5px solid transparent;
  cursor: pointer;
  white-space: nowrap;
  transition: transform .18s, box-shadow .18s, background .18s, color .18s;
}

.nb-outline {
  border-color: var(--forest-800);
  color: var(--forest-800);
}

.nb-outline:hover {
  background: var(--forest-800);
  color: #fff;
}

.nb-solid {
  background: var(--wheat);
  color: var(--forest-950);
}

.nb-solid:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 22px -8px rgba(217, 164, 65, .65);
}

.nb:focus-visible {
  outline: 3px solid var(--wheat);
  outline-offset: 2px;
}

.burger {
  display: none;
  margin-left: auto;
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: var(--cream);
  border: 1px solid var(--line);
  cursor: pointer;
  position: relative;
}

.burger span,
.burger span::before,
.burger span::after {
  position: absolute;
  left: 50%;
  width: 18px;
  height: 2px;
  background: var(--forest-900);
  border-radius: 2px;
  transform: translateX(-50%);
  transition: transform .2s, top .2s;
}

.burger span {
  top: 50%;
  margin-top: -1px;
}

.burger span::before,
.burger span::after {
  content: "";
  left: 0;
  transform: none;
}

.burger span::before {
  top: -6px;
}

.burger span::after {
  top: 6px;
}

.burger span.x {
  background: transparent;
}

.burger span.x::before {
  top: 0;
  transform: rotate(45deg);
}

.burger span.x::after {
  top: 0;
  transform: rotate(-45deg);
}

.mobile-panel {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: #fff;
  border-bottom: 1px solid var(--line);
  max-height: calc(100vh - 64px);
  overflow-y: auto;
  padding: 8px 0 24px;
  box-shadow: 0 24px 40px -16px rgba(12, 40, 24, .25);
}

.m-links {
  display: flex;
  flex-direction: column;
}

.m-links a {
  padding: 15px 4px;
  color: var(--ink);
  font-size: 16px;
  font-weight: 500;
  border-bottom: 1px solid var(--line);
}

.m-links a:hover {
  color: #3f9360;
}

.m-cta {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin-top: 20px;
}

.m-cta .nb {
  padding: 13px 20px;
  font-size: 14.5px;
}

.drawer-enter-active,
.drawer-leave-active {
  transition: opacity .2s, transform .2s;
}

.drawer-enter-from,
.drawer-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}

@media (max-width: 1240px) {

  .nav-links,
  .nav-cta {
    display: none;
  }

  .burger {
    display: block;
  }
}

@media (max-width: 760px) {
  .topbar {
    display: none;
  }
}

@media (max-width: 480px) {

  .nav-inner,
  .nav.scrolled .nav-inner {
    height: 62px;
  }

  .brand-logo {
    height: 34px;
    max-width: 150px;
  }

  .m-cta {
    grid-template-columns: 1fr;
  }
}

@media (prefers-reduced-motion: reduce) {

  .nav *,
  .nav {
    transition: none !important;
  }
}
</style>
