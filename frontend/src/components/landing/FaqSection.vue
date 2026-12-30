<template>
  <section id="faq-section" class="section section-sage">
    <div class="container layout">
      <div class="intro">
        <span class="eyebrow">FAQ</span>
        <h2>{{ sectionTitle || 'Common questions, clear answers' }}</h2>
        <p>{{ sectionSubtitle || 'Can’t find what you’re looking for? Our team is happy to help.' }}</p>
        <router-link to="/#contact-section" class="btn btn-outline">Ask us directly</router-link>
      </div>

      <div v-if="faqs.length" class="list">
        <div v-for="(faq, i) in faqs" :key="faq.id || i" class="item" :class="{ open: isOpen(i) }">
          <h3>
            <button type="button" class="q" :id="`faq-q-${i}`" :aria-expanded="isOpen(i)" :aria-controls="`faq-a-${i}`"
              @click="toggle(i)">
              <span class="q-text">{{ faq.title || faq.question }}</span>
              <span class="icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="m6 9 6 6 6-6" />
                </svg>
              </span>
            </button>
          </h3>
          <div :id="`faq-a-${i}`" class="a" role="region" :aria-labelledby="`faq-q-${i}`">
            <div class="a-inner">
              <p>{{ faq.content || faq.answer }}</p>
            </div>
          </div>
        </div>
      </div>
      <p v-else class="empty-state">No questions have been added yet.</p>
    </div>
  </section>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useLandingStore } from '@/stores/landingStore'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = useLandingStore()
const faqs = computed(() => store.getFaq || [])

const openItems = ref([0])
const isOpen = (i) => openItems.value.includes(i)
const toggle = (i) => {
  const idx = openItems.value.indexOf(i)
  idx === -1 ? openItems.value.push(i) : openItems.value.splice(idx, 1)
}
</script>

<style scoped>
.layout {
  display: grid;
  grid-template-columns: .8fr 1.4fr;
  gap: clamp(32px, 6vw, 80px);
  align-items: start;
}

.intro {
  position: sticky;
  top: 130px;
}

.intro h2 {
  font-size: clamp(28px, 4vw, 42px);
  margin: 12px 0 16px;
}

.intro p {
  margin-bottom: 28px;
}

.list {
  display: grid;
  gap: 14px;
}

.item {
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 16px;
  transition: border-color .25s, box-shadow .25s;
}

.item.open {
  border-color: var(--leaf);
  box-shadow: var(--shadow-md);
}

.q {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px 22px;
  text-align: left;
  background: none;
  border: 0;
  cursor: pointer;
  font: inherit;
  color: inherit;
  border-radius: 16px;
}

.q:focus-visible {
  outline: 3px solid var(--wheat);
  outline-offset: -3px;
}

.q-text {
  flex: 1;
  font: 600 16.5px/1.4 var(--font-display);
  color: var(--forest-900);
}

.icon {
  flex-shrink: 0;
  width: 30px;
  height: 30px;
  display: grid;
  place-items: center;
  border-radius: 50%;
  border: 1.5px solid var(--line);
  color: var(--leaf);
  transition: all .25s;
}

.item.open .icon {
  transform: rotate(180deg);
  background: var(--forest-800);
  border-color: var(--forest-800);
  color: var(--wheat);
}

.a {
  display: grid;
  grid-template-rows: 0fr;
  transition: grid-template-rows .3s ease;
}

.item.open .a {
  grid-template-rows: 1fr;
}

.a-inner {
  overflow: hidden;
}

.a-inner p {
  padding: 0 22px 22px;
  font-size: 15px;
  max-width: 68ch;
}

@media (max-width: 900px) {
  .layout {
    grid-template-columns: 1fr;
  }

  .intro {
    position: static;
    text-align: center;
  }

  .intro .eyebrow {
    justify-content: center;
  }
}

@media (max-width: 560px) {
  .q {
    padding: 16px;
    gap: 12px;
  }

  .q-text {
    font-size: 15.5px;
  }

  .a-inner p {
    padding: 0 16px 18px;
  }
}

@media (prefers-reduced-motion: reduce) {

  .a,
  .icon {
    transition: none;
  }
}
</style>
