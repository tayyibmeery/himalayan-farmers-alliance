<template>
  <footer class="hf">
    <div class="hf-accent"></div>

    <div class="hf-wrap hf-grid">
      <div class="hf-about">
        <router-link to="/" class="hf-brand">
          <span class="hf-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="16" height="16" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 21c0-9 5-15 15-16 0 10-6 15-15 16Z" />
              <path d="M5 21c3-5 6-8 10-10" />
            </svg></span>
          <span>{{ brandName }}</span>
        </router-link>
        <p class="hf-desc">
          {{ footerData?.newsletter_text ||
            'Empowering smallholder farmers across the Himalayan region with knowledge, resources and fair access to markets.' }}
        </p>
        <ul class="hf-contact">
          <li v-if="footerData?.address"><span class="hf-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="16"
                height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                <circle cx="12" cy="10" r="3" />
              </svg></span><span>{{ footerData.address }}</span></li>
          <li v-if="footerData?.phone"><span class="hf-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="16"
                height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path
                  d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z" />
              </svg></span><a :href="'tel:' + footerData.phone">{{ footerData.phone }}</a></li>
          <li v-if="footerData?.email"><span class="hf-ico" aria-hidden="true"><svg viewBox="0 0 24 24" width="16"
                height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="m22 7-10 6L2 7" />
              </svg></span><a :href="'mailto:' + footerData.email">{{ footerData.email }}</a></li>
          <li v-if="footerData?.whatsapp_number"><span class="hf-ico" aria-hidden="true"><svg viewBox="0 0 24 24"
                width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M21 11.5a8.5 8.5 0 0 1-12.6 7.4L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5z" />
              </svg></span><a :href="whatsappLink" target="_blank" rel="noopener noreferrer">Chat on WhatsApp</a></li>
        </ul>
      </div>

      <div v-for="group in groups" :key="group.title">
        <h4 class="hf-title">{{ group.title }}</h4>
        <ul class="hf-links">
          <li v-for="item in group.items" :key="item.id">
            <a :href="item.route_path || '#'">{{ item.nav_label || item.section_name }}</a>
          </li>
        </ul>
      </div>

      <div>
        <h4 class="hf-title">Quick Links</h4>
        <ul class="hf-links">
          <li><router-link to="/signin">Sign In</router-link></li>
          <li><router-link to="/signup">Register</router-link></li>
        </ul>
      </div>
    </div>

    <div v-if="allSocials.length" class="hf-social">
      <a v-for="s in allSocials" :key="s.platform" :href="s.href" target="_blank" rel="noopener noreferrer"
        :title="s.label" :aria-label="s.label" :style="{ '--brand-color': s.color || '#d9a441' }">
        <i :class="s.icon" aria-hidden="true"></i>
      </a>
    </div>

    <div class="hf-bottom">
      <div class="hf-wrap hf-bottom-inner">
        <span>© {{ year }} {{ copyName }}. All rights reserved.</span>
        <span class="hf-tagline">Rooted in the Himalayas · Growing for the Future</span>
      </div>
    </div>
  </footer>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import api from '@/services/api'

const store = useLandingStore()
const footerData = computed(() => store.getPublicFooter)
const items = computed(() => store.getFooterItems())
const year = new Date().getFullYear()

// The saved copyright text may already include the symbol, year and "All rights reserved"
const copyName = computed(() =>
  String(footerData.value?.copyright || brandName.value)
    .replace(/^\s*(©\s*)?(\d{4}\s*)?/, '')
    .replace(/\s*all rights reserved[.\s]*$/i, '')
    .replace(/[.\s]+$/, ''),
)

const brandName = computed(() => footerData.value?.title || 'Himalayan Farmers Alliance')

const hasContact = computed(() => {
  const f = footerData.value
  return !!(f?.address || f?.phone || f?.email || f?.whatsapp_number)
})

const groups = computed(() =>
  [
    { title: 'Explore', items: items.value.slice(0, 5) },
    { title: 'Resources', items: items.value.slice(5, 10) },
    { title: 'Quick links', items: items.value.slice(10, 15) },
  ].filter((g) => g.items.length),
)

const whatsappLink = computed(() => {
  const raw = String(footerData.value?.whatsapp_number || '').replace(/\D+/g, '')
  return raw ? `https://wa.me/${raw}` : '#'
})

// Socials: prefer CRUD table, fall back to footer's inline social_icons
const crudSocials = ref<any[]>([])

const allSocials = computed(() => {
  const list = crudSocials.value.length
    ? crudSocials.value
    : (footerData.value?.social_icons || []).map((s: any) => ({ ...s, href: s.url }))
  return list.map((s: any) => ({
    platform: s.platform,
    label: s.label || s.platform,
    href: s.href,
    icon: s.icon || `fab fa-${s.platform}`,
    color: s.color || '',
  }))
})

onMounted(async () => {
  if (store.settings.length === 0) await store.fetchSettings()
  try {
    const res = await api.get('/public/social-links')
    crudSocials.value = res.data?.data || []
  } catch {
    // silent: fall back to footer.social_icons
  }
})
</script>

<style scoped>
/* Class names start with "hf" so your global styles don't override them */
.hf {
  background: linear-gradient(180deg, #0f3d26, #0b2d1c);
  color: rgba(255, 255, 255, .75);
  font-family: var(--font-body, Inter, system-ui, sans-serif);
  font-size: 14.5px;
  line-height: 1.6;
}

.hf-accent {
  height: 5px;
  background: linear-gradient(90deg, #d9a441 0 25%, #8a5a2b 25% 45%, #2f7d46 45%);
}

.hf-wrap {
  box-sizing: border-box;
  max-width: 1240px;
  margin: 0 auto;
  padding-left: clamp(16px, 4vw, 32px);
  padding-right: clamp(16px, 4vw, 32px);
}

.hf-grid {
  display: grid;
  grid-template-columns: 1.6fr 1fr 1fr 1fr;
  gap: 40px;
  padding-top: 64px;
  padding-bottom: 48px;
}

.hf a {
  color: inherit;
  text-decoration: none;
}

.hf .hf-brand {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  color: #fff;
  font: 700 20px/1.3 var(--font-display, inherit);
}

.hf-mark {
  flex-shrink: 0;
  width: 40px;
  height: 40px;
  display: grid;
  place-items: center;
  border-radius: 12px;
  background: #d9a441;
  color: #0f3d26;
}

.hf .hf-desc {
  margin: 18px 0 24px;
  max-width: 360px;
  color: rgba(255, 255, 255, .72);
}

.hf-contact,
.hf-links {
  list-style: none;
  margin: 0;
  padding: 0;
  display: grid;
  gap: 14px;
  justify-items: start;
}

.hf-contact li {
  display: flex;
  align-items: center;
  gap: 14px;
  overflow-wrap: anywhere;
}

.hf-ico {
  flex-shrink: 0;
  width: 32px;
  height: 32px;
  display: grid;
  place-items: center;
  border-radius: 10px;
  background: rgba(217, 164, 65, .14);
  color: #d9a441;
}

.hf .hf-title {
  margin: 0 0 22px;
  padding-bottom: 10px;
  font: 700 16px/1.4 var(--font-display, inherit);
  color: #fff;
  border-bottom: 2px solid #d9a441;
  display: inline-block;
}

.hf .hf-links a:hover,
.hf .hf-contact a:hover {
  color: #d9a441;
}

.hf-social {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 12px;
  width: 100%;
  box-sizing: border-box;
  padding: 24px 16px;
  border-top: 1px solid rgba(255, 255, 255, .1);
}

.hf .hf-social a {
  width: 42px;
  height: 42px;
  display: grid;
  place-items: center;
  border-radius: 12px;
  background: rgba(255, 255, 255, .05);
  border: 1px solid rgba(255, 255, 255, .12);
  font-size: 15px;
  transition: all .25s cubic-bezier(.34, 1.56, .64, 1);
}

.hf .hf-social a:hover {
  color: #fff;
  background: var(--brand-color);
  border-color: var(--brand-color);
  transform: translateY(-4px) rotate(-3deg);
}

.hf-bottom {
  background: rgba(0, 0, 0, .28);
  font-size: 13px;
  color: rgba(255, 255, 255, .6);
}

.hf-bottom-inner {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 8px 20px;
  padding-top: 22px;
  padding-bottom: 22px;
}

.hf-tagline {
  font-style: italic;
  margin-right: 72px;
}

/* clear of the floating WhatsApp button */
@media (max-width: 992px) {
  .hf-grid {
    grid-template-columns: 1fr 1fr;
  }

  .hf-about {
    grid-column: 1 / -1;
  }
}

@media (max-width: 420px) {
  .hf-grid {
    grid-template-columns: 1fr;
  }
}
</style>
