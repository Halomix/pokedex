#!/usr/bin/env node
// "Fill it in once, use it everywhere": reads content/records.csv and
//   1. writes each person/facility into the website page sources (between /*records:start*/ ... /*records:end*/)
//   2. writes a one-page printable flyer for every row that has a page_url: docs/flyers/<id>.html and <id>.pdf
//      (rows without a page_url, such as the researcher directory, only get a flyer with --all-flyers)
//   3. exports loadRecords() so the website build can feed the People directory from the same list
//
// Usage: node pipeline/records.js [--pages <folder of .dc.html pages>] [--csv <file>] [--out <flyer folder>] [--no-flyers] [--all-flyers]
const fs = require('fs'), path = require('path');
const ROOT = path.join(__dirname, '..');
const arg = (k, d) => { const i = process.argv.indexOf(k); return i > -1 ? process.argv[i + 1] : d; };
const CSV = path.resolve(arg('--csv', path.join(ROOT, 'content/records.csv')));
const OUT = path.resolve(arg('--out', path.join(ROOT, 'docs/flyers')));
const PAGES = arg('--pages', process.env.RECORDS_PAGES || '');

// Which page gets which row. "rec" = one row; "recs" = several rows keyed by id.
const PAGE_MAP = {
  'Main.dc.html': { ids: ['nick-brown'], single: true, profile: true },
  'FacilityTier1.dc.html': { ids: ['maf'], single: true, facility: true },
  'Majumder.dc.html': { ids: ['mousumi-majumder'], single: true, profile: true },
  'MajumderLab.dc.html': { ids: ['breast-cancer-lab'], single: true, facility: true },
  'FacilitiesIndex.dc.html': { ids: ['kms', 'maf'], single: false },
};
const SOCIAL = [['linkedin', 'LinkedIn'], ['instagram', 'Instagram'], ['x', 'X'], ['youtube', 'YouTube'], ['orcid', 'ORCID']];
const URL_COLS = ['website', 'instagram', 'linkedin', 'x', 'youtube', 'orcid', 'google_scholar', 'researchgate', 'page_url'];

function parseCSV(text) {
  text = text.replace(/^﻿/, '');
  const rows = []; let row = [], f = '', q = false;
  for (let i = 0; i < text.length; i++) {
    const c = text[i];
    if (q) { if (c === '"') { if (text[i + 1] === '"') { f += '"'; i++; } else q = false; } else f += c; }
    else if (c === '"') q = true;
    else if (c === ',') { row.push(f); f = ''; }
    else if (c === '\n' || c === '\r') { if (c === '\r' && text[i + 1] === '\n') i++; row.push(f); f = ''; rows.push(row); row = []; }
    else f += c;
  }
  if (f !== '' || row.length) { row.push(f); rows.push(row); }
  return rows.filter(r => r.some(x => x.trim() !== ''));
}
// Columns that only the People directory uses. They are kept out of the JSON written into the website pages
// (so those pages stay exactly as before) and out of the flyers.
const DIRECTORY_COLS = ['research_interests', 'research_area', 'keywords', 'available_for', 'fields'];
// Columns only the two researcher profile pages use (Links and Media in the side panel). Other pages and the
// flyers do not get them, so their output is unchanged.
const PROFILE_COLS = ['google_scholar', 'researchgate', 'media_formats'];
// Columns only the two Tier 1 facility pages use (the "Access and costs" block). Left empty until the facility confirms them.
const FACILITY_COLS = ['access_who', 'rate_internal', 'rate_academic', 'rate_industry', 'booking'];
function loadRecords(csvFile = CSV) {
  const [head, ...body] = parseCSV(fs.readFileSync(csvFile, 'utf8'));
  const cols = head.map(h => h.trim());
  const out = {};
  for (const r of body) {
    const rec = {}; cols.forEach((c, i) => rec[c] = (r[i] || '').trim());
    if (!rec.id) continue;
    for (const c of URL_COLS) if (rec[c] && !/^https?:\/\/[^\s]+$/i.test(rec[c])) { console.warn(`! ${rec.id}: "${c}" must be a full web address starting with https:// - left out`); rec[c] = ''; }
    if (rec.email && !/^[^\s@<>"]+@[^\s@<>"]+\.[^\s@<>"]+$/.test(rec.email)) { console.warn(`! ${rec.id}: email looks wrong - left out`); rec.email = ''; }
    out[rec.id] = rec;
  }
  return out;
}

function writePages(recs) {
  if (!PAGES) { console.log('Pages: skipped (give --pages <folder> to refill the website pages).'); return; }
  for (const [file, m] of Object.entries(PAGE_MAP)) {
    const p = path.join(PAGES, file);
    let s = fs.readFileSync(p, 'utf8');
    const re = /\/\*records:start\*\/[\s\S]*?\/\*records:end\*\//;
    if (!re.test(s)) { console.warn(`! ${file}: no records markers, skipped`); continue; }
    for (const id of m.ids) if (!recs[id]) throw new Error(`${file} needs row "${id}" in records.csv`);
    // photo is only used by the directory (the pages have their own pictures), so it is blanked here too
    const slim = r => Object.fromEntries(Object.entries(r).filter(([k]) => !DIRECTORY_COLS.includes(k) && (m.profile || !PROFILE_COLS.includes(k)) && (m.facility || !FACILITY_COLS.includes(k))).map(([k, v]) => [k, k === 'photo' ? '' : v]));
    const val = m.single ? slim(recs[m.ids[0]]) : Object.fromEntries(m.ids.map(id => [id, slim(recs[id])]));
    const json = JSON.stringify(val, null, 2).replace(/<\//g, '<\\/').replace(/\n/g, '\n    ');
    s = s.replace(re, () => `/*records:start*/ ${json} /*records:end*/`);
    fs.writeFileSync(p, s);
    console.log(`Page: ${file} <- ${m.ids.join(', ')}`);
  }
}

// ---------- flyer ----------
const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
const b64 = (f, mime) => `data:${mime};base64,` + fs.readFileSync(f).toString('base64');
const font = n => b64(path.join(__dirname, 'fonts', n), 'font/woff2');
const brand = n => b64(path.join(ROOT, 'brand', n), n.endsWith('.webp') ? 'image/webp' : 'image/png');
const short = u => u.replace(/^https?:\/\/(www\.)?/, '').replace(/\/$/, '');

function qrSvg(url) {
  const qr = require('./qrcode.vendor.js')(0, 'M'); qr.addData(url); qr.make();
  const n = qr.getModuleCount(); let d = '';
  for (let y = 0; y < n; y++) for (let x = 0; x < n; x++) if (qr.isDark(y, x)) d += `M${x + 4} ${y + 4}h1v1h-1z`;
  const sz = n + 8;
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${sz} ${sz}" shape-rendering="crispEdges" role="img" aria-label="QR code linking to ${esc(url)}"><rect width="${sz}" height="${sz}" fill="#fff"/><path d="${d}" fill="#003057"/></svg>`;
}

function flyerHTML(r) {
  const socials = SOCIAL.filter(([k]) => r[k]).map(([k, l]) => [l, short(r[k])]);
  const rows = [];
  if (r.email) rows.push(['Email', r.email]);
  if (r.website) rows.push(['Web', short(r.website)]);
  for (const [l, u] of socials) rows.push([l, u]);
  const sub = [r.role_or_location, r.department].filter(Boolean).map(esc).join('<span class="dot" aria-hidden="true"></span>');
  // long name + long description would run into the contact block: tighten both a little
  const tight = r.name.length >= 19 && r.short_description.length > 100 ? ' tight' : '';
  const big = (r.name.length > 22 ? 'long' : r.name.length > 14 ? 'mid' : '') + tight;
  const qr = r.page_url ? `<figure class="qr">${qrSvg(r.page_url)}<figcaption>Scan for the full page</figcaption></figure>` : '';
  return `<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>${esc(r.name)} - Brandon University Research</title>
<style>
@font-face{font-family:Figtree;font-weight:300 900;src:url(${font('figtree-latin.woff2')}) format("woff2")}
@font-face{font-family:"Crimson Text";font-weight:400;src:url(${font('crimson-text-400-latin.woff2')}) format("woff2")}
@font-face{font-family:"Crimson Text";font-weight:700;src:url(${font('crimson-text-700-latin.woff2')}) format("woff2")}
@page{size:Letter;margin:0}
*{box-sizing:border-box}
html,body{margin:0;background:#fff}
body{width:8.5in;height:11in;overflow:hidden;position:relative;font-family:"Crimson Text",Georgia,serif;color:#404040;-webkit-print-color-adjust:exact;print-color-adjust:exact}
header{display:flex;align-items:center;padding:.5in .7in .32in}
header img{height:.62in;width:auto;display:block}
.braid{height:12px;background:url(${brand('graphics/bu-braid.png')}) repeat-x left center;background-size:auto 12px}
main{padding:.62in .7in 0;display:flex;flex-direction:column;gap:.22in}
h1{margin:0;font:300 88px/1 Figtree,Calibri,sans-serif;letter-spacing:-.01em;color:#003057;text-wrap:balance}
h1.mid{font-size:76px}h1.long{font-size:68px;line-height:1.04}
h1.mid.tight{font-size:66px}h1.long.tight{font-size:58px}
.desc.tight{font-size:25pt}
.sub{margin:0;font:500 12pt/1.35 Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;color:#005283;display:flex;flex-wrap:wrap;align-items:center;gap:4px 14px}
.dot{width:1px;height:16px;background:#9AA6B2}
.desc{margin:.2in 0 0;font-size:29pt;line-height:1.28;max-width:6.6in;color:#404040;text-wrap:pretty}
.contact{position:absolute;left:.7in;right:.7in;bottom:1.95in;display:flex;justify-content:space-between;align-items:flex-start;gap:.5in;border-top:3px solid #003057;padding-top:.28in}
dl{margin:0;display:grid;grid-template-columns:auto 1fr;gap:9px 22px;font-family:Figtree,Calibri,sans-serif;align-content:start}
dt{font-size:11pt;font-weight:600;color:#005283;letter-spacing:.075em;text-transform:uppercase;padding-top:3px}
dd{margin:0;font-size:17pt;color:#003057;overflow-wrap:anywhere}
.none{font:italic 16pt/1.4 "Crimson Text",serif;color:#404040;margin:0;max-width:3.6in}
.qr{margin:0;flex:0 0 auto;width:2in;font-family:Figtree,Calibri,sans-serif;text-align:left}
.qr svg{display:block;width:2in;height:2in;border:1px solid #D0D0D0}
.qr figcaption{margin-top:8px;font-size:12pt;line-height:1.3;color:#003057;font-weight:500}
footer{position:absolute;left:0;right:0;bottom:0;height:1.55in;background:#003057;display:flex;align-items:flex-end;justify-content:space-between;padding:0 .7in .38in 0;border-top:6px solid #EAAA00}
footer .chev{position:absolute;left:0;bottom:0;width:1.7in;height:auto}
footer .mid{margin-left:2.4in;display:flex;flex-direction:column;gap:12px}
footer .mid img{height:.5in;width:auto;display:block}
footer p{margin:0;font:500 10.5pt Figtree,Calibri,sans-serif;letter-spacing:.075em;text-transform:uppercase;color:#fff}
</style></head><body>
<header><img src="${brand('logos/bu-logo-horizontal-navy.png')}" alt="Brandon University"></header>
<div class="braid"></div>
<main><h1 class="${big}">${esc(r.name)}</h1>${sub ? `<p class="sub">${sub}</p>` : ''}<p class="desc${tight}">${esc(r.short_description)}</p></main>
<section class="contact">${rows.length ? `<dl>${rows.map(([k, v]) => `<dt>${esc(k)}</dt><dd>${esc(v)}</dd>`).join('')}</dl>` : `<p class="none">More about ${esc(r.name)} is on the Brandon University Research website.</p>`}${qr}</section>
<footer><img class="chev" src="${brand('graphics/bu-chevron.png')}" alt=""><div class="mid"><img src="${brand('logos/bu-research-logo-horizontal-white.webp')}" alt="Brandon University Research"><p>Brandon, Manitoba</p></div></footer>
</body></html>`;
}

async function writeFlyers(recs) {
  fs.mkdirSync(OUT, { recursive: true });
  const { chromium } = require('/opt/node22/lib/node_modules/playwright');
  const b = await chromium.launch();
  for (const r of Object.values(recs)) {
    if (!r.page_url && !process.argv.includes('--all-flyers')) continue;
    const html = path.join(OUT, r.id + '.html');
    fs.writeFileSync(html, flyerHTML(r));
    const pg = await b.newPage();
    await pg.goto('file://' + html); await pg.evaluate(() => document.fonts.ready);
    await pg.pdf({ path: path.join(OUT, r.id + '.pdf'), format: 'Letter', printBackground: true, pageRanges: '1' });
    await pg.close();
    console.log(`Flyer: ${path.relative(ROOT, path.join(OUT, r.id))}.pdf`);
  }
  await b.close();
}

module.exports = { loadRecords, parseCSV };
if (require.main === module) (async () => {
  const recs = loadRecords();
  writePages(recs);
  if (!process.argv.includes('--no-flyers')) await writeFlyers(recs);
})().catch(e => { console.error(e.message); process.exit(1); });
