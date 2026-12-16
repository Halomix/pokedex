// Titles, descriptions and preview tags on every page, Astro against WordPress. Run by parity.sh.
const fs = require('fs');
const pages = require('./pages')();
const pick = h => {
  const g = re => (h.match(re) || [])[1] || '';
  const img = g(/<meta property="og:image" content="([^"]+)"/);
  return { title: g(/<title>([^<]*)<\/title>/), desc: g(/<meta name="description" content="([^"]*)"/), ogt: g(/<meta property="og:title" content="([^"]*)"/),
    ogd: g(/<meta property="og:description" content="([^"]*)"/), img: img.split('/').pop().replace(/-\d+x\d+(?=\.)/, ''), canon: !!g(/<link rel=["']canonical["'] href=["']([^"']+)/), tw: /twitter:card/.test(h),
    n: (h.match(/<link rel=["']canonical/g) || []).length };
};
const norm = s => s.replace(/&#0?39;|&#x27;/g, "'").replace(/&amp;|&#0?38;/g, '&').replace(/&#8211;/g, '–').replace(/&quot;|&#034;/g, '"');
(async () => {
  let bad = 0;
  for (const p of pages) {
    const a = pick(await (await fetch('http://localhost:4321/pokedex/' + p)).text());
    const w = pick(await (await fetch('http://127.0.0.1:8080/' + p)).text());
    for (const k of Object.keys(a)) if (norm(String(a[k])) !== norm(String(w[k]))) { bad++; console.log(p || '/', k, JSON.stringify(a[k]).slice(0, 90), '|', JSON.stringify(w[k]).slice(0, 90)); }
    if (!a.desc || !a.canon || a.n !== 1) console.log('MISSING', p, a);
  }
  console.log('pages', pages.length, 'mismatches', bad);
})();
