/**
 * Builds assets/js/icons.js: only the Lucide icons the theme uses, instead of
 * the full library from the unpkg CDN. Run with `npm run build:icons` (part of
 * `npm run build`) after adding a new data-lucide icon to a template.
 *
 * Icon names are collected from:
 *   - data-lucide="name" in PHP/JS files
 *   - quoted names on lines that mention "icon" (e.g. 'icon' => 'truck'), which
 *     covers icons chosen in PHP arrays
 * It exposes window.lucide.createIcons() so assets/js/main.js keeps working.
 */
import { readFileSync, readdirSync, statSync, writeFileSync, mkdirSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { build } from 'esbuild';
import * as lucide from 'lucide';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const skip = new Set(['node_modules', '.git', 'scripts']);
const files = [];
(function walk(dir) {
  for (const name of readdirSync(dir)) {
    const p = join(dir, name);
    if (skip.has(name)) continue;
    if (statSync(p).isDirectory()) walk(p);
    else if (/\.(php|js)$/.test(name) && !p.endsWith(join('assets', 'js', 'icons.js'))) files.push(p);
  }
})(root);

const pascal = (s) => s.replace(/(^|-)([a-z0-9])/g, (_, __, c) => c.toUpperCase());
const literal = new Set();
const fromIconLines = new Set();
for (const f of files) {
  const src = readFileSync(f, 'utf8');
  for (const m of src.matchAll(/data-lucide="([a-z0-9-]+)"/g)) literal.add(m[1]);
  for (const line of src.split('\n')) {
    if (!/icon/i.test(line)) continue;
    for (const m of line.matchAll(/'([a-z0-9-]+)'/g)) fromIconLines.add(m[1]);
  }
}

const used = new Map();
for (const name of literal) {
  if (!lucide[pascal(name)]) console.warn(`warning: unknown Lucide icon "${name}"`);
  else used.set(name, pascal(name));
}
for (const name of fromIconLines) if (lucide[pascal(name)]) used.set(name, pascal(name));

const names = [...new Set(used.values())].sort();
const entry = `import { createIcons, ${names.join(', ')} } from 'lucide';
const icons = { ${names.join(', ')} };
window.lucide = { createIcons: (opts = {}) => createIcons({ ...opts, icons }) };
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => window.lucide.createIcons());
else window.lucide.createIcons();
`;
const out = join(root, 'assets', 'js', 'icons.js');
mkdirSync(dirname(out), { recursive: true });
await build({
  stdin: { contents: entry, resolveDir: root, loader: 'js' },
  bundle: true, minify: true, format: 'iife', target: 'es2018', outfile: out,
  banner: { js: `/* Lucide icons subset (ISC License), built by scripts/build-icons.mjs: ${names.length} icons */` },
});
console.log(`assets/js/icons.js: ${names.length} icons, ${statSync(out).size} bytes`);
