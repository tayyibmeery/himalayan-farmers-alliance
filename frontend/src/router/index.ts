import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/authStore';
import AdminLayout from '@/components/layout/AdminLayout.vue';
import UserLayout from '@/views/user/layouts/UserLayout.vue';

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  scrollBehavior(to, from, savedPosition) {
    return savedPosition || { left: 0, top: 0 };
  },
  routes: [
    {
      path: '/',
      name: 'Landing',
      component: () => import('@/views/Landing.vue'),
      meta: { title: 'Himalayan Farmers Alliance — Agriculture, Forestry, Livestock & Aquaculture', public: true },
    },
    { path: '/landing', redirect: '/' },

    // ================= PUBLIC DETAIL PAGES =================
    {
      path: '/projects/:slug',
      name: 'ProjectDetails',
      component: () => import('@/views/ProjectDetails.vue'),
      meta: { title: 'Project Details', public: true },
    },
    {
      path: '/blog/:slug',
      name: 'BlogDetails',
      component: () => import('@/views/BlogDetails.vue'),
      meta: { title: 'Blog Post', public: true },
    },

    // ================= AUTH =================
    {
      path: '/signin',
      name: 'Signin',
      component: () => import('@/views/Auth/Signin.vue'),
      meta: { title: 'Sign In', guestOnly: true },
    },
    {
      path: '/signup',
      name: 'Signup',
      component: () => import('@/views/Auth/Signup.vue'),
      meta: { title: 'Sign Up', guestOnly: true },
    },
    {
      path: '/error-404',
      name: '404 Error',
      component: () => import('@/views/Errors/FourZeroFour.vue'),
      meta: { title: '404 Error' },
    },

    // Redirects
    {
      path: '/profile',
      redirect: () => {
        const auth = useAuthStore();
        return auth.isAdmin ? '/admin/profile' : '/user/profile';
      },
    },
    {
      path: '/settings',
      redirect: () => {
        const auth = useAuthStore();
        return auth.isAdmin ? '/admin/settings' : '/user/settings';
      },
    },

    // ================= USER =================
    {
      path: '/user',
      component: UserLayout,
      meta: { requiresAuth: true, role: 'user' },
      children: [
        {
          path: 'dashboard',
          name: 'UserDashboard',
          component: () => import('@/views/user/dashboard/UserDashboard.vue'),
          meta: { title: 'Dashboard' },
        },
        {
          path: 'profile',
          name: 'UserProfile',
          component: () => import('@/views/user/profile/UserProfile.vue'),
          meta: { title: 'Profile' },
        },
        {
          path: 'settings',
          name: 'UserSettings',
          component: () => import('@/views/user/profile/UserProfileSettings.vue'),
          meta: { title: 'Settings' },
        },
      ],
    },

    // ================= ADMIN =================
    {
      path: '/admin',
      component: AdminLayout,
      meta: { requiresAuth: true, role: 'admin' },
      children: [
        // Dashboard
        {
          path: 'dashboard',
          name: 'AdminDashboard',
          component: () => import('@/views/admin/AdminDashboard.vue'),
          meta: { title: 'Admin Dashboard' },
        },
        // Profile & Settings
        {
          path: 'profile',
          name: 'AdminProfile',
          component: () => import('@/views/admin/profile/AdminProfile.vue'),
          meta: { title: 'Profile' },
        },
        {
          path: 'settings',
          name: 'AdminSettings',
          component: () => import('@/views/admin/profile/AdminProfileSettings.vue'),
          meta: { title: 'Settings' },
        },
        // Users
        {
          path: 'users',
          name: 'AdminUsers',
          component: () => import('@/views/admin/Users.vue'),
          meta: { title: 'Users' },
        },

        // ================= LANDING CONTENT MODULES =================
        {
          path: 'hero-slides',
          name: 'AdminHeroSlides',
          component: () => import('@/views/admin/HeroSlides.vue'),
          meta: { title: 'Hero Slides' },
        },
        {
          path: 'about-sections',
          name: 'AdminAboutSections',
          component: () => import('@/views/admin/AboutSections.vue'),
          meta: { title: 'About Sections' },
        },
        {
          path: 'services',
          name: 'AdminServices',
          component: () => import('@/views/admin/Services.vue'),
          meta: { title: 'Services' },
        },
        {
          path: 'why-us-sections',
          name: 'AdminWhyUsSections',
          component: () => import('@/views/admin/WhyUsSections.vue'),
          meta: { title: 'Why Us Sections' },
        },
        {
          path: 'projects',
          name: 'AdminProjects',
          component: () => import('@/views/admin/Projects.vue'),
          meta: { title: 'Projects' },
        },
        {
          path: 'gallery-items',
          name: 'AdminGalleryItems',
          component: () => import('@/views/admin/GalleryItems.vue'),
          meta: { title: 'Gallery' },
        },
        {
          path: 'partners',
          name: 'AdminPartners',
          component: () => import('@/views/admin/Partners.vue'),
          meta: { title: 'Partners' },
        },
        {
          path: 'team-members',
          name: 'AdminTeamMembers',
          component: () => import('@/views/admin/TeamMembers.vue'),
          meta: { title: 'Leadership / Team' },
        },
        {
          path: 'testimonials',
          name: 'AdminTestimonials',
          component: () => import('@/views/admin/Testimonials.vue'),
          meta: { title: 'Testimonials' },
        },
        {
          path: 'pricing-plans',
          name: 'AdminPricingPlans',
          component: () => import('@/views/admin/PricingPlans.vue'),
          meta: { title: 'Engagement Models' },
        },
        {
          path: 'faqs',
          name: 'AdminFaqs',
          component: () => import('@/views/admin/Faqs.vue'),
          meta: { title: 'FAQs' },
        },
        {
          path: 'blog-posts',
          name: 'AdminBlogPosts',
          component: () => import('@/views/admin/BlogPosts.vue'),
          meta: { title: 'Blog Posts' },
        },
        {
          path: 'blog-comments',
          name: 'AdminBlogComments',
          component: () => import('@/views/admin/BlogComments.vue'),
          meta: { title: 'Blog Comments' },
        },
        {
          path: 'contact-sections',
          name: 'AdminContactSections',
          component: () => import('@/views/admin/ContactSections.vue'),
          meta: { title: 'Contact Sections' },
        },
        {
          path: 'footer-sections',
          name: 'AdminFooterSections',
          component: () => import('@/views/admin/FooterSections.vue'),
          meta: { title: 'Footer Sections' },
        },
        {
          path: 'quote-requests',
          name: 'AdminQuoteRequests',
          component: () => import('@/views/admin/QuoteRequests.vue'),
          meta: { title: 'Quote Requests' },
        },
        {
          path: 'landing-settings',
          name: 'AdminLandingSettings',
          component: () => import('@/views/admin/LandingSettings.vue'),
          meta: { title: 'Landing Settings' },
        },
        // ✅ NEW — Social Links CRUD
        {
          path: 'social-links',
          name: 'AdminSocialLinks',
          component: () => import('@/views/admin/SocialLinks.vue'),
          meta: { title: 'Social Links' },
        },
      ],
    },

    // Catch-all
    {
      path: '/:pathMatch(.*)*',
      name: 'NotFound',
      component: () => import('@/views/Errors/FourZeroFour.vue'),
      meta: { title: '404' },
    },
  ],
});

// ================= NAVIGATION GUARD =================
router.beforeEach(async (to, from, next) => {
  document.title = `${to.meta.title || 'Himalayan Farmers Alliance'} | Himalayan Farmers Alliance`;

  const auth = useAuthStore();

  if (auth.token && !auth.user) {
    try {
      await auth.fetchUser();
    } catch {
      await auth.logout();
      next('/');
      return;
    }
  }

  const requiresAuth = to.matched.some((record) => record.meta.requiresAuth);
  const requiredRole = to.matched.find((record) => record.meta.role)?.meta.role;
  const isGuestOnly = to.meta.guestOnly === true;
  const isPublic =
    to.path === '/' ||
    to.path === '/landing' ||
    to.path.startsWith('/projects/') ||
    to.path.startsWith('/blog/') ||
    to.meta.public === true;

  if (requiresAuth) {
    if (!auth.isAuthenticated) {
      next({ path: '/', query: { redirect: to.fullPath } });
      return;
    }
    if (requiredRole && auth.user?.role !== requiredRole) {
      next(auth.isAdmin ? '/admin/dashboard' : '/user/dashboard');
      return;
    }
  }

  if (isGuestOnly) {
    if (auth.isAuthenticated) {
      next(auth.isAdmin ? '/admin/dashboard' : '/user/dashboard');
      return;
    }
    next();
    return;
  }

  if (to.path.startsWith('/admin') && auth.isAuthenticated && !auth.isAdmin) {
    next('/user/dashboard');
    return;
  }

  if (to.meta.role === 'user' && auth.isAdmin) {
    next('/admin/dashboard');
    return;
  }

  next();
});

export default router;
