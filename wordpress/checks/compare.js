// Text, links and full-page screenshots of the main pages on both sites, at 1440px and 390px. Run by parity.sh.
const { chromium } = require('playwright');
const pages = ['facilities/micro-analytical-facility','facilities/breast-cancer-lab','facilities/knowledge-mobilization-suite','facilities/chemistry-labs','facilities/cassone-lab','facilities/environmental-science-laboratories','facilities/gulliver-astronomical-observatory','facilities/laboratory-for-applied-research-in-resource-geology','facilities/lorne-watson-recital-hall','facilities/ribosome-assembly-lab','facilities/nursing-skills-and-simulation-lab','facilities/','projects/what-were-you-wearing','people/nick-brown','equipment'];
const out = process.argv[2];  // screenshots: <page>-<d|m>-<a|w>.png (Astro, WordPress)
(async () => {
  const b = await chromium.launch();
  for (const [w, tag] of [[1440,'d'],[390,'m']]) {
    const p = await b.newPage({ viewport: { width: w, height: 900 } });
    for (const id of pages) {
      const r = {};
      for (const [k, url] of [['a', `http://localhost:4321/pokedex/${id}/`], ['w', `http://127.0.0.1:8080/${id}/`]]) {
        await p.goto(url, { waitUntil: 'networkidle' });
        r[k] = await p.evaluate(() => ({ text: document.body.innerText, links: [...document.querySelectorAll('a')].map(a => a.getAttribute('href').replace(/^\/pokedex/, '').replace(/^http:\/\/127\.0\.0\.1:8080/, '').replace(/\/wp-content\/uploads\/[\d/]+/, '/img/').replace(/\/wp-content\/themes\/[^/]+\/assets\//, '/')) }));
        await p.screenshot({ path: `${out}/${id.replace('/','_')}-${tag}-${k}.png`, fullPage: true });
      }
      const same = r.a.text === r.w.text, links = JSON.stringify(r.a.links) === JSON.stringify(r.w.links);
      console.log(tag, id, 'text', same ? 'same' : 'DIFF', 'links', links ? 'same' : 'DIFF');
      if (!links && tag === 'd') { const d = r.a.links.map((x, i) => x !== r.w.links[i] ? x + ' | ' + r.w.links[i] : null).filter(Boolean); console.log('  ', d.slice(0, 4)); }
    }
  }
  await b.close();
})();
