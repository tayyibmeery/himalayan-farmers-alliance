// NEW FILE: shared, HTML-safe markdown renderer used by BlogDetails and ProjectDetails.
const esc = (s: string) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')

const inline = (t: string) =>
  t
    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
    .replace(/(^|[\s(])\*(?!\s)(.+?)\*(?=[\s).,!?]|$)/g, '$1<em>$2</em>')
    .replace(
      /\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g,
      '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>'
    )

export function renderMarkdown(md?: string | null): string {
  if (!md) return ''
  let html = ''
  let list: 'ul' | 'ol' | null = null
  let para: string[] = []

  const flushP = () => {
    if (para.length) html += `<p>${inline(para.join(' '))}</p>`
    para = []
  }
  const closeList = () => {
    if (list) html += `</${list}>`
    list = null
  }
  const openList = (t: 'ul' | 'ol') => {
    if (list !== t) {
      closeList()
      html += `<${t}>`
      list = t
    }
  }

  for (const raw of esc(md).split(/\r?\n/)) {
    const line = raw.trim()
    let m: RegExpMatchArray | null
    if (!line) { flushP(); closeList(); continue }
    if ((m = line.match(/^(#{1,3})\s+(.*)$/))) {
      flushP(); closeList()
      const level = Math.min(m[1].length + 1, 4)
      html += `<h${level}>${inline(m[2])}</h${level}>`
    } else if ((m = line.match(/^[-*]\s+(.*)$/))) {
      flushP(); openList('ul'); html += `<li>${inline(m[1])}</li>`
    } else if ((m = line.match(/^\d+[.)]\s+(.*)$/))) {
      flushP(); openList('ol'); html += `<li>${inline(m[1])}</li>`
    } else if ((m = line.match(/^&gt;\s?(.*)$/))) {
      flushP(); closeList(); html += `<blockquote>${inline(m[1])}</blockquote>`
    } else {
      closeList(); para.push(line)
    }
  }
  flushP(); closeList()
  return html
}

export const readingTime = (md?: string | null) =>
  Math.max(1, Math.round((md || '').split(/\s+/).filter(Boolean).length / 200))
