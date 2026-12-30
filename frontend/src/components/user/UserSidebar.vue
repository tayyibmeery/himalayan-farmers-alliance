<template>
  <aside :class="[
    'fixed top-0 left-0 z-99999 mt-16 flex h-screen flex-col overflow-hidden lg:mt-0',
    'border-r border-[#E7E3D6] bg-white text-slate-600',
    'dark:border-white/5 dark:bg-[#0D2818] dark:text-slate-300',
    'transition-all duration-300 ease-in-out',
    {
      'lg:w-[290px]': isExpanded || isMobileOpen || isHovered,
      'lg:w-[90px]': !isExpanded && !isHovered,
      'translate-x-0 w-[290px]': isMobileOpen,
      '-translate-x-full': !isMobileOpen,
      'lg:translate-x-0': true,
    },
  ]" @mouseenter="!isExpanded && (isHovered = true)" @mouseleave="isHovered = false">
    <!-- Brand -->
    <div :class="['flex h-[84px] flex-shrink-0 items-center border-b border-[#E7E3D6] px-6 dark:border-white/5', showLabels ? 'justify-start' : 'lg:justify-center']">
      <router-link to="/user/dashboard" class="flex items-center gap-3 rounded-md outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70" aria-label="HFA dashboard">
        <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-[#14341F] text-amber-300">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 21c0-9 5-15 15-16 0 10-6 15-15 16Z" /><path d="M5 21c3-5 6-8 10-10" /></svg>
        </span>
        <span v-if="showLabels" class="leading-tight">
          <span class="block text-sm font-semibold text-[#14341F] dark:text-white">Himalayan Farmers</span>
          <span class="block text-xs text-slate-500 dark:text-slate-400">Alliance</span>
        </span>
      </router-link>
    </div>

    <!-- User card -->
    <div class="px-4 pt-4 pb-2">
      <div :class="['flex items-center gap-3 rounded-xl border border-[#E7E3D6] bg-[#FBFAF6] transition-all dark:border-white/5 dark:bg-white/[0.03]', showLabels ? 'p-3' : 'lg:justify-center lg:p-2']">
        <div class="relative shrink-0">
          <div class="h-9 w-9 overflow-hidden rounded-full ring-2 ring-white dark:ring-[#0D2818]">
            <img :src="userAvatar" alt="" class="h-full w-full object-cover" @error="handleImageError" />
          </div>
          <span class="absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500 ring-2 ring-white dark:ring-[#0D2818]" />
        </div>
        <div v-if="showLabels" class="min-w-0 flex-1">
          <p class="truncate text-sm font-semibold text-[#14341F] dark:text-white">{{ user?.name || 'User' }}</p>
          <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ user?.email || '' }}</p>
        </div>
      </div>
    </div>

    <!-- Navigation -->
    <div class="sidebar-scroll flex flex-1 flex-col overflow-y-auto px-4 pt-4 pb-8">
      <nav aria-label="User navigation">
        <div class="flex flex-col gap-7">
          <section v-for="(group, gi) in menuGroups" :key="gi">
            <h2 :class="['mb-2.5 flex items-center px-3 text-xs font-medium text-slate-500 dark:text-slate-400', showLabels ? 'justify-start' : 'lg:justify-center']">
              <template v-if="showLabels">{{ group.title }}</template>
              <span v-else class="hidden h-px w-6 bg-slate-200 dark:bg-white/15 lg:block" />
            </h2>

            <ul class="flex flex-col gap-1">
              <li v-for="item in group.items" :key="item.name">
                <router-link :to="item.path" :title="!showLabels ? item.name : undefined" :aria-current="isActive(item.path) ? 'page' : undefined"
                  :class="[
                    'group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
                    'outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:focus-visible:ring-amber-400/70',
                    isActive(item.path)
                      ? 'bg-[#F1EEE4] text-[#14341F] dark:bg-white/[0.08] dark:text-white'
                      : 'text-slate-600 hover:bg-[#F6F4EE] hover:text-[#14341F] dark:text-slate-300 dark:hover:bg-white/[0.05] dark:hover:text-white',
                    showLabels ? 'lg:justify-start' : 'lg:justify-center',
                  ]">
                  <span v-if="isActive(item.path)" class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-amber-500 dark:bg-amber-400" aria-hidden="true" />
                  <component :is="item.icon" :class="['h-5 w-5 flex-shrink-0 transition-colors', isActive(item.path) ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400 group-hover:text-[#14341F] dark:group-hover:text-white']" />
                  <span v-if="showLabels" class="truncate">{{ item.name }}</span>
                  <span v-else class="sr-only">{{ item.name }}</span>
                </router-link>
              </li>
            </ul>
          </section>
        </div>
      </nav>
    </div>

    <!-- Sign out -->
    <div class="flex-shrink-0 border-t border-[#E7E3D6] px-4 py-4 dark:border-white/5">
      <button type="button" :title="!showLabels ? 'Sign out' : undefined" :class="[
        'group flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
        'text-slate-500 hover:bg-[#C24A3E]/10 hover:text-[#C24A3E] dark:text-slate-400 dark:hover:bg-red-400/10 dark:hover:text-red-400',
        'outline-none focus-visible:ring-2 focus-visible:ring-red-500/70',
        showLabels ? 'justify-start' : 'lg:justify-center',
      ]" @click="confirmLogout">
        <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
        <span v-if="showLabels">Sign out</span>
        <span v-else class="sr-only">Sign out</span>
      </button>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { computed, defineComponent, h } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useSidebar } from '@/composables/useSidebar'
import { useToast } from '@/composables/useToast'

const makeIcon = (d: string) =>
  defineComponent({
    setup() {
      return () => h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'aria-hidden': 'true' }, [
        h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d }),
      ])
    },
  })

const HomeIcon = makeIcon('M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6')
const UserIcon = makeIcon('M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z')
const SettingsIcon = makeIcon('M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z')

const route = useRoute()
const router = useRouter()
const authStore = useAuthStore()
const toast = useToast()
const { isExpanded, isMobileOpen, isHovered } = useSidebar()

const user = computed<any>(() => authStore.user)
const showLabels = computed(() => isExpanded.value || isHovered.value || isMobileOpen.value)

const menuGroups = computed(() => [
  { title: 'Main', items: [{ icon: HomeIcon, name: 'Dashboard', path: '/user/dashboard' }] },
  {
    title: 'Account',
    items: [
      { icon: UserIcon, name: 'Profile', path: '/user/profile' },
      { icon: SettingsIcon, name: 'Security', path: '/user/settings' },
    ],
  },
])

const isActive = (path: string) => route.path === path || route.path.startsWith(path + '/')

const userAvatar = computed(() => {
  const a = user.value?.avatar
  if (!a) return '/images/user/owner.jpg'
  return a.startsWith('avatars/') ? `${import.meta.env.VITE_BASE_URL || ''}/storage/${a}` : a
})

const handleImageError = (e: Event) => {
  const img = e.target as HTMLImageElement
  if (!img.src.includes('owner.jpg')) img.src = '/images/user/owner.jpg'
}

const confirmLogout = async () => {
  try {
    await authStore.logout()
    router.push('/signin')
  } catch {
    toast.error('You could not be signed out. Please try again.')
  }
}
</script>

<style scoped>
.sidebar-scroll { scrollbar-width: thin; scrollbar-color: #e7e3d6 transparent; }
.sidebar-scroll::-webkit-scrollbar { width: 5px; }
.sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
.sidebar-scroll::-webkit-scrollbar-thumb { background-color: #e7e3d6; border-radius: 10px; }
.sidebar-scroll::-webkit-scrollbar-thumb:hover { background-color: #d4cfbd; }
:global(.dark) .sidebar-scroll { scrollbar-color: rgba(255, 255, 255, 0.1) transparent; }
:global(.dark) .sidebar-scroll::-webkit-scrollbar-thumb { background-color: rgba(255, 255, 255, 0.1); }
:global(.dark) .sidebar-scroll::-webkit-scrollbar-thumb:hover { background-color: rgba(255, 255, 255, 0.2); }
</style>
