<template>
  <PublicLayout>
    <div class="landing-page">
      <template v-for="setting in enabledSections" :key="setting.section_key">
        <HeroSection v-if="setting.section_key === 'hero'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <AboutSection v-else-if="setting.section_key === 'about'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <ServicesSection v-else-if="setting.section_key === 'services'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <WhyUsSection v-else-if="setting.section_key === 'whyus'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <ProjectsSection v-else-if="setting.section_key === 'projects'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <GallerySection v-else-if="setting.section_key === 'gallery'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <PartnersSection v-else-if="setting.section_key === 'partners'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <TestimonialsSection v-else-if="setting.section_key === 'testimonials'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <TeamSection v-else-if="setting.section_key === 'team'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <PricingSection v-else-if="setting.section_key === 'pricing'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <FaqSection v-else-if="setting.section_key === 'faq'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <BlogSection v-else-if="setting.section_key === 'blog'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
        <ContactSection v-else-if="setting.section_key === 'contact'" :section-title="setting.section_title"
          :section-subtitle="setting.section_subtitle" />
      </template>
    </div>
  </PublicLayout>
</template>

<script setup lang="ts">
import { computed, nextTick, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { useLandingStore } from '@/stores/landingStore'
import PublicLayout from '@/components/layout/PublicLayout.vue'
import HeroSection from '@/components/landing/HeroSection.vue'
import AboutSection from '@/components/landing/AboutSection.vue'
import ServicesSection from '@/components/landing/ServicesSection.vue'
import WhyUsSection from '@/components/landing/WhyUsSection.vue'
import ProjectsSection from '@/components/landing/ProjectsSection.vue'
import GallerySection from '@/components/landing/GallerySection.vue'
import TestimonialsSection from '@/components/landing/TestimonialsSection.vue'
import TeamSection from '@/components/landing/TeamSection.vue'
import PricingSection from '@/components/landing/PricingSection.vue'
import FaqSection from '@/components/landing/FaqSection.vue'
import BlogSection from '@/components/landing/BlogSection.vue'
import ContactSection from '@/components/landing/ContactSection.vue'
import PartnersSection from '@/components/landing/PartnersSection.vue'

const landingStore = useLandingStore()
const route = useRoute()
const enabledSections = computed<any[]>(() => landingStore.getEnabledSections())

/** Build every plausible ID variant for a given hash/id string. */
function buildCandidates(rawId: string): string[] {
  const id = rawId.replace(/^#/, '').trim()
  if (!id) return []
  const out = new Set<string>()
  out.add(id)
  out.add(`${id}-section`)
  if (id.endsWith('-section')) out.add(id.slice(0, -8))
  const hyphenless = id.replace(/-/g, '')
  out.add(hyphenless)
  out.add(`${hyphenless}-section`)
  const kebab = id.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase()
  out.add(kebab)
  out.add(`${kebab}-section`)
  return [...out].filter(Boolean)
}

function findTarget(rawHash: string): HTMLElement | null {
  for (const c of buildCandidates(rawHash)) {
    const el = document.getElementById(c)
    if (el) return el
  }
  return null
}

async function scrollToHash(hash: string) {
  if (!hash) return
  await nextTick()
  for (let i = 0; i < 20; i++) {
    const el = findTarget(hash)
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'start' })
      return
    }
    await new Promise((r) => setTimeout(r, 60))
  }
}

onMounted(async () => {
  await landingStore.fetchSettings()
  await landingStore.fetchLandingData()
  await nextTick()
  if (route.hash) await scrollToHash(route.hash)
})

watch(
  () => route.hash,
  (newHash) => {
    if (route.path === '/') scrollToHash(newHash)
  }
)
</script>

<style scoped>
.landing-page {
  position: relative;
}

.landing-page :deep(section[id]),
.landing-page :deep(.anchor),
.landing-page :deep(.alias) {
  scroll-margin-top: 88px;
}
</style>
