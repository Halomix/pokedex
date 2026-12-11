// Fails the build if private inventory data reaches public content or built pages (PLAN.md §2).
// Runs before the build on content/*.csv and after it on dist/**/*.html: `npm run build` does both.
//
//   node scripts/check-public-data.mjs          check content/*.csv
//   node scripts/check-public-data.mjs dist     check the built site
//
// What it looks for:
//   - columns the public site must never have: serial numbers, asset tags (PROPERTY_NUM), GL codes,
//     costs (AMOUNT), room numbers, home inventory;
//   - serial numbers in text ("SN: 123", "S/N 123", "serial no. 123");
//   - inventory asset tags such as 96881A where an equipment or facility value is only a tag;
//   - dollar amounts anywhere except the facility rate columns (rate_*), which hold confirmed public prices.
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

const problems = [];
const flag = (where, what) => problems.push(`${where}: ${what}`);

function checkContent() {
  const files = fs.readdirSync(CONTENT).filter(f => f.endsWith('.csv'));
  for (const f of files) {
    const [head = [], ...rows] = parseCSV(fs.readFileSync(path.join(CONTENT, f), 'utf8'));
    const cols = head.map(h => h.trim());
    cols.forEach(c => { if (BANNED_COLUMNS.test(c)) flag(`content/${f}`, `column "${c}" is private inventory data and can't be public`); });
    rows.forEach((r, i) => r.forEach((v, j) => {
      const at = `content/${f} row ${i + 2} (${r[0] || '?'}), column "${cols[j]}"`;
      if (SERIAL.test(v)) flag(at, `looks like a serial number: "${v.match(SERIAL)[0]}"`);
      if (ASSET_TAG.test(v.trim()) && cols[j] !== 'phone') flag(at, `looks like an inventory asset tag: "${v.trim()}"`);
      if (MONEY.test(v) && !/^rate_/.test(cols[j])) flag(at, `has a dollar amount. Costs stay internal; only confirmed rates go in the rate_ columns`);
    }));
  }
  return files.length;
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
  }
  return files.length;
}

const mode = process.argv[2] === 'dist' ? 'dist' : 'content';
const n = mode === 'dist' ? checkDist() : checkContent();
if (problems.length) {
  console.error(`Public data check failed (${problems.length}):\n  ` + problems.join('\n  ') + '\nSee docs/PLAN.md §2 for what may be public.');
  process.exit(1);
}
console.log(`Public data check passed: ${n} ${mode === 'dist' ? 'built pages' : 'content files'}.`);
