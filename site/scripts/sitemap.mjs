// Writes dist/sitemap.xml from the canonical link of every built page. Runs after the build (npm run build).
// The prototype is noindex (Base.astro), so search engines ignore it for now; at launch, drop noindex
// and submit this file. shortcut: no <lastmod>, add it when pages carry a reliable updated date.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const DIST = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../dist');
const urls = [];
const walk = d => {
  for (const e of fs.readdirSync(d, { withFileTypes: true })) {
    const p = path.join(d, e.name);
    if (e.isDirectory()) walk(p);
    else if (e.name.endsWith('.html')) {
      const m = fs.readFileSync(p, 'utf8').match(/<link rel="canonical" href="([^"]+)"/);
      if (!m) { console.error(`${path.relative(DIST, p)}: no canonical link`); process.exit(1); }
      urls.push(m[1]);
    }
  }
};
walk(DIST);
urls.sort();
fs.writeFileSync(path.join(DIST, 'sitemap.xml'), '<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n'
  + urls.map(u => `<url><loc>${u.replace(/&/g, '&amp;')}</loc></url>`).join('\n') + '\n</urlset>\n');
console.log(`Sitemap: ${urls.length} pages.`);
