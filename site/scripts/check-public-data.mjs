// Fails the build if private inventory data reaches public content or built pages (PLAN.md §2).
// Runs before the build on content/*.csv and content/pages/*.yaml, and after it on dist/**/*.html:
// `npm run build` does both.
//
//   node scripts/check-public-data.mjs          check content/*.csv and content/pages/*.yaml
//                                               (or, with WP_URL set, the same content in WordPress)
//   node scripts/check-public-data.mjs dist     check the built site
//
// What it looks for:
//   - columns the public site must never have: serial numbers, asset tags (PROPERTY_NUM), GL codes,
//     costs (AMOUNT), room numbers, home inventory;
//   - serial numbers in text ("SN: 123", "S/N 123", "serial no. 123");
//   - inventory asset tags such as 96881A where an equipment or facility value is only a tag;
//   - dollar amounts anywhere except the facility rate columns (rate_*), which hold confirmed public prices;
//   - room numbers in text ("Room 208", "Rm. 2-35"), shown only once the facility owner agrees.
// Page text (content/pages/*.yaml) and built pages get the room check too. Page text gets the first three checks. It may quote public dollar figures,
// such as a grant announced in BU News, so the dollar check does not apply there.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { parseCSV } from './csv.mjs';

const here = path.dirname(fileURLToPath(import.meta.url));
const CONTENT = path.resolve(here, '../../content');
const DIST = path.resolve(here, '../dist');

const BANNED_COLUMNS = /^(serial|serial_?n(o|um(ber)?)?|sn|property_?num(ber)?|asset_?(tag|num(ber)?)|tag_?num(ber)?|gl_?code|gl|amount|cost|(book|asset)_?(cost|value)|price|room|room_?no|room_?num(ber)?|hom|home_?inventory)$/i;
const SERIAL = /\b(?:S\/?N|serial\s*(?:no\.?|number|#)?)\s*[:#]?\s*[A-Z0-9-]*\d[A-Z0-9-]{2,}/i;
const ASSET_TAG = /^\d{5,6}[A-C]?$/;
const MONEY = /\$\s?\d/;
// shortcut: blocks every room number; add an allowlist of agreed rooms when the first owner agrees.
const ROOM = /\b(?:room|rm\.?)\s*#?\s*[A-Z]?\d[\d-]*[A-Z]?\b/i;

const problems = [];
const flag = (where, what) => problems.push(`${where}: ${what}`);

/** One table of content: its column names and rows, whether from a CSV file or from WordPress. */
function checkTable(name, cols, rows) {
  cols.forEach(c => { if (BANNED_COLUMNS.test(c)) flag(name, `column "${c}" is private inventory data and can't be public`); });
  rows.forEach((r, i) => r.forEach((v, j) => {
    const at = `${name} row ${i + 2} (${r[0] || '?'}), column "${cols[j]}"`;
    if (SERIAL.test(v)) flag(at, `looks like a serial number: "${v.match(SERIAL)[0]}"`);
    if (ASSET_TAG.test(v.trim()) && cols[j] !== 'phone') flag(at, `looks like an inventory asset tag: "${v.trim()}"`);
    if (ROOM.test(v)) flag(at, `has a room number: "${v.match(ROOM)[0]}". Rooms are shown only once the owner agrees`);
    if (MONEY.test(v) && !/^rate_/.test(cols[j])) flag(at, `has a dollar amount. Costs stay internal; only confirmed rates go in the rate_ columns`);
  }));
}

function checkContent() {
  const files = fs.readdirSync(CONTENT).filter(f => f.endsWith('.csv'));
  for (const f of files) {
    const [head = [], ...rows] = parseCSV(fs.readFileSync(path.join(CONTENT, f), 'utf8'));
    checkTable(`content/${f}`, head.map(h => h.trim()), rows);
  }
  const dir = path.join(CONTENT, 'pages');
  const pages = fs.existsSync(dir) ? fs.readdirSync(dir).filter(f => f.endsWith('.yaml')) : [];
  for (const f of pages) checkPageText(`content/pages/${f}`, fs.readFileSync(path.join(dir, f), 'utf8'));
  return files.length + pages.length;
}

/** The same checks on the content in WordPress (wordpress/README.md), when the build reads from there. */
async function checkWordPress(base) {
  const get = async type => {
    const rows = [];
    for (let p = 1; ; p++) {
      const res = await fetch(`${base}/wp-json/wp/v2/${type}?per_page=100&page=${p}&_fields=research`);
      if (!res.ok) { console.error(`WordPress ${type}: ${res.status} from ${base}`); process.exit(1); }
      rows.push(...(await res.json()).map(e => e.research ?? {}));
      if (p >= Number(res.headers.get('x-wp-totalpages') || 1)) return rows;
    }
  };
  let n = 0;
  for (const type of ['bur_record', 'bur_facility', 'bur_equipment', 'bur_service', 'bur_project']) {
    const rows = await get(type);
    const cols = [...new Set(rows.flatMap(r => Object.keys(r)))].filter(c => c !== 'row');
    checkTable(`WordPress ${type}`, cols, rows.map(r => cols.map(c => String(r[c] ?? ''))));
    n += rows.length;
  }
  for (const r of await get('bur_page')) { checkPageText(`WordPress page text "${r.id}"`, String(r.page_yaml ?? '')); n++; }
  return n;
}

/** Page text (YAML), line by line: private key names, serial numbers, values that are only an asset tag. */
function checkPageText(name, text) {
  text.split('\n').forEach((line, i) => {
    if (/^\s*#/.test(line)) return;
    const at = `${name} line ${i + 1}`;
    for (const [, key] of line.matchAll(/(?:^|[{,]|-)\s*([\w-]+):(?:\s|$)/g))
      if (BANNED_COLUMNS.test(key)) flag(at, `field "${key}" is private inventory data and can't be public`);
    if (SERIAL.test(line)) flag(at, `looks like a serial number: "${line.match(SERIAL)[0]}"`);
    if (ROOM.test(line)) flag(at, `has a room number: "${line.match(ROOM)[0]}". Rooms are shown only once the owner agrees`);
    for (const [, v] of line.matchAll(/(?::|^\s*-)\s+["']?([^"',{}\[\]]+?)["']?\s*(?:[,}\]]|$)/g))
      if (ASSET_TAG.test(v.trim())) flag(at, `looks like an inventory asset tag: "${v.trim()}"`);
  });
}

function checkDist() {
  const files = [];
  const walk = d => { for (const e of fs.readdirSync(d, { withFileTypes: true })) { const p = path.join(d, e.name); e.isDirectory() ? walk(p) : p.endsWith('.html') && files.push(p); } };
  if (!fs.existsSync(DIST)) { console.error('No dist/ folder: run the build first.'); process.exit(1); }
  walk(DIST);
  for (const f of files) {
    // Visible text only: drop scripts, styles and tags, so CSS colours or attribute values don't trip the check.
    const text = fs.readFileSync(f, 'utf8')
      .replace(/<script\b[^>]*>[\s\S]*?<\/script>/gi, ' ').replace(/<style\b[^>]*>[\s\S]*?<\/style>/gi, ' ')
      .replace(/<[^>]+>/g, ' ').replace(/&amp;/g, '&').replace(/\s+/g, ' ');
    const m = text.match(SERIAL);
    if (m) flag(path.relative(DIST, f), `looks like a serial number: "${m[0]}"`);
    const r = text.match(ROOM);
    if (r) flag(path.relative(DIST, f), `has a room number: "${r[0]}"`);
  }
  return files.length;
}

const mode = process.argv[2] === 'dist' ? 'dist' : 'content';
const WP = process.env.WP_URL?.replace(/\/$/, '');
const n = mode === 'dist' ? checkDist() : WP ? await checkWordPress(WP) : checkContent();
if (problems.length) {
  console.error(`Public data check failed (${problems.length}):\n  ` + problems.join('\n  ') + '\nSee docs/PLAN.md §2 for what may be public.');
  process.exit(1);
}
console.log(`Public data check passed: ${n} ${mode === 'dist' ? 'built pages' : WP ? 'WordPress entries' : 'content files'}.`);
