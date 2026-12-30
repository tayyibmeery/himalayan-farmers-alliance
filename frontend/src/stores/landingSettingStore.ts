// frontend/src/stores/landingSettingStore.ts
import { defineStore } from 'pinia';
import api from '@/services/api';

export interface LandingSetting {
  id: number;
  section_key: string;
  section_name: string;
  component_name: string;
  icon: string | null;
  enabled: boolean;
  order: number;
  section_title: string | null;
  section_subtitle: string | null;
  route_path: string | null;
  nav_label: string | null;
  show_in_navbar: boolean;
  show_in_footer: boolean;
  display_options: any;
  created_at: string;
  updated_at: string;
}

export const useLandingSettingStore = defineStore('landingSetting', {
  state: () => ({
    items: [] as LandingSetting[],
    availableSections: {} as Record<string, any>,
    loading: false,
    error: null as string | null,
  }),

  getters: {
    enabledItems: (state) => state.items.filter((i) => i.enabled),
    orderedItems: (state) => [...state.items].sort((a, b) => a.order - b.order),
    navbarItems: (state) =>
      state.items.filter((i) => i.enabled && i.show_in_navbar).sort((a, b) => a.order - b.order),
    footerItems: (state) =>
      state.items.filter((i) => i.enabled && i.show_in_footer).sort((a, b) => a.order - b.order),
    getByKey: (state) => (key: string) => state.items.find((i) => i.section_key === key),
  },

  actions: {
    /** Admin: list all settings */
    async fetchItems() {
      this.loading = true;
      this.error = null;
      try {
        const res = await api.get('/admin/landing-settings');
        this.items = res.data.data;
        this.availableSections = res.data.available_sections || {};
      } catch (e: any) {
        this.error = e.message || 'Failed to fetch landing settings';
        throw e;
      } finally {
        this.loading = false;
      }
    },

    /** Admin: update one setting */
    async updateItem(id: number, data: Partial<LandingSetting>): Promise<LandingSetting> {
      this.loading = true;
      this.error = null;
      try {
        const res = await api.put<LandingSetting>(`/admin/landing-settings/${id}`, data);
        const idx = this.items.findIndex((i) => i.id === id);
        if (idx !== -1) this.items[idx] = res.data.data;
        return res.data.data;
      } catch (e: any) {
        this.error = e.message || 'Failed to update landing setting';
        throw e;
      } finally {
        this.loading = false;
      }
    },

    async bulkUpdate(settings: Partial<LandingSetting>[]): Promise<LandingSetting[]> {
      this.loading = true;
      this.error = null;
      try {
        const res = await api.post('/admin/landing-settings/bulk-update', { settings });
        (res.data.data || []).forEach((updated: LandingSetting) => {
          const idx = this.items.findIndex((i) => i.id === updated.id);
          if (idx !== -1) this.items[idx] = updated;
        });
        return res.data.data;
      } catch (e: any) {
        this.error = e.message || 'Failed to bulk update landing settings';
        throw e;
      } finally {
        this.loading = false;
      }
    },

    async resetSettings() {
      this.loading = true;
      this.error = null;
      try {
        const res = await api.post('/admin/landing-settings/reset');
        this.items = res.data.data;
        return res.data.data;
      } catch (e: any) {
        this.error = e.message || 'Failed to reset landing settings';
        throw e;
      } finally {
        this.loading = false;
      }
    },

    async toggleItem(id: number, enabled: boolean) {
      return this.updateItem(id, { enabled });
    },
    async toggleNavbar(id: number, show_in_navbar: boolean) {
      return this.updateItem(id, { show_in_navbar });
    },
    async toggleFooter(id: number, show_in_footer: boolean) {
      return this.updateItem(id, { show_in_footer });
    },

    async reorderItems(items: { id: number; order: number }[]) {
      const settings = items.map((item) => {
        const existing = this.items.find((i) => i.id === item.id);
        return { ...existing, id: item.id, order: item.order };
      });
      await this.bulkUpdate(settings);
    },

    // ---- public access ----
    // Uses GET /landing-settings which is registered as a public route.
    async fetchPublicSettings() {
      try {
        const res = await api.get('/landing-settings');
        if (Array.isArray(res.data?.data)) return res.data.data;
        return [];
      } catch (e) {
        console.error('Failed to fetch public settings:', e);
        return [];
      }
    },

    // Derived from public settings (no dedicated navbar/footer endpoints)
    async fetchNavbarItems() {
      const all = await this.fetchPublicSettings();
      return all
        .filter((s: any) => s.enabled && s.show_in_navbar)
        .sort((a: any, b: any) => a.order - b.order);
    },

    async fetchFooterItems() {
      const all = await this.fetchPublicSettings();
      return all
        .filter((s: any) => s.enabled && s.show_in_footer)
        .sort((a: any, b: any) => a.order - b.order);
    },
  },
});
