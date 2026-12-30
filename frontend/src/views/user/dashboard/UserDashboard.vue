<template>
  <div class="space-y-6">
    <!-- Welcome -->
    <section class="relative overflow-hidden rounded-2xl bg-[#14341F] p-6 text-white shadow-sm ring-1 ring-transparent dark:ring-white/10 md:p-8">
      <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-amber-400/15 blur-3xl" />
      <div class="pointer-events-none absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 22px 22px" />
      <div class="relative">
        <p class="text-sm font-medium text-amber-300">{{ greeting }}</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight md:text-3xl">Welcome back, {{ firstName }}</h1>
        <p class="mt-2 max-w-xl text-sm text-slate-300">Explore Himalayan Farmers Alliance services and projects, or get in touch with our team.</p>
        <div class="mt-5 flex flex-wrap gap-2">
          <router-link to="/#services-section" class="inline-flex items-center gap-2 rounded-lg bg-amber-400 px-4 py-2.5 text-sm font-semibold text-[#14341F] transition hover:bg-amber-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Explore services</router-link>
          <router-link to="/#contact-section" class="inline-flex items-center gap-2 rounded-lg border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">Request a quote</router-link>
        </div>
      </div>
    </section>

    <!-- Summary cards -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Account summary">
      <article v-for="card in statCards" :key="card.label" class="flex items-center gap-4 rounded-2xl border border-[#E7E3D6] bg-white p-5 dark:border-white/5 dark:bg-[#0D2818]">
        <div :class="['flex h-11 w-11 shrink-0 items-center justify-center rounded-xl', card.bg, card.color]">
          <component :is="card.icon" class="h-5 w-5" />
        </div>
        <div class="min-w-0">
          <p class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ card.label }}</p>
          <p class="truncate text-xl font-semibold text-[#14341F] dark:text-white">{{ card.value }}</p>
        </div>
      </article>
    </section>

    <section class="grid grid-cols-1 gap-4 lg:grid-cols-3">
      <!-- Account info -->
      <div class="rounded-2xl border border-[#E7E3D6] bg-white dark:border-white/5 dark:bg-[#0D2818] lg:col-span-2">
        <header class="flex items-center justify-between border-b border-[#E7E3D6] px-5 py-4 dark:border-white/5">
          <div>
            <h2 class="text-sm font-semibold text-[#14341F] dark:text-white">Account information</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Your registered details</p>
          </div>
          <router-link to="/user/profile" class="text-sm font-medium text-amber-700 hover:text-amber-800 dark:text-amber-400 dark:hover:text-amber-300">Edit profile</router-link>
        </header>

        <div v-if="loading" class="space-y-2 p-4" role="status" aria-label="Loading">
          <div v-for="i in 4" :key="i" class="h-12 animate-pulse rounded-lg bg-[#F6F4EE] dark:bg-white/[0.03]" />
        </div>

        <dl v-else class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">
          <div v-for="f in infoFields" :key="f.label" :class="f.wide ? 'sm:col-span-2' : ''">
            <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ f.label }}</dt>
            <dd class="mt-1 truncate text-sm font-medium text-[#14341F] dark:text-white">{{ f.value }}</dd>
          </div>
          <div>
            <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Account role</dt>
            <dd class="mt-1">
              <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium capitalize text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">{{ user?.role || 'user' }}</span>
            </dd>
          </div>
          <div>
            <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Status</dt>
            <dd class="mt-1">
              <span :class="['inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize', statusBadgeClass(user?.status)]">{{ user?.status || 'pending' }}</span>
            </dd>
          </div>
        </dl>
      </div>

      <!-- Quick links -->
      <div class="rounded-2xl border border-[#E7E3D6] bg-white dark:border-white/5 dark:bg-[#0D2818]">
        <header class="border-b border-[#E7E3D6] px-5 py-4 dark:border-white/5">
          <h2 class="text-sm font-semibold text-[#14341F] dark:text-white">Explore</h2>
          <p class="text-xs text-slate-500 dark:text-slate-400">Quick links to the website</p>
        </header>
        <nav class="p-2" aria-label="Website links">
          <router-link v-for="link in quickLinks" :key="link.label" :to="link.to"
            class="flex items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600 transition-colors hover:bg-[#F6F4EE] hover:text-[#14341F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:text-slate-300 dark:hover:bg-white/[0.04] dark:hover:text-white">
            <span class="flex items-center gap-2.5">
              <component :is="link.icon" class="h-4 w-4 text-amber-600 dark:text-amber-400" />
              {{ link.label }}
            </span>
            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
          </router-link>
        </nav>
      </div>
    </section>

    <!-- Profile completeness -->
    <section v-if="!profileStore.isProfileComplete" class="flex flex-col items-start gap-4 rounded-2xl border border-amber-400/30 bg-amber-50 p-5 dark:border-amber-400/20 dark:bg-amber-400/5 sm:flex-row sm:items-center md:p-6">
      <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-400 text-[#14341F]">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
      </div>
      <div class="flex-1">
        <p class="text-sm font-semibold text-[#14341F] dark:text-amber-200">Complete your profile</p>
        <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-400">Add your phone number and address so our team can reach you faster.</p>
      </div>
      <router-link to="/user/profile" class="rounded-lg bg-[#14341F] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#1C4A2B] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:bg-amber-400 dark:text-[#14341F] dark:hover:bg-amber-300">Update profile</router-link>
    </section>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, ref, defineComponent, h } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { useUserProfileStore } from '@/stores/userProfileStore'

const makeIcon = (d: string) =>
  defineComponent({
    setup() {
      return () =>
        h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'aria-hidden': 'true' }, [
          h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d }),
        ])
    },
  })

const UserIcon = makeIcon('M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z')
const BadgeIcon = makeIcon('M9 12l2 2 4-4M12 3l1.5 1.5L15 4l1 2 2 1-1 2 1 2-2 1-1 2-1.5-1.5L12 21l-1.5-1.5L9 21l-1-2-2-1 1-2-1-2 2-1 1-2 1.5 1.5L12 3z')
const SproutIcon = makeIcon('M12 22V12m0 0c0-5-4-9-9-9 0 5 4 9 9 9zm0 0c0-5 4-9 9-9 0 5-4 9-9 9z')
const GalleryIcon = makeIcon('M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M4 8h16v12H4V8z')
const MailIcon = makeIcon('M3 8l9 6 9-6M3 6h18v12H3V6z')
const BriefcaseIcon = makeIcon('M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zM8 7V5a2 2 0 012-2h4a2 2 0 012 2v2')
const NewsIcon = makeIcon('M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z')

const authStore = useAuthStore()
const profileStore = useUserProfileStore()
const loading = ref(true)
const user = computed<any>(() => authStore.user)

const firstName = computed(() => {
  const name = user.value?.name || ''
  return name.trim() ? name.trim().split(/\s+/)[0] : 'there'
})

const greeting = computed(() => {
  const hour = new Date().getHours()
  if (hour < 12) return 'Good morning'
  if (hour < 18) return 'Good afternoon'
  return 'Good evening'
})

const cap = (s: string) => s.charAt(0).toUpperCase() + s.slice(1)

const statCards = computed(() => [
  { label: 'Account status', value: cap(String(user.value?.status || 'pending')), icon: BadgeIcon, bg: 'bg-emerald-500/10', color: 'text-emerald-600 dark:text-emerald-400' },
  { label: 'Role', value: cap(String(user.value?.role || 'user')), icon: UserIcon, bg: 'bg-amber-400/15', color: 'text-amber-700 dark:text-amber-400' },
  { label: 'Member since', value: formatMemberSince(user.value?.created_at), icon: SproutIcon, bg: 'bg-lime-600/10', color: 'text-lime-700 dark:text-lime-400' },
  {
    label: 'Profile',
    value: profileStore.isProfileComplete ? 'Complete' : 'Incomplete',
    icon: BriefcaseIcon,
    bg: profileStore.isProfileComplete ? 'bg-emerald-500/10' : 'bg-rose-500/10',
    color: profileStore.isProfileComplete ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400',
  },
])

const infoFields = computed(() => [
  { label: 'Full name', value: user.value?.name || 'N/A' },
  { label: 'Email', value: user.value?.email || 'N/A' },
  { label: 'Phone', value: user.value?.phone || 'Not set' },
  { label: 'Country', value: user.value?.country || 'Not set' },
  { label: 'Address', value: user.value?.address || 'Not set', wide: true },
])

// Section ids match the public landing page
const quickLinks = [
  { label: 'Our services', to: '/#services-section', icon: SproutIcon },
  { label: 'Projects', to: '/#projects', icon: BriefcaseIcon },
  { label: 'Gallery', to: '/#gallery', icon: GalleryIcon },
  { label: 'Latest articles', to: '/#blog-section', icon: NewsIcon },
  { label: 'Contact and quotes', to: '/#contact-section', icon: MailIcon },
]

const formatMemberSince = (date?: string) => {
  if (!date) return 'N/A'
  const d = new Date(date)
  return isNaN(d.getTime()) ? 'N/A' : d.toLocaleDateString('en-GB', { month: 'short', year: 'numeric' })
}

const statusBadgeClass = (status?: string) => {
  const s = (status || '').toLowerCase()
  return s === 'approved' || s === 'verified'
    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
    : 'bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400'
}

onMounted(async () => {
  try {
    await authStore.fetchUser() // refresh so the latest data is shown
  } catch {
    // silent: the route guard already handles 401s
  } finally {
    loading.value = false
  }
})
</script>
