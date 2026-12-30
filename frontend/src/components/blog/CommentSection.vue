<template>
  <section id="comments" class="comments">
    <h2 class="comments-title">Comments ({{ comments.length }})</h2>

    <div v-if="comments.length" class="comments-list">
      <article v-for="c in comments" :key="c.id" class="comment">
        <div class="avatar" aria-hidden="true">{{ initial(c.name) }}</div>
        <div class="body">
          <header><strong>{{ c.name }}</strong><time :datetime="c.created_at">{{ formatDate(c.created_at) }}</time></header>
          <p>{{ c.content }}</p>
        </div>
      </article>
    </div>
    <p v-else class="empty">No comments yet. Be the first to share your thoughts.</p>

    <div class="form-wrap">
      <h3>Leave a comment</h3>
      <p class="hint">Comments are reviewed before they appear.</p>

      <form class="form" @submit.prevent="submit">
        <div v-if="!isAuthenticated" class="row">
          <div class="field">
            <label for="c-name">Name *</label>
            <input id="c-name" v-model="form.name" type="text" placeholder="Your name" autocomplete="name" required />
          </div>
          <div class="field">
            <label for="c-email">Email *</label>
            <input id="c-email" v-model="form.email" type="email" placeholder="you@example.com" autocomplete="email" required />
          </div>
        </div>
        <div class="field">
          <label for="c-body">Comment *</label>
          <textarea id="c-body" v-model="form.content" rows="4" placeholder="Share your thoughts…" required></textarea>
        </div>

        <div v-if="error" class="error" role="alert">{{ error }}</div>
        <div v-if="success" class="success" role="status">{{ success }}</div>

        <button type="submit" :disabled="submitting" class="submit">{{ submitting ? 'Sending…' : 'Post comment' }}</button>
      </form>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, reactive, computed } from 'vue'
import { useAuthStore } from '@/stores/authStore'
import { usePublicBlogStore } from '@/stores/publicBlogStore'

const props = defineProps<{ slug: string; comments: any[] }>()

const auth = useAuthStore()
const store = usePublicBlogStore()
const isAuthenticated = computed(() => auth.isAuthenticated)

const form = reactive({ name: '', email: '', content: '' })
const submitting = ref(false)
const error = ref('')
const success = ref('')

const initial = (name: string) => (name || '?').trim().charAt(0).toUpperCase()
const formatDate = (iso: string) => {
  const d = new Date(iso)
  return isNaN(d.getTime()) ? '' : d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

async function submit() {
  error.value = ''
  success.value = ''
  submitting.value = true
  try {
    const payload: any = { content: form.content.trim() }
    if (!isAuthenticated.value) {
      payload.name = form.name.trim()
      payload.email = form.email.trim()
    }
    await store.postComment(props.slug, payload)
    success.value = 'Thank you! Your comment is waiting for approval.'
    form.content = ''
    if (!isAuthenticated.value) { form.name = ''; form.email = '' }
  } catch (e: any) {
    const errs = e.response?.data?.errors
    error.value = errs ? Object.values(errs).flat().join(' ') : e.response?.data?.message || 'Your comment could not be posted. Please try again.'
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.comments { margin-top: 56px; padding-top: 40px; border-top: 1px solid var(--line); }
.comments-title { font-size: 24px; color: var(--forest-900); margin-bottom: 24px; }
.comments-list { display: grid; gap: 22px; margin-bottom: 40px; }
.comment { display: flex; gap: 14px; }
.avatar { width: 42px; height: 42px; flex-shrink: 0; border-radius: 50%; background: var(--forest-800); color: var(--wheat); display: grid; place-items: center; font-weight: 600; font-size: 15px; }
.body { min-width: 0; padding: 14px 18px; border-radius: 4px 16px 16px 16px; background: var(--cream); flex: 1; }
.body header { display: flex; flex-wrap: wrap; gap: 4px 10px; align-items: baseline; margin-bottom: 4px; }
.body header strong { color: var(--forest-900); font-size: 15px; }
.body header time { font-size: 12.5px; color: var(--ink-soft); }
.body p { font-size: 15px; line-height: 1.6; color: var(--ink); margin: 0; overflow-wrap: anywhere; }
.empty { color: var(--ink-soft); font-size: 14.5px; margin-bottom: 40px; }
.form-wrap { background: #f9f7ee; border: 1px solid var(--line); border-radius: 18px; padding: 26px; }
.form-wrap h3 { font-size: 19px; color: var(--forest-900); margin-bottom: 4px; }
.hint { font-size: 13.5px; color: var(--ink-soft); margin-bottom: 18px; }
.form { display: grid; gap: 16px; }
.row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.field label { display: block; font-size: 13.5px; font-weight: 600; color: var(--forest-900); margin-bottom: 6px; }
.field input, .field textarea { width: 100%; padding: 11px 14px; border: 1px solid var(--line); border-radius: 10px; font: inherit; background: #fff; color: var(--ink); }
.field input:focus, .field textarea:focus { outline: none; border-color: var(--leaf); box-shadow: 0 0 0 4px rgba(63, 147, 96, .18); }
.error { color: #b91c1c; background: #fef2f2; padding: 10px 14px; border-radius: 10px; font-size: 14px; }
.success { color: #166534; background: #dcfce7; padding: 10px 14px; border-radius: 10px; font-size: 14px; }
.submit { padding: 12px 26px; background: var(--forest-800); color: #fff; border: 0; border-radius: 999px; font: 600 15px var(--font-body); cursor: pointer; transition: background .2s; justify-self: start; }
.submit:hover { background: var(--forest-900); }
.submit:focus-visible { outline: 3px solid var(--wheat); outline-offset: 2px; }
.submit:disabled { opacity: .55; cursor: not-allowed; }
@media (max-width: 640px) { .row { grid-template-columns: 1fr; } .form-wrap { padding: 20px; } }
</style>
