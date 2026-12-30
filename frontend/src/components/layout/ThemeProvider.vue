<template>
  <slot></slot>
</template>

<script setup lang="ts">
import { ref, provide, onMounted, watch, computed } from 'vue'

type Theme = 'light' | 'dark'

const theme = ref<Theme>('light')
const isInitialized = ref(false)
const isDarkMode = computed(() => theme.value === 'dark')

const toggleTheme = () => {
  theme.value = theme.value === 'light' ? 'dark' : 'light'
}

onMounted(() => {
  let saved: Theme | null = null
  try { saved = localStorage.getItem('theme') as Theme | null } catch { /* storage blocked */ }
  theme.value = saved === 'dark' ? 'dark' : 'light' // light is the default
  isInitialized.value = true
})

watch([theme, isInitialized], ([newTheme, ready]) => {
  if (!ready) return
  try { localStorage.setItem('theme', newTheme) } catch { /* storage blocked */ }
  document.documentElement.classList.toggle('dark', newTheme === 'dark')
})

provide('theme', { isDarkMode, toggleTheme })
</script>

<script lang="ts">
import { inject } from 'vue'

export function useTheme() {
  const theme = inject('theme')
  if (!theme) throw new Error('useTheme must be used within a ThemeProvider')
  return theme
}
</script>
