<!-- frontend/src/views/admin/AdminDashboard.vue -->
<template>
  <div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-xs font-medium tracking-wide text-amber-600 dark:text-amber-400">Admin</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-[#14341F] dark:text-white">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
          Content overview
          <span v-if="updatedAt"> · Updated {{ updatedAt }}</span>
        </p>
      </div>
      <button type="button" @click="fetchData" :disabled="loading"
        class="inline-flex items-center gap-2 rounded-lg border border-[#DEDACB] bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition-colors hover:bg-[#F6F4EE] disabled:opacity-60 dark:border-white/10 dark:bg-transparent dark:text-slate-300 dark:hover:bg-white/[0.06]">
        <svg :class="['h-4 w-4', loading ? 'animate-spin' : '']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
        Refresh
      </button>
    </div>

    <!-- Error -->
    <div v-if="error" role="alert"
      class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-400/20 dark:bg-red-400/10 dark:text-red-300">
      <span>{{ error }}</span>
      <button type="button" @click="fetchData" class="font-semibold underline">Try again</button>
    </div>

    <!-- Content Counts Grid -->
    <section class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4" aria-label="Content counts">
      <article v-for="c in cards" :key="c.key"
        class="rounded-2xl border border-[#E7E3D6] bg-white p-5 shadow-sm dark:border-white/10 dark:bg-[#14341F]">
        <div class="flex items-start justify-between gap-3">
          <div class="min-w-0">
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ c.label }}</p>
            <div v-if="initialLoading" class="mt-3 h-8 w-16 animate-pulse rounded-md bg-[#EDEAE0] dark:bg-white/10" />
            <p v-else class="mt-2 text-2xl font-semibold tabular-nums text-[#14341F] dark:text-white">
              {{ c.value }}
            </p>
          </div>
          <span :class="['flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl', c.tile]">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" :d="c.icon" />
            </svg>
          </span>
        </div>
        <router-link :to="c.link"
          class="mt-3 inline-block text-xs font-semibold text-[#14341F] hover:underline dark:text-amber-300">
          Manage →
        </router-link>
      </article>
    </section>

    <!-- Quote Request Stats -->
    <section class="grid grid-cols-2 gap-4 md:grid-cols-5" aria-label="Quote requests">
      <article v-for="q in quoteStatsCards" :key="q.label"
        class="rounded-2xl border border-[#E7E3D6] bg-white p-4 shadow-sm dark:border-white/10 dark:bg-[#14341F]">
        <p class="text-xs text-slate-500 dark:text-slate-400">{{ q.label }}</p>
        <p class="mt-1 text-xl font-semibold tabular-nums text-[#14341F] dark:text-white">
          {{ initialLoading ? '—' : q.value }}
        </p>
      </article>
    </section>

    <!-- Recent Activity + Recent Lists -->
    <div class="grid gap-6 xl:grid-cols-3">
      <!-- Recent Quotes -->
      <section
        class="rounded-2xl border border-[#E7E3D6] bg-white p-5 shadow-sm dark:border-white/10 dark:bg-[#14341F] xl:col-span-1">
        <header class="mb-3 flex items-start justify-between">
          <div>
            <h2 class="text-base font-semibold text-[#14341F] dark:text-white">Recent quote requests</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Last 5 submissions</p>
          </div>
          <router-link to="/admin/quote-requests"
            class="text-sm font-semibold text-[#14341F] hover:underline dark:text-amber-300">View all</router-link>
        </header>
        <div v-if="initialLoading" class="space-y-3">
          <div v-for="i in 5" :key="i" class="h-12 animate-pulse rounded-xl bg-[#F6F4EE] dark:bg-white/[0.04]" />
        </div>
        <ul v-else-if="recentQuotes.length" class="divide-y divide-[#EFEBDF] dark:divide-white/5">
          <li v-for="q in recentQuotes" :key="q.id" class="flex items-center gap-3 py-2.5">
            <span
              class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-[#F1EEE4] text-sm font-semibold text-[#14341F] dark:bg-white/[0.08] dark:text-white">
              {{ (q.name || '?').charAt(0).toUpperCase() }}
            </span>
            <span class="min-w-0 flex-1">
              <span class="block truncate text-sm font-medium text-[#14341F] dark:text-white">{{ q.name }}</span>
              <span class="block truncate text-xs text-slate-500 dark:text-slate-400">
                {{ q.service || 'General inquiry' }}
              </span>
            </span>
            <span :class="['rounded-full px-2 py-0.5 text-xs font-semibold', quoteStatusClass(q.status)]">
              {{ q.status }}
            </span>
          </li>
        </ul>
        <p v-else class="py-8 text-center text-sm text-slate-400 dark:text-slate-500">No quote requests yet</p>
      </section>

      <!-- Recent Blog Posts -->
      <section
        class="rounded-2xl border border-[#E7E3D6] bg-white p-5 shadow-sm dark:border-white/10 dark:bg-[#14341F] xl:col-span-1">
        <header class="mb-3 flex items-start justify-between">
          <div>
            <h2 class="text-base font-semibold text-[#14341F] dark:text-white">Recent blog posts</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Last 5 entries</p>
          </div>
          <router-link to="/admin/blog-posts"
            class="text-sm font-semibold text-[#14341F] hover:underline dark:text-amber-300">View all</router-link>
        </header>
        <div v-if="initialLoading" class="space-y-3">
          <div v-for="i in 5" :key="i" class="h-12 animate-pulse rounded-xl bg-[#F6F4EE] dark:bg-white/[0.04]" />
        </div>
        <ul v-else-if="recentPosts.length" class="divide-y divide-[#EFEBDF] dark:divide-white/5">
          <li v-for="p in recentPosts" :key="p.id" class="py-2.5">
            <p class="truncate text-sm font-medium text-[#14341F] dark:text-white">{{ p.title }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ p.author || 'HFA Team' }}</p>
          </li>
        </ul>
        <p v-else class="py-8 text-center text-sm text-slate-400 dark:text-slate-500">No blog posts yet</p>
      </section>

      <!-- Recent Projects -->
      <section
        class="rounded-2xl border border-[#E7E3D6] bg-white p-5 shadow-sm dark:border-white/10 dark:bg-[#14341F] xl:col-span-1">
        <header class="mb-3 flex items-start justify-between">
          <div>
            <h2 class="text-base font-semibold text-[#14341F] dark:text-white">Recent projects</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400">Last 5 entries</p>
          </div>
          <router-link to="/admin/projects"
            class="text-sm font-semibold text-[#14341F] hover:underline dark:text-amber-300">View all</router-link>
        </header>
        <div v-if="initialLoading" class="space-y-3">
          <div v-for="i in 5" :key="i" class="h-12 animate-pulse rounded-xl bg-[#F6F4EE] dark:bg-white/[0.04]" />
        </div>
        <ul v-else-if="recentProjects.length" class="divide-y divide-[#EFEBDF] dark:divide-white/5">
          <li v-for="p in recentProjects" :key="p.id" class="py-2.5">
            <p class="truncate text-sm font-medium text-[#14341F] dark:text-white">{{ p.title }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              {{ p.sector || 'HFA' }} · {{ p.status_label || 'Ongoing' }}
            </p>
          </li>
        </ul>
        <p v-else class="py-8 text-center text-sm text-slate-400 dark:text-slate-500">No projects yet</p>
      </section>
    </div>

    <!-- Recent Activity Feed -->
    <section class="rounded-2xl border border-[#E7E3D6] bg-white p-5 shadow-sm dark:border-white/10 dark:bg-[#14341F]">
      <header class="mb-4">
        <h2 class="text-base font-semibold text-[#14341F] dark:text-white">Recent activity</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">Latest events across quotes, blog, and projects</p>
      </header>
      <div v-if="initialLoading" class="space-y-3">
        <div v-for="i in 5" :key="i" class="h-12 animate-pulse rounded-xl bg-[#F6F4EE] dark:bg-white/[0.04]" />
      </div>
      <ul v-else-if="activities.length" class="divide-y divide-[#EFEBDF] dark:divide-white/5">
        <li v-for="a in activities" :key="a.key" class="flex items-center gap-3 py-3">
          <span
            :class="['flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full', activityMeta(a.type).tile]">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" :d="activityMeta(a.type).icon" />
            </svg>
          </span>
          <div class="min-w-0 flex-1">
            <p class="truncate text-sm text-[#14341F] dark:text-white" :title="a.message">{{ a.message }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">{{ a.user }}</p>
          </div>
          <time class="flex-shrink-0 text-xs text-slate-400 dark:text-slate-500" :datetime="a.created_at">
            {{ timeAgo(a.created_at) }}
          </time>
        </li>
      </ul>
      <p v-else class="py-8 text-center text-sm text-slate-400 dark:text-slate-500">No recent activity</p>
    </section>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import api from '@/services/api';

const loading = ref(false);
const hasLoaded = ref(false);
const error = ref('');
const updatedAt = ref('');
const data = ref<any>(null);

const initialLoading = computed(() => loading.value && !hasLoaded.value);

const fetchData = async () => {
  loading.value = true;
  error.value = '';
  try {
    const res = await api.get('/admin/dashboard');
    data.value = res.data;
    hasLoaded.value = true;
    updatedAt.value = new Date().toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
  } catch (err: any) {
    console.error('Dashboard fetch error:', err);
    error.value = err.response?.data?.message || 'Failed to load dashboard data';
  } finally {
    loading.value = false;
  }
};

const counts = computed(() => data.value?.counts || {});

const cards = computed(() => [
  { key: 'services', label: 'Services', value: counts.value.services ?? 0, link: '/admin/services', tile: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-400/10 dark:text-emerald-300', icon: 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25' },
  { key: 'projects', label: 'Projects', value: counts.value.projects ?? 0, link: '/admin/projects', tile: 'bg-indigo-50 text-indigo-600 dark:bg-indigo-400/10 dark:text-indigo-300', icon: 'M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5' },
  { key: 'gallery_items', label: 'Gallery', value: counts.value.gallery_items ?? 0, link: '/admin/gallery-items', tile: 'bg-amber-50 text-amber-600 dark:bg-amber-400/10 dark:text-amber-300', icon: 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z' },
  { key: 'blog_posts', label: 'Blog Posts', value: counts.value.blog_posts ?? 0, link: '/admin/blog-posts', tile: 'bg-sky-50 text-sky-600 dark:bg-sky-400/10 dark:text-sky-300', icon: 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10' },
  { key: 'team_members', label: 'Leadership', value: counts.value.team_members ?? 0, link: '/admin/team-members', tile: 'bg-purple-50 text-purple-600 dark:bg-purple-400/10 dark:text-purple-300', icon: 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z' },
  { key: 'faqs', label: 'FAQs', value: counts.value.faqs ?? 0, link: '/admin/faqs', tile: 'bg-teal-50 text-teal-600 dark:bg-teal-400/10 dark:text-teal-300', icon: 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z' },
  { key: 'hero_slides', label: 'Hero Slides', value: counts.value.hero_slides ?? 0, link: '/admin/hero-slides', tile: 'bg-rose-50 text-rose-600 dark:bg-rose-400/10 dark:text-rose-300', icon: 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M12 6.75h.008v.008H12V6.75z' },
  { key: 'users', label: 'Users', value: counts.value.users ?? 0, link: '/admin/users', tile: 'bg-gray-100 text-gray-600 dark:bg-white/[0.08] dark:text-slate-200', icon: 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z' },
]);

const quoteStats = computed(() => data.value?.quote_stats || {});

const quoteStatsCards = computed(() => [
  { label: 'Total quotes', value: quoteStats.value.total ?? 0 },
  { label: 'Pending', value: quoteStats.value.pending ?? 0 },
  { label: 'Contacted', value: quoteStats.value.contacted ?? 0 },
  { label: 'Completed', value: quoteStats.value.completed ?? 0 },
  { label: 'This month', value: quoteStats.value.this_month ?? 0 },
]);

const recentQuotes = computed(() => data.value?.recent_quotes || []);
const recentPosts = computed(() => data.value?.recent_posts || []);
const recentProjects = computed(() => data.value?.recent_projects || []);
const activities = computed(() => data.value?.recent_activities || []);

const quoteStatusClass = (status: string) => {
  const map: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
    contacted: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
    completed: 'bg-[#E3EDD6] text-[#1C4A2B] dark:bg-green-900/30 dark:text-green-400',
  };
  return map[status] || 'bg-gray-100 text-gray-800';
};

const activityMeta = (type: string) => {
  if (type === 'quote') {
    return {
      tile: 'bg-amber-50 text-amber-600 dark:bg-amber-400/10 dark:text-amber-300',
      icon: 'M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z',
    };
  }
  if (type === 'blog') {
    return {
      tile: 'bg-sky-50 text-sky-600 dark:bg-sky-400/10 dark:text-sky-300',
      icon: 'M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z',
    };
  }
  if (type === 'project') {
    return {
      tile: 'bg-indigo-50 text-indigo-600 dark:bg-indigo-400/10 dark:text-indigo-300',
      icon: 'M3.75 5.25h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5m-16.5 4.5h16.5',
    };
  }
  return {
    tile: 'bg-[#F1EEE4] text-[#14341F] dark:bg-white/[0.08] dark:text-slate-200',
    icon: 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
  };
};

const timeAgo = (iso?: string) => {
  if (!iso) return '';
  const seconds = (Date.now() - new Date(iso).getTime()) / 1000;
  if (seconds < 60) return 'Just now';
  const m = Math.floor(seconds / 60);
  if (m < 60) return `${m}m ago`;
  const h = Math.floor(m / 60);
  if (h < 24) return `${h}h ago`;
  const d = Math.floor(h / 24);
  if (d < 7) return `${d}d ago`;
  return new Date(iso).toLocaleDateString('en-GB', { day: '2-digit', month: 'short' });
};

onMounted(fetchData);
</script>
