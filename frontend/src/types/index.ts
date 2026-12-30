// src/types/index.ts

export interface PaginatedResponse<T> {
  current_page: number;
  data: T[];
  first_page_url: string;
  from: number;
  last_page: number;
  last_page_url: string;
  links: any[];
  next_page_url: string | null;
  path: string;
  per_page: number;
  prev_page_url: string | null;
  to: number;
  total: number;
}

export interface User {
  id: number;
  name: string;
  email: string;
  avatar?: string;
  phone: string | null;
  address: string | null;
  role: 'user' | 'admin';
  status: 'pending' | 'verified' | 'approved';
  bio?: string | null;
  country?: string | null;
  postal_code?: string | null;
  tax_id?: string | null;
  created_at: string;
  updated_at: string;
}

export interface GalleryItem {
  id: number;
  title: string;
  description: string | null;
  image: string | null;
  image_url?: string | null;
  category: string | null;
  location: string | null;
  taken_at: string | null;
  order: number;
  status: boolean;
  created_at: string;
  updated_at: string;
}

export interface Project {
  id: number;
  title: string;
  slug: string;
  excerpt: string | null;
  content: string | null;
  image: string | null;
  image_url?: string | null;
  sector: string | null;
  location: string | null;
  status_label: string | null;
  client: string | null;
  partners: string | null;
  duration: string | null;
  budget: number | null;
  currency: string | null;
  highlights: string[] | null;
  outcomes: string[] | null;
  gallery: string[] | null;
  gallery_urls?: string[];
  start_date: string | null;
  end_date: string | null;
  order: number;
  featured: boolean;
  status: boolean;
  created_at: string;
  updated_at: string;
}

export interface ColumnDefinition {
  key: string;
  label: string;
  sortable?: boolean;
  format?: (value: any) => string;
}
