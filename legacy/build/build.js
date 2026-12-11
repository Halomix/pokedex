// Builds out/index.html: every canvas page rendered statically, routed by hash inside shadow roots.
const {chromium} = require('/opt/node22/lib/node_modules/playwright');
const fs = require('fs'), path = require('path');
const SRC = process.argv[2], OUT = path.join(__dirname, '../out');

const BLOBS = {
  '65259958a4dbf99cacfbac67673254eb': 'logo-navy.png', 'ed2cc25b5869dca29dd1016d0bed2e8f': 'research-white.webp',
  '8399c93fa1d96523e2257982abe27ea2': 'chevron.png', 'e7129e974733f2de00becc875c223a03': 'braid.png',
  '7d8fa9405f1bd3929994499141538921': 'wheat-navy.webp', '2415604254a537c30135e66ccc2e9131': 'nick.jpg',
  '7033e663028c97047d73cdc8edcf8004': 'kms-control-desk.jpg', '45d2c84fa33f62bc50396c411968e63d': 'kms-cameras.jpg',
  'dc475d6a791700100240465df6dbf93d': 'kms-edit-station.jpg', 'ffc817ebbf617cb4e62786b7513ca9e8': 'kms-thumb.jpg',
  'c3daeb4f0e49f0519ca855363682f3cb': 'eq-tricaster.jpg', '09bfa55b8682790973048ba87257155b': 'eq-ptz-camera.jpg',
  'c948acf71348a51e144e955a12a4ee7d': 'eq-audio-mixer.jpg', 'b0103fa57e96bed91caf9ffa63e02975': 'eq-teleprompter.jpg',
  '41f18bd3dbac558c40b144bda1470f1a': 'majumder-portrait.jpg', 'e452882de8eaf0c6b57aaddfdf192b08': 'bccmrl-ribbon.jpg',
  '955fe569c5741ab95a055932e71806ec': 'bccmrl-plaque.jpg', '4adcc721f4f7fb53311ba4fc67d3d3ec': 'bccmrl-group.jpg',
  'b2764d04086f7d468e3f3fc66f93450f': 'majumder-lab.jpg',
};
const HOME_CSS = `
.aud:hover .card-title{text-decoration:underline;text-underline-offset:4px}
.aud:hover .aud-go{text-decoration:underline;text-underline-offset:3px}
.chip{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 16px;background:#FFFFFF;color:#003057;border:1.5px solid #003057;font:600 15px Figtree,Calibri,sans-serif;text-decoration:none}
.chip:hover{background:#ECECEC}
.chip-n{font-weight:400;color:#5C5C5C;font-variant-numeric:tabular-nums}
.chip-all{padding:0 8px;background:transparent;border-color:transparent;color:#005283;text-decoration:underline;text-underline-offset:3px}
.chip-all:hover{background:transparent;color:#003057}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
`;
const ROUTES = {
  'Main.dc.html': 'nick-brown', 'FacilitiesIndex.dc.html': 'facilities', 'FacilityTier1.dc.html': 'micro-analytical-facility',
  'FacilityTier2.dc.html': 'chemistry-labs', 'EquipmentList.dc.html': 'equipment', 'ProjectsIndex.dc.html': 'projects',
  'Project.dc.html': 'what-were-you-wearing', 'DirectoryCard.dc.html': 'card',
  'Majumder.dc.html': 'mousumi-majumder', 'MajumderLab.dc.html': 'breast-cancer-lab',
};

// Runs in the page: fills sc-for / sc-if from renderVals, outermost first so loop items are in scope.
function render(routes) {
  const code = document.querySelector('script[data-dc-script]').textContent;
  const C = new Function('DCLogic', code + '; return Component;')(class {});
  const vals = new C().renderVals() || {};
  const get = (o, p) => p.split('.').reduce((a, k) => a == null ? a : a[k], o);
  const key = el => (el.getAttribute('value') || el.getAttribute('list')).replace(/[{}\s]/g, '');
  const sub = (s, ctx) => s.replace(/\{\{\s*([\w.]+)\s*\}\}/g, (m, p) => { const v = get(ctx, p); return v == null ? '' : String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); });
  function expand(root, ctx) {
    let el;
    while ((el = [...root.querySelectorAll('sc-if,sc-for')].find(e => !e.parentElement.closest('sc-if,sc-for') || !root.contains(e.parentElement.closest('sc-if,sc-for'))))) {
      if (el.tagName === 'SC-IF') { get(ctx, key(el)) ? el.replaceWith(...el.childNodes) : el.remove(); continue; }
      const frag = document.createDocumentFragment(), as = el.getAttribute('as');
      for (const it of get(ctx, key(el)) || []) {
        const t = document.createElement('div'); t.innerHTML = el.innerHTML;
        const c = {...ctx, [as]: it}; expand(t, c); t.innerHTML = sub(t.innerHTML, c); frag.append(...t.childNodes);
      }
      el.replaceWith(frag);
    }
  }
  const root = document.querySelector('x-dc');
  root.querySelectorAll('script').forEach(s => s.remove());
  expand(root, vals); root.innerHTML = sub(root.innerHTML, vals);
  const css = [...document.querySelectorAll('style')].map(s => s.textContent).join('\n');
  root.querySelectorAll('style,link,helmet').forEach(s => s.remove());
  // Drop the grey "Draft / Design sample" note bar: the prototype shows one note of its own.
  const note = root.querySelector('div > div');
  if (note && /^(Draft|Design sample)/.test(note.textContent.trim())) note.remove();
  for (const a of root.querySelectorAll('a[href]')) {
    const [file, anchor] = a.getAttribute('href').split('#');
    if (routes[file]) { a.setAttribute('href', '#' + routes[file]); if (anchor) a.dataset.anchor = anchor; }
  }
  const h = root.querySelector('header');
  if (h) {
    const logo = h.querySelector('a'); if (logo) logo.setAttribute('href', '#home');
    const site = [...h.querySelectorAll('a')].find(a => /site name/i.test(a.textContent));
    if (site) { site.textContent = 'Research'; site.setAttribute('href', '#home'); }
    for (const a of h.querySelectorAll('nav a')) a.setAttribute('href', '#' + a.textContent.trim().toLowerCase());
    // Partner with BU: one extra item at the end of the main menu on every page (the router marks the current one)
    const nav = h.querySelector('nav');
    if (nav) {
      const p = nav.querySelector('a:last-of-type').cloneNode(true);
      p.textContent = 'Partner with BU'; p.setAttribute('href', '#partner'); p.removeAttribute('aria-current');
      p.setAttribute('style', 'color: #404040; text-decoration: none'); nav.append(p);
    }
  }
  return {css, html: root.innerHTML.trim()};
}

(async () => {
  const b = await chromium.launch();
  const pages = {};
  for (const [file, id] of Object.entries(ROUTES)) {
    let src = fs.readFileSync(path.join(SRC, file), 'utf8').replace('<script src="./support.js"></script>', '');
    const tmp = path.join(__dirname, '_' + file + '.html'); fs.writeFileSync(tmp, src);
    const pg = await b.newPage(); await pg.goto('file://' + tmp);
    pages[id] = await pg.evaluate(render, ROUTES); await pg.close();
  }
  await b.close();

  const fix = s => s.replace(/\/_blob\/([0-9a-f]{32})/g, (m, id) => BLOBS[id] ? 'img/' + BLOBS[id] : m)
                    .replace(/\bbody\s*\{/g, ':host{display:block;');
  for (const p of Object.values(pages)) { p.css = fix(p.css); p.html = fix(p.html); }

  // Home and People reuse the Projects page frame (header, footer, styles).
  const pj = pages.projects.html;
  const header = pj.match(/<header[\s\S]*?<\/header>/)[0];
  const tail = pj.slice(pj.indexOf('<footer'));
  const frame = mid => pj.slice(0, pj.indexOf('<header')) + header + mid + tail;
  const tile = (href, title, text) => `<a class="card" href="#${href}" style="display:flex;flex-direction:column;gap:8px;padding:24px 0;border-top:3px solid #003057;text-decoration:none;color:#404040"><span class="card-title" style="font-family:Figtree,Calibri,sans-serif;font-size:24px;color:#003057">${title} &#8250;</span><span style="font-size:18px;line-height:1.45">${text}</span></a>`;
  const PEOPLE = require('./people.js').loadPeople();
  const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
  const tally = {};
  for (const p of PEOPLE) for (const u of p.units) tally[u] = (tally[u] || 0) + 1;
  const fields = Object.entries(tally).sort((a, b) => b[1] - a[1] || a[0].localeCompare(b[0])).slice(0, 8).map(([name, n]) => ({name, n}));
  const nAvail = v => PEOPLE.filter(p => p.avail.includes(v)).length;
  const aud = [
    {title: 'Business and industry', href: '#partner', go: 'Partner with BU', text: 'Bring us a problem. We will connect you with the right researcher, lab or student team.'},
    {title: 'Media', href: '#people?avail=' + encodeURIComponent('Media enquiries'), go: 'See available researchers', text: `Find researchers who take media enquiries. ${nAvail('Media enquiries')} are listed.`},
    {title: 'Students', href: '#people', go: 'Browse researchers', text: 'Find researchers in your field.'},
    {title: 'Researchers and collaborators', href: '#people?avail=Collaboration', go: 'See open collaborators', text: `Find colleagues who are open to collaboration. ${nAvail('Collaboration')} are listed.`},
  ];
  pages.home = {css: pages.projects.css + HOME_CSS, html: frame(`
<section class="on-navy" style="background:#003057;color:#FFFFFF">
<div class="wrap hero-pad" style="max-width:1200px;margin:0 auto;padding:72px 32px 80px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:40px 56px;align-items:center"><div style="display:flex;flex-direction:column;gap:22px">
<h1 class="h1" style="margin:0;font-family:Figtree,Calibri,sans-serif;font-weight:300;font-size:60px;line-height:1.05;max-width:16ch">Work with Brandon University researchers</h1>
<p class="lead" style="margin:0;font-size:24px;line-height:1.4;max-width:40ch;color:#E4E9EF">Find the people, equipment and spaces behind research at BU, and get in touch with them directly.</p>
<form data-go="equipment" class="search-row" style="display:flex;flex-wrap:wrap;gap:8px;max-width:640px;font-family:Figtree,Calibri,sans-serif">
<label for="q" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)">Search</label>
<input id="q" type="search" placeholder="Try &quot;microscope&quot; or a researcher's name" style="flex:1 1 280px;font:16px Figtree,Calibri,sans-serif;padding:12px 14px;border:0;min-height:48px">
<button style="background:#EAAA00;color:#003057;border:0;font:600 15px Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;padding:0 26px;min-height:48px;cursor:pointer">Search</button>
</form></div><figure style="margin:0"><img src="img/kms-control-desk.jpg" alt="The control desk in the Knowledge Mobilization Suite" style="display:block;width:100%;aspect-ratio:4/3;object-fit:cover;border-bottom:6px solid #EAAA00"><figcaption style="margin-top:10px;font:14px Figtree,Calibri,sans-serif;color:#C9D3DF">The Knowledge Mobilization Suite</figcaption></figure></div></section>
<div class="bu-braid"></div>
<main class="wrap main-pad" style="max-width:1200px;margin:0 auto;padding:64px 32px 88px;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr));gap:8px 40px">
${tile('people', 'People', 'Researchers and staff, what they work on and how to reach them.')}
${tile('equipment', 'Equipment', 'Search instruments and tools across campus, from microscopes to recording gear.')}
${tile('facilities', 'Facilities', 'Labs and spaces, with the services they offer to partners and the public.')}
${tile('projects', 'Projects', 'Research under way and recently finished, with the people behind it.')}
</main>
<section class="who" aria-labelledby="who-h" style="background:#F5F5F5">
<div class="wrap main-pad" style="max-width:1200px;margin:0 auto;padding:64px 32px 72px;font-family:Figtree,Calibri,sans-serif">
<h2 id="who-h" class="h2" style="margin:0 0 8px;font-weight:300;font-size:32px;line-height:1.1;color:#003057;letter-spacing:-0.005em">Who are you?</h2>
<p style="margin:0 0 32px;font-family:'Crimson Text',Georgia,serif;font-size:20px;line-height:1.45;color:#404040">Pick the one closest to you and we will take you to the right place.</p>
<ul style="list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr));gap:24px">
${aud.map(a => `<li style="display:flex"><a class="card aud" href="${a.href}" style="flex:1;display:flex;flex-direction:column;gap:10px;padding:22px 24px 12px;background:#FFFFFF;border-top:3px solid #EAAA00;text-decoration:none;color:#404040"><span class="card-title" style="font-size:22px;line-height:1.25;color:#003057">${a.title}</span><span style="font-family:'Crimson Text',Georgia,serif;font-size:18px;line-height:1.45">${a.text}</span><span class="aud-go" style="margin-top:auto;display:inline-flex;align-items:center;min-height:44px;font-size:15px;font-weight:600;color:#005283">${a.go} &#8250;</span></a></li>`).join('')}
</ul>
<h2 id="field-h" class="h2" style="margin:56px 0 16px;font-weight:300;font-size:32px;line-height:1.1;color:#003057;letter-spacing:-0.005em">Browse by field</h2>
<ul style="list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:10px 10px" aria-labelledby="field-h">
${fields.map(f => `<li><a class="chip" href="#people?dept=${encodeURIComponent(f.name)}">${esc(f.name)} <span class="chip-n">${f.n}<span class="sr"> researchers</span></span></a></li>`).join('')}
<li><a class="chip chip-all" href="#people">All departments</a></li>
</ul>
</div></section>`)};
  const PP = require('./people.js').page(frame);
  pages.people = {css: pages.projects.css + PP.css, html: PP.html};
  const PT = require('./partner.js').page(frame);
  pages.partner = {css: pages.projects.css + PP.css.split('\n').filter(l => l.startsWith('.sr{') || l.startsWith('[hidden]')).join('\n') + PT.css, html: PT.html};
  delete pages.card;
  // One <main> per route: wraps hero and content (skip link target); the old content wrapper becomes a div.
  for (const p of Object.values(pages))
    p.html = p.html.replace(/<main\b/g, '<div').replace(/<\/main>/g, '</div>')
      .replace('</header>', '</header><main>').replace('<footer', '</main><footer');

  const shell = fs.readFileSync(path.join(__dirname, 'shell.html'), 'utf8');
  const tpl = Object.entries(pages).map(([id, p]) => `<template id="p-${id}"><style>${p.css}</style>${p.html}</template>`).join('\n');
  const people = JSON.stringify(PP.people).replace(/</g, '\\u003c');
  const client = fs.readFileSync(path.join(__dirname, 'people.client.js'), 'utf8').replace(/<\/script/gi, '<\\/script');
  const pclient = fs.readFileSync(path.join(__dirname, 'partner.client.js'), 'utf8').replace(/<\/script/gi, '<\\/script');
  fs.writeFileSync(path.join(OUT, 'index.html'), shell.replace('<!--PAGES-->', () => tpl).replace('<!--PARTNER-JS-->', () => pclient).replace('<!--PEOPLE-DATA-->', () => people).replace('<!--PEOPLE-JS-->', () => client));
  console.log(Object.keys(pages).join(' '), fs.statSync(path.join(OUT, 'index.html')).size);
})();
