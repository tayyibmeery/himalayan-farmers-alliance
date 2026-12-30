/** Resolves an image path coming from the API into a full URL. */
export function resolveImageUrl(path?: string | null): string {
  if (!path) return ''
  if (/^https?:\/\//i.test(path)) return path
  const base = (import.meta.env.VITE_BASE_URL as string) || 'https://hfagb.com'
  if (path.startsWith('/storage/')) return `${base}${path}`
  if (path.startsWith('storage/')) return `${base}/${path}`
  if (path.startsWith('/')) return `${base}${path}`
  return `${base}/storage/${path}`
}

export function getInitials(name?: string | null): string {
  if (!name) return '?'
  return name.split(' ').filter(Boolean).map((w) => w[0]).join('').toUpperCase().slice(0, 2)
}
