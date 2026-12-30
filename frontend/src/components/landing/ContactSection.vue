<template>
  <section id="contact-section" class="section">
    <span id="contact" class="anchor" aria-hidden="true"></span>
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Get in touch</span>
        <h2>{{ sectionTitle || 'Let’s grow something together' }}</h2>
        <p>{{ sectionSubtitle || 'Tell us how you’d like to work with us and we’ll reply within one business day.' }}
        </p>
      </div>

      <div class="banner">
        <div v-for="(c, i) in contacts" :key="c.id || i" class="banner-row">
          <div class="banner-intro">
            <span v-if="c.subtitle" class="sub">{{ c.subtitle }}</span>
            <h3>{{ c.title || 'Reach us directly' }}</h3>
            <p v-if="c.content">{{ c.content }}</p>
          </div>
          <ul class="details">
            <li v-if="c.phone">
              <span class="ico"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path
                    d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z" />
                </svg></span>
              <div><small>Call us</small><a :href="'tel:' + c.phone.replace(/\s/g, '')">{{ c.phone }}</a></div>
            </li>
            <li v-if="c.email">
              <span class="ico"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="4" width="20" height="16" rx="2" />
                  <path d="m22 7-10 6L2 7" />
                </svg></span>
              <div><small>Email</small><a :href="'mailto:' + c.email">{{ c.email }}</a></div>
            </li>
            <li v-if="c.address">
              <span class="ico"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
                  <circle cx="12" cy="10" r="3" />
                </svg></span>
              <div><small>Address</small><span>{{ c.address }}</span></div>
            </li>
          </ul>
        </div>
      </div>

      <div class="grid">
        <div class="panel">
          <header class="panel-head">
            <div>
              <h3>Send us a message</h3>
              <p>Fields marked * are required.</p>
            </div>
          </header>

          <form class="form" novalidate @submit.prevent="submit">
            <div class="row">
              <div class="field">
                <label for="q-name">Your name *</label>
                <input id="q-name" v-model.trim="form.name" type="text" placeholder="Full name" autocomplete="name"
                  required />
              </div>
              <div class="field">
                <label for="q-email">Email *</label>
                <input id="q-email" v-model.trim="form.email" type="email" placeholder="you@example.com"
                  autocomplete="email" required />
              </div>
            </div>
            <div class="row">
              <div class="field">
                <label for="q-mobile">Mobile number</label>
                <input id="q-mobile" v-model.trim="form.mobile" type="tel" placeholder="+92 3XX XXXXXXX"
                  autocomplete="tel" />
              </div>
              <div class="field">
                <label for="q-service">I’m interested in</label>
                <select id="q-service" v-model="form.service">
                  <option value="">Choose a topic</option>
                  <option v-for="o in topics" :key="o" :value="o">{{ o }}</option>
                </select>
              </div>
            </div>
            <div class="field grow">
              <label for="q-note">Your message</label>
              <textarea id="q-note" v-model="form.note"
                placeholder="Tell us about your farm, community or organization and how we can help…"></textarea>
            </div>

            <button type="submit" class="btn btn-primary submit" :disabled="submitting">
              <span v-if="submitting" class="spinner" aria-hidden="true"></span>
              {{ submitting ? 'Sending…' : 'Send message' }}
            </button>

            <transition name="fade">
              <div v-if="showSuccess" class="success" role="status">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2"
                  stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10" />
                  <path d="m8 12.5 2.8 2.8L16 9.5" />
                </svg>
                <span>Thank you! We’ve received your message and will be in touch soon.</span>
              </div>
            </transition>
          </form>
        </div>

        <div class="panel map-panel">
          <header class="panel-head">
            <div>
              <h3>Visit our office</h3>
              <p>{{ officeAddress }}</p>
            </div>
            <a class="btn btn-primary btn-sm" :href="directionsUrl" target="_blank" rel="noopener">Get directions</a>
          </header>
          <div class="map">
            <iframe :src="mapSrc" title="Himalayan Farmers Alliance office location" loading="lazy" allowfullscreen
              referrerpolicy="strict-origin-when-cross-origin"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { reactive, computed, ref, onBeforeUnmount } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import { useToast } from '@/composables/useToast'
import api from '@/services/api'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = useLandingStore()
const toast = useToast()

const activeContacts = computed(() => {
  const all = store.getContact || []
  return Array.isArray(all) ? all.filter((c) => c.status !== false) : all ? [all] : []
})

const contacts = computed(() =>
  activeContacts.value.length
    ? activeContacts.value
    : [{
      title: 'Partner with us',
      subtitle: 'Get in touch',
      content: 'Whether you are a farmer, cooperative, donor or buyer, we would love to hear from you.',
      phone: '+92 301 5579810',
      address: 'Skardu, Gilgit-Baltistan, Pakistan',
    }]
)

const topics = [
  'Partnership / collaboration',
  'Training and capacity building',
  'Agricultural inputs and advisory',
  'Produce sourcing / buying',
  'Donor / funding enquiry',
  'Volunteer / internship',
  'General enquiry',
]

const mapSrc = 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d104222.5384647395!2d75.6382667!3d35.2822618!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38e463000e822eeb%3A0x4d3f2c3b08d12680!2sPhotonics%20Solar%20Energy%20Skardu%20Branch!5e0!3m2!1sen!2s!4v1798062335697!5m2!1sen!2s'
const directionsUrl = 'https://maps.app.goo.gl/JjX598Bye4YD9p8QA'
const officeAddress = computed(() => activeContacts.value.find((c) => c.address)?.address || 'Skardu, Gilgit-Baltistan, Pakistan')

const form = reactive({ name: '', email: '', mobile: '', service: '', note: '' })
const submitting = ref(false)
const showSuccess = ref(false)
let timer = null

const submit = async () => {
  if (!form.name || !form.email) {
    toast.warning('Please enter your name and email.')
    return
  }
  submitting.value = true
  showSuccess.value = false
  try {
    await api.post('/quotes', form)
    toast.success('Message received. Our team will contact you soon.')
    showSuccess.value = true
    clearTimeout(timer)
    timer = setTimeout(() => (showSuccess.value = false), 8000)
    Object.assign(form, { name: '', email: '', mobile: '', service: '', note: '' })
  } catch (error) {
    toast.error(error.response?.data?.message || 'Something went wrong. Please try again.')
  } finally {
    submitting.value = false
  }
}

onBeforeUnmount(() => clearTimeout(timer))
</script>

<style scoped>
.section {
  position: relative;
}

.anchor {
  position: absolute;
  top: -88px;
}

.banner {
  background: var(--forest-900);
  color: #fff;
  border-radius: 24px;
  overflow: hidden;
  margin-bottom: 28px;
  box-shadow: var(--shadow-md);
}

.banner-row {
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  gap: 40px;
  align-items: center;
  padding: clamp(26px, 4vw, 40px);
}

.banner-row+.banner-row {
  border-top: 1px solid rgba(255, 255, 255, .12);
}

.sub {
  display: block;
  margin-bottom: 8px;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--wheat);
}

.banner-intro h3 {
  font-size: clamp(24px, 3vw, 30px);
  color: #fff;
  margin-bottom: 12px;
}

.banner-intro p {
  color: rgba(255, 255, 255, .75);
  max-width: 56ch;
}

.details {
  list-style: none;
  display: grid;
  gap: 12px;
  margin: 0;
  padding: 0;
}

.details li {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 14px 18px;
  border-radius: 14px;
  background: rgba(255, 255, 255, .06);
  border: 1px solid rgba(255, 255, 255, .1);
}

.ico {
  flex-shrink: 0;
  width: 42px;
  height: 42px;
  display: grid;
  place-items: center;
  border-radius: 12px;
  background: var(--wheat);
  color: var(--forest-950);
}

.details small {
  display: block;
  font-size: 12.5px;
  color: rgba(255, 255, 255, .62);
  margin-bottom: 2px;
}

.details a,
.details span:not(.ico) {
  font-size: 15.5px;
  font-weight: 500;
  color: #fff;
  word-break: break-word;
}

.details a:hover {
  color: var(--wheat);
}

.grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 28px;
  align-items: stretch;
}

.panel {
  display: flex;
  flex-direction: column;
  background: #fff;
  border: 1px solid var(--line);
  border-radius: 24px;
  overflow: hidden;
  box-shadow: var(--shadow-sm);
}

.panel-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 24px 30px;
  background: var(--sage);
  border-bottom: 1px solid var(--line);
}

.panel-head h3 {
  font-size: 21px;
  color: var(--forest-900);
}

.panel-head p {
  font-size: 13.5px;
  margin-top: 2px;
}

.btn-sm {
  padding: 9px 18px;
  font-size: 13.5px;
  flex-shrink: 0;
}

.form {
  flex: 1;
  display: flex;
  flex-direction: column;
  padding: 28px 30px 30px;
}

.row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}

.field {
  display: flex;
  flex-direction: column;
}

.field.grow {
  flex: 1;
  margin-bottom: 22px;
}

.field label {
  font-size: 13.5px;
  font-weight: 600;
  color: var(--forest-900);
  margin-bottom: 7px;
}

.field input,
.field select,
.field textarea {
  width: 100%;
  padding: 13px 15px;
  font: 400 15px var(--font-body);
  color: var(--ink);
  background: var(--cream);
  border: 1px solid var(--line);
  border-radius: 12px;
  transition: border-color .15s, box-shadow .15s, background .15s;
}

.field textarea {
  flex: 1;
  min-height: 130px;
  resize: vertical;
}

.field input::placeholder,
.field textarea::placeholder {
  color: #8a948d;
}

.field input:focus,
.field select:focus,
.field textarea:focus {
  outline: none;
  background: #fff;
  border-color: var(--leaf);
  box-shadow: 0 0 0 4px rgba(63, 147, 96, .18);
}

.field select {
  appearance: none;
  -webkit-appearance: none;
  padding-right: 40px;
  cursor: pointer;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%234c5b52' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 14px center;
}

.submit {
  width: 100%;
  padding: 15px 26px;
  font-size: 15.5px;
}

.submit:disabled {
  opacity: .7;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

.spinner {
  width: 16px;
  height: 16px;
  border: 2px solid rgba(7, 23, 14, .25);
  border-top-color: var(--forest-950);
  border-radius: 50%;
  animation: spin .7s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.success {
  display: flex;
  gap: 10px;
  align-items: flex-start;
  margin-top: 16px;
  padding: 14px 16px;
  border-radius: 12px;
  font-size: 14px;
  line-height: 1.5;
  color: #1d5a39;
  background: rgba(63, 147, 96, .1);
  border: 1px solid rgba(63, 147, 96, .3);
}

.success svg {
  flex-shrink: 0;
  color: var(--leaf);
  margin-top: 1px;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity .25s, transform .25s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}

.map {
  position: relative;
  flex: 1;
  min-height: 380px;
  background: #e8e5da;
}

.map iframe {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border: 0;
}

@media (max-width: 960px) {
  .banner-row {
    grid-template-columns: 1fr;
    gap: 24px;
  }

  .grid {
    grid-template-columns: 1fr;
  }

  .map {
    min-height: 340px;
  }
}

@media (max-width: 640px) {
  .row {
    grid-template-columns: 1fr;
  }

  .panel-head {
    padding: 20px;
    flex-wrap: wrap;
  }

  .form {
    padding: 22px 20px 24px;
  }

  .details li {
    padding: 12px 14px;
  }
}

@media (prefers-reduced-motion: reduce) {
  .spinner {
    animation-duration: 2s;
  }
}
</style>
