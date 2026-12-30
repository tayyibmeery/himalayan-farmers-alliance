<template>
  <div class="min-h-screen bg-[#F6F4EE] dark:bg-[#07170e] xl:flex">
    <a href="#user-main" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[100000] focus:rounded-lg focus:bg-amber-400 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-[#14341F]">
      Skip to content
    </a>
    <UserSidebar />
    <Backdrop />
    <div class="flex-1 transition-all duration-300 ease-in-out" :class="[isExpanded || isHovered ? 'lg:ml-[290px]' : 'lg:ml-[90px]']">
      <UserNavbar />
      <main id="user-main" class="mx-auto max-w-(--breakpoint-2xl) p-4 md:p-6">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import UserSidebar from '@/components/user/UserSidebar.vue'
import UserNavbar from '@/components/user/UserNavbar.vue'
import Backdrop from '@/components/layout/Backdrop.vue'
import { useSidebar } from '@/composables/useSidebar'

const { isExpanded, isHovered } = useSidebar()
</script>
