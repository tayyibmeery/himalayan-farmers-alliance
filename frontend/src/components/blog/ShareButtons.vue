<template>
  <section class="share" aria-label="Share this article">
    <span class="label">Share this article</span>

    <a :href="facebookUrl" target="_blank" rel="noopener noreferrer" class="btn fb" aria-label="Share on Facebook"><i class="fab fa-facebook-f"></i><span>Facebook</span></a>
    <a :href="twitterUrl" target="_blank" rel="noopener noreferrer" class="btn tw" aria-label="Share on X"><i class="fab fa-x-twitter"></i><span>X</span></a>
    <a :href="linkedinUrl" target="_blank" rel="noopener noreferrer" class="btn li" aria-label="Share on LinkedIn"><i class="fab fa-linkedin-in"></i><span>LinkedIn</span></a>
    <a :href="whatsappUrl" target="_blank" rel="noopener noreferrer" class="btn wa" aria-label="Share on WhatsApp"><i class="fab fa-whatsapp"></i><span>WhatsApp</span></a>
    <a :href="mailtoUrl" class="btn mail" aria-label="Share by email"><i class="fas fa-envelope"></i><span>Email</span></a>
    <button type="button" class="btn copy" aria-label="Copy link" @click="copyLink">
      <i :class="copied ? 'fas fa-check' : 'fas fa-link'"></i><span>{{ copied ? 'Link copied' : 'Copy link' }}</span>
    </button>
    <span class="sr-only" role="status">{{ copied ? 'Link copied to clipboard' : '' }}</span>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'

const props = defineProps<{ url: string; title: string; description?: string }>()

const copied = ref(false)
const u = computed(() => encodeURIComponent(props.url))
const t = computed(() => encodeURIComponent(props.title))
const d = computed(() => encodeURIComponent(props.description || ''))

const facebookUrl = computed(() => `https://www.facebook.com/sharer/sharer.php?u=${u.value}`)
const twitterUrl = computed(() => `https://twitter.com/intent/tweet?url=${u.value}&text=${t.value}`)
const linkedinUrl = computed(() => `https://www.linkedin.com/sharing/share-offsite/?url=${u.value}`)
const whatsappUrl = computed(() => `https://wa.me/?text=${t.value}%20${u.value}`)
const mailtoUrl = computed(() => `mailto:?subject=${t.value}&body=${d.value}%20${u.value}`)

async function copyLink() {
  try {
    await navigator.clipboard.writeText(props.url)
  } catch {
    // Fallback for older browsers / insecure contexts
    const ta = document.createElement('textarea')
    ta.value = props.url
    document.body.appendChild(ta)
    ta.select()
    try { document.execCommand('copy') } catch { /* ignore */ }
    document.body.removeChild(ta)
  }
  copied.value = true
  setTimeout(() => (copied.value = false), 2200)
}
</script>

<style scoped>
.share { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-top: 40px; padding-top: 32px; border-top: 1px solid var(--line); }
.label { font-size: 14.5px; font-weight: 600; color: var(--forest-900); margin-right: 8px; }
.btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 15px; font-size: 13.5px; font-weight: 500; border-radius: 999px; border: 1px solid var(--line); background: #fff; color: var(--ink); text-decoration: none; cursor: pointer; transition: all .2s; }
.btn:hover { transform: translateY(-1px); }
.btn:focus-visible { outline: 3px solid var(--wheat); outline-offset: 2px; }
.btn i { font-size: 13px; }
.fb:hover { background: #1877f2; color: #fff; border-color: #1877f2; }
.tw:hover { background: #000; color: #fff; border-color: #000; }
.li:hover { background: #0a66c2; color: #fff; border-color: #0a66c2; }
.wa:hover { background: #25d366; color: #fff; border-color: #25d366; }
.mail:hover { background: var(--forest-800); color: #fff; border-color: var(--forest-800); }
.copy:hover { background: var(--wheat); color: var(--forest-950); border-color: var(--wheat); }
.sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
@media (max-width: 520px) { .btn span { display: none; } .btn { padding: 11px 14px; } .copy span { display: inline; } }
</style>
