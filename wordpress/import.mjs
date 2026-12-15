// Copies the site's content/ folder into WordPress: one entry per spreadsheet row, one per page text file.
// Needs the plugin in wordpress/research-site.php installed, and an application password for a user who can edit.
//
//   WP_URL=https://… WP_USER=… WP_APP_PASSWORD='xxxx xxxx …' node wordpress/import.mjs [--dry-run]
//
// Safe to run again: an entry whose slug matches a row's id is updated, not duplicated. Entries in WordPress
// with no matching row are listed, never deleted. After writing, every entry is read back and compared.
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { parseCSV } from '../site/scripts/csv.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const CONTENT = path.join(ROOT, 'content');
const { WP_URL, WP_USER, WP_APP_PASSWORD } = process.env;
const DRY = process.argv.includes('--dry-run');
if (!WP_URL || !WP_USER || !WP_APP_PASSWORD) {
  console.error('Set WP_URL, WP_USER and WP_APP_PASSWORD (an application password from Users → Profile).');
  process.exit(1);
}
const AUTH = 'Basic ' + Buffer.from(`${WP_USER}:${WP_APP_PASSWORD}`).toString('base64');

// Must match bur_types() in research-site.php: the column used as the title, per type.
const TYPES = [
  { type: 'bur_record', file: 'records.csv', title: 'name' },
  { type: 'bur_facility', file: 'facilities.csv', title: 'name' },
  { type: 'bur_equipment', file: 'equipment.csv', title: 'name' },
  { type: 'bur_service', file: 'services.csv', title: 'name' },
  { type: 'bur_project', file: 'projects.csv', title: 'title' },
];

function csvRows(file) {
  const [head, ...body] = parseCSV(fs.readFileSync(path.join(CONTENT, file), 'utf8'));
  const cols = head.map(h => h.trim());
  return body.map(r => Object.fromEntries(cols.map((c, i) => [c, (r[i] || '').trim()]))).filter(r => r.id)
    .map((r, i) => ({ ...r, row: i + 1 }));
}

function pageRows() {
  const dir = path.join(CONTENT, 'pages');
  return fs.readdirSync(dir).filter(f => f.endsWith('.yaml')).sort().map((f, i) => {
    const yaml = fs.readFileSync(path.join(dir, f), 'utf8');
    const id = f.replace(/\.yaml$/, '');
    const page = yaml.match(/^page:\s*(\S+)/m)?.[1];
    if (page !== id) throw new Error(`content/pages/${f}: its page: line must be "${id}"`);
    return { id, row: i + 1, page, page_yaml: yaml };
  });
}

async function api(method, route, body) {
  const res = await fetch(`${WP_URL.replace(/\/$/, '')}/wp-json/wp/v2/${route}`, {
    method, headers: { Authorization: AUTH, 'Content-Type': 'application/json' }, body: body && JSON.stringify(body),
  });
  const json = await res.json().catch(() => null);
  if (!res.ok) throw new Error(`${method} ${route}: ${res.status} ${json?.message || ''}`);
  return { json, pages: Number(res.headers.get('x-wp-totalpages') || 1) };
}

async function existing(type) {
  const all = [];
  for (let p = 1; ; p++) {
    const { json, pages } = await api('GET', `${type}?context=edit&status=any&per_page=100&page=${p}&orderby=id&order=asc`);
    all.push(...json);
    if (p >= pages) break;
  }
  return new Map(all.map(e => [e.slug, e]));
}

let problems = 0;
for (const { type, file, title } of [...TYPES, { type: 'bur_page', file: 'pages/*.yaml', title: 'page' }]) {
  const rows = type === 'bur_page' ? pageRows() : csvRows(file);
  const have = await existing(type);
  let made = 0, updated = 0;
  for (const r of rows) {
    const { id, row, [title]: name, ...fields } = r;
    const body = { title: name, slug: id, status: 'publish', menu_order: row, meta: fields };
    const old = have.get(id);
    if (DRY) { old ? updated++ : made++; continue; }
    const { json } = old ? await api('POST', `${type}/${old.id}`, body) : await api('POST', type, body);
    if (json.slug !== id) { console.error(`  ${file}: "${id}" was saved as "${json.slug}". Use lower case, digits and hyphens.`); problems++; }
    old ? updated++ : made++;
    // Read back what the site will see and compare, field by field.
    const got = json.research || {};
    for (const [k, v] of Object.entries(r)) {
      // WordPress trims the end of a field, so a text file's final line break is not a difference.
      if (String(got[k] ?? '').trimEnd() !== String(v).trimEnd()) {
        console.error(`  ${file} "${id}", ${k}: WordPress has ${JSON.stringify(got[k])}, the file has ${JSON.stringify(v)}`);
        problems++;
      }
    }
  }
  const extra = [...have.keys()].filter(s => !rows.some(r => r.id === s));
  console.log(`${type} (${file}): ${made} added, ${updated} updated${DRY ? ' (dry run, nothing written)' : ''}` +
    (extra.length ? `. In WordPress but not in the file: ${extra.join(', ')}` : ''));
}
if (problems) { console.error(`${problems} problem(s): see above.`); process.exit(1); }
