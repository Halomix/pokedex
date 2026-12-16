// Accessibility and phone sweep of every built page (design stage D6): axe (WCAG 2.2 AA and best practice),
// sideways scroll at 320px, tap targets under 24px, alt text, keyboard focus. Needs the Astro preview on 4321:
//   (cd site && npx astro preview --port 4321 &) ; node wordpress/checks/sweep.js
// Known and accepted: checkboxes are 20px inside 44px labels; one long alt text on the Breast Cancer Lab page.
const { chromium } = require('playwright'); const fs = require('fs');
const axeSrc = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
const pages = require('./pages')();
const BASE = process.argv[2] || 'http://localhost:4321/pokedex/';
(async () => {
  const b = await chromium.launch(); const out = {};
  const add = (k, v) => (out[k] ??= []).push(v);
  for (const [w, h, tag] of [[1280, 900, 'desk'], [320, 700, 'phone']]) {
    const p = await b.newPage({ viewport: { width: w, height: h } });
    for (const pg of pages) {
      await p.goto(BASE + pg, { waitUntil: 'networkidle' });
      await p.addScriptTag({ content: axeSrc });
      const v = await p.evaluate(async () => (await axe.run({ runOnly: ['wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa', 'best-practice'] })).violations.map(v => `${v.id} x${v.nodes.length}: ${v.nodes.slice(0, 2).map(n => n.target.join(' ')).join(' | ')}`));
      v.forEach(x => add('axe ' + tag, `${pg || '/'} ${x}`));
      const r = await p.evaluate(() => {
        const res = {};
        res.overflow = document.documentElement.scrollWidth > innerWidth ? document.documentElement.scrollWidth : 0;
        // elements sticking out past the viewport
        res.wide = [...document.querySelectorAll('body *')].filter(e => { const r = e.getBoundingClientRect(); return r.width && r.right > innerWidth + 1 && getComputedStyle(e).position !== 'fixed'; }).slice(0, 3).map(e => e.tagName + '.' + e.className + ' "' + (e.textContent || '').trim().slice(0, 30) + '"');
        // tap targets smaller than 24x24 (WCAG 2.5.8), ignoring links inside running text
        res.small = [...document.querySelectorAll('a[href],button,input,select,summary')].filter(e => {
          const r = e.getBoundingClientRect(); if (!r.width) return false;
          const inline = e.tagName === 'A' && getComputedStyle(e).display === 'inline' && /P|LI|SPAN|DD/.test(e.parentElement.tagName) && e.parentElement.textContent.trim().length > e.textContent.trim().length + 5;
          return !inline && (r.width < 24 || r.height < 24);
        }).slice(0, 4).map(e => `${e.tagName} "${(e.textContent || e.value || '').trim().slice(0, 25)}" ${Math.round(e.getBoundingClientRect().width)}x${Math.round(e.getBoundingClientRect().height)}`);
        res.alts = [...document.images].filter(i => i.alt && (/\.(jpe?g|png|webp)$/i.test(i.alt) || /^(image|photo|picture)( of)?\b/i.test(i.alt) || i.alt.length > 180)).map(i => i.alt.slice(0, 60));
        res.noalt = [...document.images].filter(i => !i.hasAttribute('alt')).map(i => i.src.split('/').pop());
        return res;
      });
      if (r.overflow) add('overflow ' + tag, `${pg || '/'} scrollWidth ${r.overflow}: ${r.wide.join(' ; ')}`);
      if (r.small.length) add('small targets ' + tag, `${pg || '/'} ${r.small.join(' ; ')}`);
      if (r.alts.length) add('alt quality', `${pg || '/'} ${r.alts.join(' ; ')}`);
      if (r.noalt.length) add('no alt', `${pg || '/'} ${r.noalt.join(' ; ')}`);
      if (tag === 'desk') {
        // keyboard: tab through, record focus with no visible indicator
        await p.evaluate(() => document.activeElement?.blur());
        const bad = new Set(); let prevY = -1, jumps = 0;
        for (let i = 0; i < 80; i++) {
          await p.keyboard.press('Tab');
          const f = await p.evaluate(() => {
            const e = document.activeElement; if (!e || e === document.body) return null;
            const s = getComputedStyle(e);
            const vis = (s.outlineStyle !== 'none' && parseFloat(s.outlineWidth) > 0) || s.boxShadow !== 'none';
            return { vis, d: e.tagName + ' "' + (e.textContent || e.getAttribute('aria-label') || '').trim().slice(0, 25) + '"', hidden: e.getBoundingClientRect().width === 0 };
          });
          if (!f) break;
          if (!f.vis) bad.add(f.d);
          if (f.hidden) add('focus on hidden', `${pg || '/'} ${f.d}`);
        }
        if (bad.size) add('focus not visible', `${pg || '/'} ${[...bad].slice(0, 4).join(' ; ')}${bad.size > 4 ? ` (+${bad.size - 4})` : ''}`);
      }
    }
    await p.close();
  }
  for (const [k, v] of Object.entries(out)) { console.log(`\n## ${k} (${v.length})`); v.forEach(x => console.log('  ' + x)); }
  if (!Object.keys(out).length) console.log('nothing found');
  await b.close();
})();
