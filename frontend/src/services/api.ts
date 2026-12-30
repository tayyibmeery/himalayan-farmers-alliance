// frontend/src/services/api.ts
import axios from 'axios';
import { useToast } from '@/composables/useToast';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || '/api',
  headers: { Accept: 'application/json' },
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) config.headers.Authorization = `Bearer ${token}`;

  // Only set Content-Type when it's not FormData
  if (!(config.data instanceof FormData)) {
    config.headers['Content-Type'] = 'application/json';
  }
  return config;
});

api.interceptors.response.use(
  (res) => res,
  (err) => {
    const url = err.config?.url || '';
    const isAuthEndpoint = url.includes('/login') || url.includes('/register') || url.includes('/logout');
    const isCrud = ['post', 'put', 'patch', 'delete'].includes((err.config?.method || '').toLowerCase());
    const skipToast = err.config?.headers?.['X-Skip-Error-Toast'] === 'true';

    if (!isAuthEndpoint && !isCrud && !skipToast) {
      const toast = useToast();
      let message = err.response?.data?.message || err.message || 'Something went wrong. Please try again.';

      if (err.response?.status === 422) {
        const errors = err.response?.data?.errors;
        if (errors) {
          const first = Object.values(errors)[0];
          message = Array.isArray(first) ? first[0] : (first as string) || message;
        }
      } else if (err.response?.status === 404) {
        message = 'Resource not found.';
      } else if (err.response?.status === 500) {
        message = 'Server error. Please try again later.';
      } else if (err.code === 'ECONNABORTED' || err.message === 'Network Error') {
        message = 'Network error. Please check your connection.';
      }

      if (err.response?.status !== 401) toast.error(message);
    }

    if (err.response?.status === 401) {
      const path = window.location.pathname;
      if (!path.includes('/signin') && !path.includes('/signup') && path !== '/' && !path.startsWith('/projects/')) {
        localStorage.removeItem('token');
        window.location.href = '/signin';
      }
    }

    return Promise.reject(err);
  }
);

export default api;
