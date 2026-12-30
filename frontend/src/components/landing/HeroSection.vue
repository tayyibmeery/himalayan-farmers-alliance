<template>
  <section id="home-section" class="hr" aria-roledescription="carousel" aria-label="Featured"
    @pointerenter="hover($event, true)" @pointerleave="hover($event, false)" @pointerdown="dragStart"
    @pointerup="dragEnd">
    <!-- Scenery shown when a slide has no photo -->
    <svg class="hr-scene" viewBox="0 0 1440 700" preserveAspectRatio="xMaxYMax slice" aria-hidden="true">
      <defs>
        <linearGradient id="hr-sky" x1="0" y1="0" x2="0" y2="1">
          <stop offset="0" stop-color="#5d8793" />
          <stop offset="0.7" stop-color="#e9e3cc" />
        </linearGradient>
      </defs>
      <g id="hr-land">
        <rect width="1440" height="700" fill="url(#hr-sky)" />
        <path fill="#9db5b3" opacity="1"
          d="M0 700 L0 360 L90 320 L180 275 L270 315 L360 290 L450 340 L540 305 L630 240 L720 295 L810 270 L900 335 L990 300 L1080 225 L1170 285 L1260 260 L1350 310 L1440 280 L1440 700Z" />
        <path fill="#6f918a" opacity="1"
          d="M0 700 L0 450 L90 410 L180 365 L270 405 L360 380 L450 430 L540 395 L630 330 L720 385 L810 360 L900 425 L990 390 L1080 315 L1170 375 L1260 350 L1350 400 L1440 370 L1440 700Z" />
        <path fill="#456f5a" opacity="1"
          d="M0 700 L0 540 L90 500 L180 455 L270 495 L360 470 L450 520 L540 485 L630 420 L720 475 L810 450 L900 515 L990 480 L1080 405 L1170 465 L1260 440 L1350 490 L1440 460 L1440 700Z" />
        <path fill="#2a5238" opacity="1"
          d="M0 700 L0 630 L90 590 L180 545 L270 585 L360 560 L450 610 L540 575 L630 510 L720 565 L810 540 L900 605 L990 570 L1080 495 L1170 555 L1260 530 L1350 580 L1440 550 L1440 700Z" />
        <path fill="#173a24" opacity="1"
          d="M0 700 L0 720 L90 680 L180 635 L270 675 L360 650 L450 700 L540 665 L630 600 L720 655 L810 630 L900 695 L990 660 L1080 585 L1170 645 L1260 620 L1350 670 L1440 640 L1440 700Z" />
        <g fill="#cfa75a" stroke="#cfa75a" stroke-width="2.5">
          <g transform="translate(1010 610) rotate(-12)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(1055 585) rotate(4)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(1105 620) rotate(14)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(1180 595) rotate(-6)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(1240 570) rotate(8)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(1300 615) rotate(-10)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(1350 580) rotate(12)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(1400 605) rotate(-4)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
          <g transform="translate(940 640) rotate(6)">
            <path d="M0 110V0" />
            <path
              d="M0 8q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22M0 32q-14-6-12-22q12 6 12 22q0-16 12-22q2 16-12 22" />
          </g>
        </g>
      </g>
    </svg>

    <div class="hr-stage">
      <div v-for="(s, i) in slides" :key="s.id || i" class="hr-slide"
        :class="[{ active: i === current, leaving: i === previous }, direction]" :aria-hidden="i !== current">
        <svg v-if="!s.image" class="hr-scene" viewBox="0 0 1440 700" preserveAspectRatio="xMaxYMax slice"
          aria-hidden="true">
          <use href="#hr-land" />
        </svg>
        <div class="hr-photo" :style="background(s)"></div>
        <div class="hr-shade"></div>
        <div class="hr-badge" :class="{ glass: s.image }" aria-hidden="true">
          <img src="/images/logo/logo.png" alt="" />
          <span>Himalayan Farmers Alliance</span>
        </div>
        <div class="hr-wrap">
          <div class="hr-copy">
            <p class="hr-eyebrow">{{ s.subtitle || defaultEyebrow }}</p>
            <component :is="i === 0 ? 'h1' : 'h2'" class="hr-title" v-html="s.content || defaultTitle" />
            <p v-if="s.description || defaultLead" class="hr-lead">{{ s.description || defaultLead }}</p>
            <div class="hr-actions">
              <!-- <component :is="isHash(s.button1_link || '/signup') ? 'a' : 'router-link'"
                v-bind="linkProps(s.button1_link || '/signup')" class="hr-btn primary">
                {{ s.button1_text || 'Join the Alliance' }}
              </component> -->
              <!-- <component :is="isHash(s.button2_link || '#contact-section') ? 'a' : 'router-link'"
                v-bind="linkProps(s.button2_link || '#contact-section')" class="hr-btn">
                {{ s.button2_text || 'Talk to Us' }}
              </component> -->
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Gilgit-Baltistan snowfall: fast, small flakes that sweep in the direction of the slide -->
    <Transition name="hr-gust">
      <div v-if="previous >= 0" :key="`${previous}-${current}`" class="hr-weather" :class="direction"
        aria-hidden="true">
        <span v-for="n in 60" :key="n" class="hr-flake" :style="flakeStyle(n)" />
      </div>
    </Transition>

    <template v-if="slides.length > 1">
      <button type="button" class="hr-arrow left" aria-label="Previous slide" @click="prev">‹</button>
      <button type="button" class="hr-arrow right" aria-label="Next slide" @click="next">›</button>
    </template>
  </section>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'
import { useLandingStore } from '@/stores/landingStore'
import { resolveImageUrl } from '@/composables/useImageUrl'

defineProps({
  sectionTitle: { type: String, default: '' },
  sectionSubtitle: { type: String, default: '' },
})

const store = useLandingStore()

const defaultEyebrow = 'Rooted in the Himalayas, growing for the future'
const defaultTitle = 'Stronger farms for mountain communities'
const defaultLead = ''

const slides = computed(() => {
  const list = store.getHero || []
  return list.length ? list : [{ id: 'fallback' }]
})

const current = ref(0)
const paused = ref(false)

const pad = (n) => String(n).padStart(2, '0')
const isHash = (l) => typeof l === 'string' && l.startsWith('#')
const linkProps = (l) => (isHash(l) ? { href: l } : { to: l })
// Put a farm photo at public/images/hero/default.jpg to use it for slides without a picture
const background = (s) => ({
  backgroundImage: `url(${s.image ? resolveImageUrl(s.image) : '/images/hero/default.jpg'})`,
})

const previous = ref(-1)
const direction = ref('to-next')

const show = (index, way) => {
  if (index === current.value) return
  previous.value = current.value
  direction.value = way
  current.value = index
}
const next = () => show((current.value + 1) % slides.value.length, 'to-next')
const prev = () => show((current.value - 1 + slides.value.length) % slides.value.length, 'to-prev')

// Fast, small, wave-like snow: each flake gets a deterministic
// position, size, fall speed and a sideways drift that matches the slide direction.
const flakeStyle = (n) => {
  const r = (s) => ((Math.sin(n * s) + 1) / 2)
  return {
    '--x': `${r(12.9898) * 100}%`,                       // start column
    '--drift': `${(r(78.233) - 0.5) * 340}px`,           // strong sideways wave
    '--fall': `${0.45 + r(37.719) * 0.5}s`,              // fast: 0.45–0.95s
    '--delay': `${r(4.1414) * 0.22}s`,
    '--size': `${3 + r(9.31) * 5}px`,                    // small: 3–8px
    '--spin': `${r(22.3) * 360}deg`,
  }
}

// Swipe with a finger, or drag with the mouse
let startX = null
const dragStart = (e) => { startX = e.target.closest('a, button') ? null : e.clientX }
const dragEnd = (e) => {
  if (startX === null || slides.value.length < 2) return
  const moved = e.clientX - startX
  startX = null
  if (Math.abs(moved) > 50) (moved < 0 ? next : prev)()
}
const hover = (e, value) => { if (e.pointerType === 'mouse') paused.value = value }

// Change slide automatically, except while the mouse is over the slider
let timer
const schedule = () => {
  clearTimeout(timer)
  const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  if (!paused.value && !calm && slides.value.length > 1) timer = setTimeout(next, 6500)
}
watch([current, paused, slides], () => {
  if (current.value >= slides.value.length) current.value = 0
  schedule()
})
onMounted(schedule)
onBeforeUnmount(() => clearTimeout(timer))
</script>

<style scoped>
.hr {
  --wheat-c: #e3ac45;
  position: relative;
  display: flex;
  flex-direction: column;
  min-height: clamp(560px, calc(100vh - 76px), 780px);
  overflow: hidden;
  background: #082418;
  color: #fff;
}

.hr-stage {
  flex: 1;
  display: grid;
}

.hr-slide {
  grid-area: 1 / 1;
  display: flex;
  align-items: center;
  opacity: 0;
  visibility: hidden;
  transition: opacity .25s, visibility .25s;
}

.hr-slide.active {
  opacity: 1;
  visibility: visible;
  transition: opacity .6s .25s, visibility 0s .25s;
}

.hr-photo {
  position: absolute;
  inset: 0;
  background-size: cover;
  background-position: center;
  transform: scale(1.08);
  transition: transform 7s ease-out;
}

.active .hr-photo {
  transform: scale(1);
}

.hr-shade {
  position: absolute;
  inset: 0;
  background: linear-gradient(90deg, rgba(6, 24, 15, .93), rgba(6, 24, 15, .7) 50%, rgba(6, 24, 15, .15));
}

.hr-wrap {
  position: relative;
  box-sizing: border-box;
  width: 100%;
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 clamp(20px, 4vw, 32px);
}

.hr-slide .hr-wrap {
  padding-top: 56px;
  padding-bottom: 128px;
}

.hr-copy {
  max-width: 700px;
  border-left: 3px solid var(--wheat-c);
  padding-left: clamp(18px, 3vw, 34px);
}

.hr .hr-eyebrow {
  margin: 0 0 18px;
  color: var(--wheat-c);
  font-size: 15px;
  font-weight: 600;
}

.hr .hr-title {
  margin: 0;
  color: #fff;
  font-family: var(--font-display, Georgia, serif);
  font-size: clamp(30px, 4.4vw, 56px);
  line-height: 1.15;
  text-wrap: balance;
  overflow-wrap: break-word;
}

.hr-title :deep(.accent),
.hr-title :deep(.text-primary) {
  color: var(--wheat-c);
  font-style: italic;
}

.hr .hr-lead {
  margin: 22px 0 0;
  max-width: 54ch;
  color: rgba(255, 255, 255, .85);
  font-size: clamp(16px, 1.5vw, 18px);
  line-height: 1.7;
}

.hr button:focus-visible {
  outline: 2px solid var(--wheat-c);
  outline-offset: 3px;
}

@media (max-width: 760px) {
  .hr {
    min-height: 540px;
  }

  .hr-shade {
    background: rgba(6, 24, 15, .8);
  }

  .hr-slide .hr-wrap {
    padding-top: 40px;
    padding-bottom: 170px;
  }
}

@media (prefers-reduced-motion: reduce) {

  .hr-photo,
  .hr-slide {
    transition: none;
  }
}

/* Scenery, text panel and buttons */
.hr-scene {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
}

.hr-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 28px;
}

.hr .hr-btn {
  padding: 13px 26px;
  border: 1px solid rgba(255, 255, 255, .5);
  border-radius: 999px;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  transition: background .2s, color .2s;
}

.hr .hr-btn:hover {
  background: #fff;
  color: #082418;
}

.hr .hr-btn.primary {
  background: var(--wheat-c);
  border-color: var(--wheat-c);
  color: #082418;
}

.hr .hr-btn.primary:hover {
  background: #f3c66a;
}

@media (max-width: 760px) {
  .hr .hr-btn {
    flex: 1 1 100%;
    text-align: center;
  }

  .hr-slide .hr-wrap {
    padding-bottom: 160px;
  }
}

/* Clear photo: no box, only a soft fade behind the words */
.hr {
  min-height: clamp(520px, calc(100vh - 77px), 720px);
}

.hr .hr-shade {
  background: linear-gradient(90deg, rgba(4, 20, 12, .88) 0%, rgba(4, 20, 12, .68) 38%, rgba(4, 20, 12, .12) 68%, transparent 100%), linear-gradient(0deg, rgba(4, 20, 12, .65), transparent 28%);
}

.hr .hr-copy {
  max-width: 600px;
  border: 0;
  padding: 0;
  text-shadow: 0 2px 12px rgba(0, 0, 0, .45);
}

.hr-copy::before {
  content: "";
  display: block;
  width: 64px;
  height: 4px;
  margin-bottom: 20px;
  border-radius: 4px;
  background: var(--wheat-c);
}

.hr .hr-title {
  font-size: clamp(26px, min(3.1vw, 5.8vh), 42px);
  line-height: 1.2;
}

.hr-slide .hr-wrap {
  padding-top: 36px;
  padding-bottom: 96px;
}

.hr .hr-btn {
  text-shadow: none;
}

@media (max-width: 760px) {
  .hr .hr-shade {
    background: linear-gradient(0deg, rgba(4, 20, 12, .92), rgba(4, 20, 12, .55));
  }

  .hr .hr-title {
    font-size: clamp(25px, 7vw, 34px);
  }

  .hr-slide .hr-wrap {
    padding-bottom: 160px;
  }
}

/* Brand badge for slides without a picture */
.hr-badge {
  position: absolute;
  top: 50%;
  right: max(32px, calc((100% - 1176px) / 2));
  transform: translateY(-58%);
  width: 270px;
  height: 270px;
  box-sizing: border-box;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 16px;
  padding: 30px;
  border-radius: 50%;
  background: rgba(255, 255, 255, .95);
  box-shadow: 0 0 0 12px rgba(255, 255, 255, .22), 0 30px 60px -20px rgba(0, 0, 0, .45);
  text-align: center;
}

.hr-badge img {
  max-width: 170px;
  max-height: 90px;
  object-fit: contain;
}

.hr-badge span {
  color: #133b25;
  font: 700 18px/1.35 var(--font-display, Georgia, serif);
}

/* See-through version on top of a photo */
.hr-badge.glass {
  top: 24px;
  right: 24px;
  transform: none;
  width: 130px;
  height: 130px;
  gap: 6px;
  padding: 14px;
  background: rgba(255, 255, 255, .28);
  box-shadow: 0 0 0 6px rgba(255, 255, 255, .08);
  -webkit-backdrop-filter: blur(3px);
  backdrop-filter: blur(3px);
}

.hr-badge.glass img {
  max-width: 82px;
  max-height: 44px;
}

.hr-badge.glass span {
  font-size: 10px;
}

@media (max-width: 1000px) {
  .hr-badge {
    display: none;
  }
}

/* Slider runs up behind the see-through navbar */
.hr {
  margin-top: -77px;
  min-height: clamp(600px, 100vh, 820px);
}

.hr-slide .hr-wrap {
  padding-top: 113px;
}

.hr-badge.glass {
  top: 101px;
}

@media (max-width: 480px) {
  .hr {
    margin-top: -65px;
  }

  .hr-slide .hr-wrap {
    padding-top: 93px;
  }
}

/* Spinning logo circle and slowly moving pictures */
@media (prefers-reduced-motion: no-preference) {
  .hr-badge {
    animation: hr-turn 6s ease-in-out infinite;
  }

  .hr-badge::after {
    content: "";
    position: absolute;
    inset: -12px;
    border: 3px dashed var(--wheat-c);
    border-radius: 50%;
    animation: hr-ring 14s linear infinite;
  }

  .hr-badge.glass::after {
    inset: -7px;
    border-width: 2px;
  }

  .hr-photo {
    animation: hr-drift 14s ease-in-out infinite alternate;
  }

  .hr-scene {
    animation: hr-scenery 16s ease-in-out infinite alternate;
  }
}

/* one full turn, then a pause so the name can be read */
@keyframes hr-turn {

  0%,
  55% {
    rotate: y 0deg;
  }

  100% {
    rotate: y 360deg;
  }
}

@keyframes hr-ring {
  to {
    transform: rotate(360deg);
  }
}

@keyframes hr-drift {
  from {
    transform: scale(1.08) translate(-2%, 0);
  }

  to {
    transform: scale(1.2) translate(2%, -2%);
  }
}

@keyframes hr-scenery {
  from {
    transform: scale(1.04) translateX(-1.5%);
  }

  to {
    transform: scale(1.12) translateX(1.5%);
  }
}

/* Liquid slide: the new picture flows in from the side */
.hr {
  touch-action: pan-y;
  user-select: none;
  cursor: grab;
}

.hr:active {
  cursor: grabbing;
}

.hr-slide {
  position: relative;
  overflow: hidden;
  transition: none;
}

.hr-slide.active {
  z-index: 2;
  transition: none;
}

.hr-slide.leaving {
  z-index: 1;
  opacity: 1;
  visibility: visible;
}

.hr-slide.leaving .hr-wrap,
.hr-slide.leaving .hr-badge {
  visibility: hidden;
}

@media (prefers-reduced-motion: no-preference) {
  .hr-slide.leaving.to-next {
    animation: hr-push-left 1.9s ease both;
  }

  .hr-slide.leaving.to-prev {
    animation: hr-push-right 1.9s ease both;
  }
}

@keyframes hr-push-left {
  to {
    transform: translateX(-10%);
  }
}

@keyframes hr-push-right {
  to {
    transform: translateX(10%);
  }
}

/* See-through arrows on the sides */
.hr-arrow {
  position: absolute;
  top: 50%;
  z-index: 4;
  width: 52px;
  height: 52px;
  transform: translateY(-50%);
  border-radius: 50%;
  border: 1px solid rgba(255, 255, 255, .3);
  background: rgba(255, 255, 255, .1);
  color: #fff;
  font-size: 30px;
  line-height: 1;
  cursor: pointer;
  -webkit-backdrop-filter: blur(4px);
  backdrop-filter: blur(4px);
  transition: background .2s;
}

.hr-arrow.left {
  left: 18px;
}

.hr-arrow.right {
  right: 18px;
}

.hr-arrow:hover {
  background: rgba(255, 255, 255, .28);
}

.hr-slide .hr-wrap {
  padding-bottom: 56px;
}

@media (max-width: 1400px) {
  .hr-slide .hr-wrap {
    padding-left: 90px;
    padding-right: 90px;
  }
}

@media (max-width: 760px) {
  .hr-arrow {
    width: 34px;
    height: 34px;
    font-size: 22px;
  }

  .hr-arrow.left {
    left: 6px;
  }

  .hr-arrow.right {
    right: 6px;
  }

  .hr-slide .hr-wrap {
    padding-left: 48px;
    padding-right: 48px;
    padding-bottom: 100px;
  }
}

/* ── Gilgit-Baltistan snowfall ─────────────────────────────────
   Fast, small flakes that sweep across the slide in the same
   direction the slide is moving — reads like a wave of snow
   rather than individual particles falling slowly. */
.hr-weather {
  position: absolute;
  inset: 0;
  z-index: 3;
  overflow: hidden;
  pointer-events: none;
  contain: strict;
}

.hr-flake {
  position: absolute;
  top: -6%;
  left: var(--x);
  width: var(--size);
  height: var(--size);
  border-radius: 50%;
  opacity: 0;
  background: radial-gradient(circle at 35% 35%, #fff 55%, rgba(255, 255, 255, .15) 70%);
  box-shadow: 0 0 5px rgba(255, 255, 255, .6);
  will-change: transform, opacity;
}

@media (prefers-reduced-motion: no-preference) {
  .hr-flake {
    animation: hr-snow 0.9s cubic-bezier(.25, .4, .5, 1) var(--delay) both;
  }

  /* Sweep the whole snow layer with the slide, like a wave */
  .hr-weather.to-next {
    animation: hr-sweep-next 1s cubic-bezier(.25, .4, .5, 1) both;
  }

  .hr-weather.to-prev {
    animation: hr-sweep-prev 1s cubic-bezier(.25, .4, .5, 1) both;
  }
}

/* One flake: fast fall, strong sideways drift = wave motion */
@keyframes hr-snow {
  0% {
    opacity: 0;
    transform: translate3d(0, -10px, 0) rotate(0deg) scale(.6);
  }

  10% {
    opacity: 1;
  }

  55% {
    opacity: 1;
    transform: translate3d(calc(var(--drift) * .55), 52vh, 0) rotate(calc(var(--spin) * .5)) scale(1);
  }

  100% {
    opacity: 0;
    transform: translate3d(var(--drift), 112vh, 0) rotate(var(--spin)) scale(.8);
  }
}

/* The weather layer itself sweeps sideways with the slide */
@keyframes hr-sweep-next {
  0% {
    transform: translateX(8%) skewX(-6deg);
    opacity: 0;
  }

  15% {
    opacity: 1;
  }

  100% {
    transform: translateX(-14%) skewX(-2deg);
    opacity: 0;
  }
}

@keyframes hr-sweep-prev {
  0% {
    transform: translateX(-8%) skewX(6deg);
    opacity: 0;
  }

  15% {
    opacity: 1;
  }

  100% {
    transform: translateX(14%) skewX(2deg);
    opacity: 0;
  }
}

/* Soft fade on enter/leave */
.hr-gust-enter-active,
.hr-gust-leave-active {
  transition: opacity .35s ease;
}

.hr-gust-enter-from,
.hr-gust-leave-to {
  opacity: 0;
}

@media (prefers-reduced-motion: reduce) {
  .hr-weather {
    display: none;
  }
}
</style>
