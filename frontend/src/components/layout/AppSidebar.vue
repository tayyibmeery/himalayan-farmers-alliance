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

    <!-- Logo -->
    <div :class="[
      'flex h-[84px] flex-shrink-0 items-center border-b border-[#E7E3D6] px-6 dark:border-white/5',
      showLabels ? 'justify-start' : 'lg:justify-center',
    ]">
      <router-link to="/" aria-label="Himalayan Farmers Alliance home"
        :class="['flex items-center rounded-md', focusRing]">
        <img v-if="!logoFailed" src="/images/logo/logo.png" alt="Himalayan Farmers Alliance" :class="[
          'w-auto object-contain transition-all duration-300 dark:rounded-lg dark:bg-white dark:p-1.5',
          showLabels ? 'h-11 max-w-[190px]' : 'h-9 max-w-[44px]',
        ]" @error="logoFailed = true" />

        <!-- Fallback if the image cannot load -->
        <template v-else>
          <span v-if="showLabels" class="text-lg font-bold text-emerald-700 dark:text-emerald-400">
            Himalayan Farmers Alliance
          </span>
          <span v-else class="text-base font-bold text-emerald-700 dark:text-emerald-400">H</span>
        </template>
      </router-link>
    </div>

    <!-- Scrollable menu -->
    <div class="sidebar-scroll flex flex-1 flex-col overflow-y-auto px-4 pt-6 pb-8">
      <nav aria-label="Main navigation">
        <div class="flex flex-col gap-7">
          <section v-for="(menuGroup, groupIndex) in filteredMenuGroups" :key="groupIndex">

            <!-- Group title -->
            <h2 :class="[
              'mb-2.5 flex items-center px-3 text-xs font-medium tracking-wide text-slate-400 dark:text-slate-500',
              showLabels ? 'justify-start' : 'lg:justify-center',
            ]">
              <template v-if="showLabels">{{ menuGroup.title }}</template>
              <span v-else class="hidden h-px w-6 bg-slate-200 dark:bg-white/15 lg:block" aria-hidden="true"></span>
            </h2>

            <ul class="flex flex-col gap-1">
              <li v-for="(item, index) in menuGroup.items" :key="item.name">

                <!-- Item with sub-items (accordion) -->
                <button v-if="item.subItems" type="button" @click="toggleSubmenu(groupIndex, index)"
                  :aria-expanded="isSubmenuOpen(groupIndex, index) ? 'true' : 'false'"
                  :title="!showLabels ? item.name : undefined" :class="[
                    linkBase, 'w-full',
                    isSubmenuOpen(groupIndex, index) ? parentOpen : linkIdle,
                    showLabels ? 'lg:justify-start' : 'lg:justify-center',
                  ]">
                  <component :is="item.icon" :class="[
                    'h-5 w-5 flex-shrink-0 transition-colors',
                    hasActiveChild(item) ? iconActive : isSubmenuOpen(groupIndex, index) ? iconOpen : iconIdle,
                  ]" />
                  <span v-if="showLabels" class="truncate">{{ item.name }}</span>
                  <ChevronDownIcon v-if="showLabels" :class="[
                    'ml-auto h-4 w-4 transition-transform duration-200',
                    isSubmenuOpen(groupIndex, index)
                      ? 'rotate-180 text-slate-600 dark:text-slate-300'
                      : 'text-slate-400 dark:text-slate-500',
                  ]" />
                </button>

                <!-- Direct link -->
                <router-link v-else-if="item.path" :to="item.path" @click="closeAllSubmenus"
                  :aria-current="isActive(item.path) ? 'page' : undefined" :title="!showLabels ? item.name : undefined"
                  :class="[
                    linkBase,
                    isActive(item.path) ? linkActive : linkIdle,
                    showLabels ? 'lg:justify-start' : 'lg:justify-center',
                  ]">
                  <span v-if="isActive(item.path)"
                    class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-amber-500 dark:bg-amber-400"
                    aria-hidden="true"></span>
                  <component :is="item.icon"
                    :class="['h-5 w-5 flex-shrink-0 transition-colors', isActive(item.path) ? iconActive : iconIdle]" />
                  <span v-if="showLabels" class="truncate">{{ item.name }}</span>
                </router-link>

                <!-- Submenu -->
                <transition name="submenu" @enter="onEnter" @after-enter="clearHeight" @before-leave="onBeforeLeave"
                  @leave="onLeave" @after-leave="clearHeight">
                  <div v-if="item.subItems" v-show="isSubmenuOpen(groupIndex, index) && showLabels"
                    class="overflow-hidden">
                    <ul class="mt-1 mb-1 ml-[22px] space-y-0.5 border-l border-[#E7E3D6] pl-4 dark:border-white/10">
                      <li v-for="subItem in item.subItems" :key="subItem.name">
                        <router-link :to="subItem.path" :aria-current="isActive(subItem.path) ? 'page' : undefined"
                          :class="[
                            'relative block rounded-md px-3 py-2 text-[13px] transition-colors', focusRing,
                            isActive(subItem.path) ? subActive : subIdle,
                          ]">
                          <span v-if="isActive(subItem.path)"
                            class="absolute -left-[19px] top-1/2 h-1.5 w-1.5 -translate-y-1/2 rounded-full bg-amber-500 ring-4 ring-white dark:bg-amber-400 dark:ring-[#0D2818]"
                            aria-hidden="true"></span>
                          {{ subItem.name }}
                        </router-link>
                      </li>
                    </ul>
                  </div>
                </transition>

              </li>
            </ul>
          </section>
        </div>
      </nav>
    </div>

    <!-- Account footer -->
    <div v-if="authStore.user" :class="[
      'flex flex-shrink-0 items-center gap-3 border-t border-[#E7E3D6] px-5 py-4 dark:border-white/5',
      showLabels ? 'justify-start' : 'lg:justify-center',
    ]">
      <div
        class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-[#14341F] text-sm font-semibold text-amber-300 dark:bg-amber-400/15 dark:ring-1 dark:ring-amber-400/30">
        {{ userInitial }}
      </div>
      <div v-if="showLabels" class="min-w-0 leading-tight">
        <p class="truncate text-sm font-medium text-[#14341F] dark:text-white">{{ userName }}</p>
        <p class="truncate text-xs capitalize text-slate-500">{{ authStore.user?.role }}</p>
      </div>
    </div>
  </aside>
</template>

<script setup lang="ts">
import { computed, ref, watch, defineComponent, h } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useSidebar } from '@/composables/useSidebar'

// ============================================================
// INLINE ICONS — no external @/icons dependency
// ============================================================
const makeIcon = (d: string) =>
  defineComponent({
    setup() {
      return () =>
        h('svg', {
          fill: 'none',
          stroke: 'currentColor',
          viewBox: '0 0 24 24',
          'aria-hidden': 'true',
        }, [
          h('path', {
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            'stroke-width': '2',
            d,
          }),
        ])
    },
  })

const GridIcon = makeIcon('M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z')
const FileTextIcon = makeIcon('M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z')
const SettingsIcon = makeIcon('M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z')
const LayoutIcon = makeIcon('M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z')
const MailIcon = makeIcon('M3 8l9 6 9-6M3 6h18v12H3V6z')
const InboxIcon = makeIcon('M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4')

// ============================================================
// CHEVRON
// ============================================================
const ChevronDownIcon = defineComponent({
  setup() {
    return () =>
      h('svg', { fill: 'none', stroke: 'currentColor', viewBox: '0 0 24 24', 'aria-hidden': 'true' }, [
        h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M19 9l-7 7-7-7' }),
      ])
  },
})

// ============================================================
// STATE
// ============================================================
const route = useRoute()
const authStore = useAuthStore()

const { isExpanded, isMobileOpen, isHovered, openSubmenu } = useSidebar()

const showLabels = computed(() => isExpanded.value || isHovered.value || isMobileOpen.value)

const userName = computed(() => authStore.user?.name || authStore.user?.email || 'Account')
const userInitial = computed(() => userName.value.trim().charAt(0).toUpperCase())

// Set to true if /images/logo/logo.png cannot be loaded, so the text name is shown instead
const logoFailed = ref(false)

// ============================================================
// STYLE TOKENS
// ============================================================
const focusRing =
  'outline-none focus-visible:ring-2 focus-visible:ring-amber-500/70 dark:focus-visible:ring-amber-400/70'

const linkBase =
  'group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors ' + focusRing

const linkActive = 'bg-[#F1EEE4] text-[#14341F] dark:bg-white/[0.08] dark:text-white'
const linkIdle =
  'text-slate-600 hover:bg-[#F6F4EE] hover:text-[#14341F] dark:text-slate-300 dark:hover:bg-white/[0.05] dark:hover:text-white'
const parentOpen = 'bg-[#F6F4EE] text-[#14341F] dark:bg-white/[0.05] dark:text-white'

const iconActive = 'text-amber-600 dark:text-amber-400'
const iconOpen = 'text-[#14341F] dark:text-white'
const iconIdle =
  'text-slate-400 group-hover:text-[#14341F] dark:text-slate-400 dark:group-hover:text-white'

const subActive = 'bg-[#F1EEE4] font-medium text-[#14341F] dark:bg-white/[0.07] dark:text-white'
const subIdle =
  'text-slate-500 hover:bg-[#F6F4EE] hover:text-[#14341F] dark:text-slate-400 dark:hover:bg-white/[0.04] dark:hover:text-white'

// ============================================================
// MENU GROUPS — agribusiness only
// ============================================================
const menuGroups = computed(() => [
  {
    title: 'Overview',
    items: [
      { icon: GridIcon, name: 'Dashboard', path: '/admin/dashboard' },
    ],
  },
  {
    title: 'Content',
    items: [
      {
        icon: LayoutIcon,
        name: 'Landing Page',
        subItems: [
          { name: 'Hero Slides', path: '/admin/hero-slides' },
          { name: 'About Sections', path: '/admin/about-sections' },
          { name: 'Services', path: '/admin/services' },
          { name: 'Why Us Sections', path: '/admin/why-us-sections' },
          { name: 'Projects', path: '/admin/projects' },
          { name: 'Gallery', path: '/admin/gallery-items' },
          { name: 'Partners', path: '/admin/partners' },
          { name: 'Team Members', path: '/admin/team-members' },
          { name: 'Testimonials', path: '/admin/testimonials' },
          { name: 'Engagement Models', path: '/admin/pricing-plans' },
        ],
      },
      {
        icon: FileTextIcon,
        name: 'Journal & FAQ',
        subItems: [
          { name: 'Blog Posts', path: '/admin/blog-posts' },
          { name: 'Blog Comments', path: '/admin/blog-comments' },
          { name: 'FAQs', path: '/admin/faqs' },
        ],
      },
      {
        icon: MailIcon,
        name: 'Contact & Footer',
        subItems: [
          { name: 'Contact Sections', path: '/admin/contact-sections' },
          { name: 'Footer Sections', path: '/admin/footer-sections' },
        ],
      },
    ],
  },
  {
    title: 'Engagement',
    items: [
      { icon: InboxIcon, name: 'Quote Requests', path: '/admin/quote-requests' },
    ],
  },
  {
    title: 'Settings',
    items: [
      {
        icon: SettingsIcon,
        name: 'System',
        subItems: [
          { name: 'Users', path: '/admin/users' },
          { name: 'Landing Settings', path: '/admin/landing-settings' },
          { name: 'Social Links', path: '/admin/social-links' },
        ],
      },
    ],
  },
])

// No role filtering needed: this sidebar is only shown in the /admin layout.
const filteredMenuGroups = computed(() => menuGroups.value.filter((group) => group.items.length > 0))

const isActive = (path: string) => route.path === path
const hasActiveChild = (item: any) => !!item.subItems?.some((sub: any) => isActive(sub.path))

const closedByUser = ref<string[]>([])

watch(
  () => route.path,
  () => { closedByUser.value = [] }
)

const keyOf = (groupIndex: number, itemIndex: number) => `${groupIndex}-${itemIndex}`

const activeParentKey = computed<string | null>(() => {
  for (let g = 0; g < menuGroups.value.length; g++) {
    for (let i = 0; i < menuGroups.value[g].items.length; i++) {
      if (hasActiveChild(menuGroups.value[g].items[i])) return keyOf(g, i)
    }
  }
  return null
})

const isSubmenuOpen = (groupIndex: number, itemIndex: number) => {
  const key = keyOf(groupIndex, itemIndex)
  if (closedByUser.value.includes(key)) return false
  return openSubmenu.value === key || activeParentKey.value === key
}

const toggleSubmenu = (groupIndex: number, itemIndex: number) => {
  const key = keyOf(groupIndex, itemIndex)
  if (isSubmenuOpen(groupIndex, itemIndex)) {
    openSubmenu.value = null
    if (!closedByUser.value.includes(key)) closedByUser.value.push(key)
    return
  }
  openSubmenu.value = key
  closedByUser.value = closedByUser.value.filter((k) => k !== key)
  const active = activeParentKey.value
  if (active && active !== key && !closedByUser.value.includes(active)) {
    closedByUser.value.push(active)
  }
}

const closeAllSubmenus = () => { openSubmenu.value = null }

// Height transition handlers
const onEnter = (el: HTMLElement) => { el.style.height = '0px'; void el.offsetHeight; el.style.height = el.scrollHeight + 'px' }
const onBeforeLeave = (el: HTMLElement) => { el.style.height = el.scrollHeight + 'px' }
const onLeave = (el: HTMLElement) => { void el.offsetHeight; el.style.height = '0px' }
const clearHeight = (el: HTMLElement) => { el.style.height = '' }
</script>

<style scoped>
.submenu-enter-active,
.submenu-leave-active {
  transition: height 0.22s ease, opacity 0.22s ease;
  overflow: hidden;
}

.submenu-enter-from,
.submenu-leave-to {
  opacity: 0;
}

.sidebar-scroll::-webkit-scrollbar {
  width: 5px;
}

.sidebar-scroll::-webkit-scrollbar-track {
  background: transparent;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
  background-color: #e7e3d6;
  border-radius: 10px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover {
  background-color: #d4cfbd;
}

.sidebar-scroll {
  scrollbar-width: thin;
  scrollbar-color: #e7e3d6 transparent;
}

:global(.dark) .sidebar-scroll::-webkit-scrollbar-thumb {
  background-color: rgba(255, 255, 255, 0.1);
}

:global(.dark) .sidebar-scroll::-webkit-scrollbar-thumb:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

:global(.dark) .sidebar-scroll {
  scrollbar-color: rgba(255, 255, 255, 0.1) transparent;
}

@media (prefers-reduced-motion: reduce) {

  .submenu-enter-active,
  .submenu-leave-active {
    transition: none;
  }
}
</style>
