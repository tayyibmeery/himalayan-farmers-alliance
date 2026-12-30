// src/stores/landingStore.ts
import { defineStore } from 'pinia';
import axios from 'axios';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
  headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
});

export interface FooterSection {
  id: number;
  title: string | null;
  address: string | null;
  phone: string | null;
  email: string | null;
  whatsapp_number: string | null;
  social_icons: Array<{ platform: string; url: string; icon: string }> | null;
  twitter: string | null;
  facebook: string | null;
  youtube: string | null;
  linkedin: string | null;
  copyright: string | null;
  newsletter_text: string | null;
  service_links: Array<{ title: string; url: string }> | null;
  quick_links: Array<{ title: string; url: string }> | null;
  company_links: Array<{ title: string; url: string }> | null;
  status: boolean;
}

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
}

export const useLandingStore = defineStore('landing', {
  state: () => ({
    data: null as any | null,
    loading: false,
    error: null as string | null,
    settings: [] as LandingSetting[],
    publicFooter: null as FooterSection | null,
    sections: {
      hero: [] as any[],
      about: [] as any[],
      services: [] as any[],
      whyus: [] as any[],
      projects: [] as any[],
      gallery: [] as any[],
      team: [] as any[],
      testimonials: [] as any[],
      pricing: [] as any[],
      faq: [] as any[],
      blog: [] as any[],
      contact: [] as any[],
    },
  }),

  actions: {
    async fetchLandingData() {
      this.loading = true;
      this.error = null;
      try {
        const response = await api.get('/landing');
        if (response.data?.success) {
          const d = response.data.data;
          this.data = d;

          this.sections.hero = d.hero || [];
          this.sections.about = d.about || [];
          this.sections.services = d.services || [];
          this.sections.whyus = d.whyus || [];
          this.sections.projects = d.projects || [];
          this.sections.gallery = d.gallery || [];
          this.sections.team = d.team || [];
          this.sections.testimonials = d.testimonials || [];
          this.sections.pricing = d.pricing || [];
          this.sections.faq = d.faq || [];
          this.sections.blog = d.blog || [];
          this.sections.contact = d.contact ? [d.contact] : [];

          if (d.footer) this.publicFooter = d.footer;
        } else {
          this.error = 'Failed to fetch landing data';
        }
      } catch (error: any) {
        this.error = error.message || 'Error fetching landing data';
        console.error('❌ Error fetching landing data:', error);
      } finally {
        this.loading = false;
      }
    },

    async fetchPublicFooter(): Promise<FooterSection | null> {
      try {
        const response = await api.get('/landing/footer');
        if (response.data?.data) {
          this.publicFooter = response.data.data;
          return response.data.data;
        }
        if (response.data) {
          this.publicFooter = response.data;
          return response.data;
        }
        return null;
      } catch (error) {
        console.error('Failed to fetch public footer:', error);
        const defaultFooter: FooterSection = {
          id: 0,
          title: 'Himalayan Farmers Alliance',
          address: 'Gilgit-Baltistan, Pakistan',
          phone: '+92-000-0000000',
          email: 'info@himalayanfarmersalliance.com',
          whatsapp_number: null,
          social_icons: [],
          twitter: null,
          facebook: null,
          youtube: null,
          linkedin: null,
          copyright: `© ${new Date().getFullYear()} Himalayan Farmers Alliance. All rights reserved.`,
          newsletter_text: 'Subscribe for updates on mountain agriculture and value chains.',
          service_links: [
            { title: 'Climate-Resilient Agriculture', url: '#services' },
            { title: 'Technical & Forestry Consultancy', url: '#services' },
            { title: 'Value Chain Development', url: '#services' },
            { title: 'Livestock & Dairy', url: '#services' },
            { title: 'Aquaculture & Processing', url: '#services' },
          ],
          quick_links: [
            { title: 'About Us', url: '#about' },
            { title: 'Services', url: '#services' },
            { title: 'Projects', url: '#projects' },
            { title: 'Gallery', url: '#gallery' },
            { title: 'Blog', url: '#blog' },
            { title: 'Contact', url: '#contact' },
          ],
          company_links: [
            { title: 'Leadership', url: '#team' },
            { title: 'FAQs', url: '#faq' },
          ],
          status: true,
        };
        this.publicFooter = defaultFooter;
        return defaultFooter;
      }
    },

    async fetchSettings() {
      try {
        const response = await api.get('/landing-settings');
        if (response.data?.success) {
          this.settings = response.data.data;
        } else if (Array.isArray(response.data?.data)) {
          this.settings = response.data.data;
        }
      } catch (error) {
        console.error('Failed to fetch landing settings:', error);
      }
    },

    // ---- helpers ----
    isSectionEnabled(key: string): boolean {
      const s = this.settings.find((s) => s.section_key === key);
      return s ? s.enabled : true;
    },
    getSectionTitle(key: string): string {
      return this.settings.find((s) => s.section_key === key)?.section_title || '';
    },
    getSectionSubtitle(key: string): string {
      return this.settings.find((s) => s.section_key === key)?.section_subtitle || '';
    },
    getNavbarItems(): LandingSetting[] {
      return this.settings.filter((s) => s.enabled && s.show_in_navbar).sort((a, b) => a.order - b.order);
    },
    getFooterItems(): LandingSetting[] {
      return this.settings.filter((s) => s.enabled && s.show_in_footer).sort((a, b) => a.order - b.order);
    },
    getEnabledSections(): LandingSetting[] {
      return this.settings.filter((s) => s.enabled).sort((a, b) => a.order - b.order);
    },
  },

  getters: {
    isLoading: (state) => state.loading,
    hasError: (state) => state.error !== null,
    getHero: (state) => state.sections.hero,
    getAbout: (state) => state.sections.about?.[0] || null,
    getAboutAll: (state) => state.sections.about,
    getServices: (state) => state.sections.services,
    getWhyUs: (state) => state.sections.whyus?.[0] || null,
    getWhyUsAll: (state) => state.sections.whyus,
    getProjects: (state) => state.sections.projects,
    getGallery: (state) => state.sections.gallery,
    getTeam: (state) => state.sections.team,
    getTestimonials: (state) => state.sections.testimonials,
    getPricing: (state) => state.sections.pricing,
    getFaq: (state) => state.sections.faq,
    getBlog: (state) => state.sections.blog,
    getContact: (state) => state.sections.contact?.[0] || null,
    getPublicFooter: (state) => state.publicFooter,
  },
});
