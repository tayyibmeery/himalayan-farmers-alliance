// Himalayan Farmers Alliance - agricultural retheme
// Run from the /frontend folder:  node retheme.mjs
// Tip: commit your work first (git) so you can review the diff.
import fs from 'node:fs';
import path from 'node:path';

const ROOTS = ['src/components', 'src/views', 'src/assets'];
const EXT = new Set(['.vue', '.css']);

// Palette: forest greens + wheat gold on warm cream
//   forest-950 #0D2818   forest-900 #14341F   forest-800 #1C4A2B   forest-700 #2A5F3A
//   leaf #4F8A2E   wheat #E0A93A (kept)   cream #F6F4EE (kept)
const HEX = {
  '#0A1330': '#0D2818', '#0F1B3D': '#14341F', '#16265A': '#1C4A2B', '#1E3170': '#2A5F3A',
  '#070D21': '#081A0F', '#2C8C86': '#4F8A2E', '#1F5F5A': '#2F5E1C',
  '#12141C': '#15201A', '#4B4F5E': '#4A5546', '#565B72': '#55604F', '#5B5F6E': '#55604F',
  '#A8AEC4': '#B7C6B1', '#22242E': '#1E2A22', '#F6F1E4': '#F7F4E6',
};
const RGBA = [ // [r,g,b] old -> new
  [[10, 19, 48], [13, 40, 24]], [[15, 27, 61], [20, 52, 31]],
  [[7, 13, 33], [8, 26, 15]], [[3, 6, 20], [2, 12, 6]],
  [[44, 140, 134], [79, 138, 46]],
];
// Tailwind pieces (Gallery, Projects, ProjectDetails)
const CLASSES = {
  'bg-gray-50': 'bg-[#F6F4EE]', 'text-gray-900': 'text-[#14341F]',
  'bg-green-600': 'bg-[#2A5F3A]', 'border-green-600': 'border-[#2A5F3A]',
  'text-green-700': 'text-[#2A5F3A]', 'bg-green-100': 'bg-[#E3EDD6]',
  'text-green-800': 'text-[#1C4A2B]', 'from-green-100': 'from-[#E3EDD6]',
  'to-emerald-200': 'to-[#C9DDB4]',
};

const esc = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
let changed = 0;

function transform(src) {
  let out = src;
  for (const [a, b] of Object.entries(HEX)) out = out.replace(new RegExp(esc(a) + '(?![0-9A-Fa-f])', 'gi'), b);
  for (const [[r, g, b], [R, G, B]] of RGBA)
    out = out.replace(new RegExp(`rgba\\(\\s*${r}\\s*,\\s*${g}\\s*,\\s*${b}\\s*,`, 'g'), `rgba(${R}, ${G}, ${B},`);
  for (const [a, b] of Object.entries(CLASSES)) out = out.replace(new RegExp(`(?<![\\w-])${esc(a)}(?![\\w-])`, 'g'), b);
  return out;
}

function walk(dir) {
  if (!fs.existsSync(dir)) return;
  for (const f of fs.readdirSync(dir, { withFileTypes: true })) {
    const p = path.join(dir, f.name);
    if (f.isDirectory()) walk(p);
    else if (EXT.has(path.extname(f.name))) {
      const src = fs.readFileSync(p, 'utf8');
      const out = transform(src);
      if (out !== src) { fs.writeFileSync(p, out); changed++; console.log('updated', p); }
    }
  }
}

ROOTS.forEach(walk);
console.log(`\nDone. ${changed} file(s) updated.`);
