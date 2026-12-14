// Fetches what researchers have written on their BU People pages (people.brandonu.ca) and saves it as
// content/bu-people.json, which the build merges into the People directory (src/lib/bu-people.ts).
// Researchers edit their own page on BU's site; the next build picks the change up.
//
//   node scripts/bu-people.mjs     runs before every build (npm run build)
//
// If BU's site doesn't answer, the build carries on with the copy saved last time.
// Set BU_PEOPLE=off to skip the fetch and use the saved copy.
//
// BU's "images" are not used: most are book covers or diagrams, not headshots.
//
// Privacy: only the fields the site shows are saved. Phone numbers and other contact details are dropped,
// and a researcher who has switched on "hide my contact info" on BU's site gets no email (hide_contact).
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const API = 'https://people.brandonu.ca/wp-json/brandonu/ppl/ri/v2/research_interests';
const OUT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../../content/bu-people.json');

const yes = v => v === true || v === 'yes' || v === 'on';
const ENTITIES = { amp: '&', lt: '<', gt: '>', quot: '"', apos: "'", nbsp: ' ', rsquo: '’', lsquo: '‘', rdquo: '”', ldquo: '“', ndash: '–', mdash: '—', hellip: '…' };
const unescape = s => s.replace(/&(#x?[0-9a-f]+|\w+);/gi, (m, e) =>
  e[0] === '#' ? String.fromCodePoint(e[1].toLowerCase() === 'x' ? parseInt(e.slice(2), 16) : +e.slice(1)) : ENTITIES[e.toLowerCase()] ?? m);

/** BU's bio is HTML. Paragraphs are joined with a space, lines and list items with "; ". */
export function plainText(html = '') {
  const t = unescape(String(html)
    .replace(/(<br\s*\/?>|<\/(p|li|h[1-6]|div|ul|ol|blockquote)>)[ \t]*(\r?\n)?/gi, '\n')
    .replace(/<[^>]+>/g, ''))
    .replace(/ /g, ' ')
    .replace(/\r/g, '');
  return t.split(/\n\s*\n/)
    .map(par => par.split('\n').map(l => l.replace(/\s+/g, ' ').trim()).filter(Boolean).join('; '))
    .filter(Boolean).join(' ');
}

const orcid = v => {
  const id = String(v || '').replace(/[^0-9X]/gi, '').slice(-16).toUpperCase();
  return id.length === 16 ? `https://orcid.org/${id.match(/.{4}/g).join('-')}` : '';
};

/** "Science:Biology (15)" -> "Biology" */
const departments = list => [...new Set((list || []).map(x => String(x).replace(/\s*\(\d+\)$/, '').split(':').pop().trim()).filter(Boolean))];

/** One researcher, reduced to the fields the site shows. */
function person(site, d) {
  const n = d.researcher_name?.[0] || site.researcher_name || {};
  const email = (d.contact_info || []).find(c => c.contact_item_type === 'email' && c.contact_item_data)?.contact_item_data || '';
  return {
    name: [/^dr\.?$/i.test(n.prefix || '') && 'Dr.', n.first_name, n.last_name].filter(Boolean).join(' ').trim() || site.name.trim(),
    departments: departments(d.faculty_department),
    research_area: (d.research_area || '').trim(),
    keywords: (d.keywords || []).map(k => String(k).trim()).filter(Boolean),
    research_interests: plainText(d.longform),
    available_for: [yes(d.media_available) && 'Media enquiries', yes(d.collaboration_available) && 'Collaboration'].filter(Boolean),
    orcid: orcid(d.orcid),
    hide_contact: yes(d.suppress_contact_info),
    email: yes(d.suppress_contact_info) ? '' : email.toLowerCase()
  };
}

async function main() {
  if (process.env.BU_PEOPLE === 'off') return console.log('BU People: skipped (BU_PEOPLE=off), using the saved copy.');
  let data;
  try {
    const res = await fetch(API, { signal: AbortSignal.timeout(30_000) });
    if (!res.ok) throw new Error(`${res.status} ${res.statusText}`);
    data = await res.json();
    if (!data?.by_researcher) throw new Error('unexpected answer (no by_researcher)');
  } catch (e) {
    console.warn(`BU People: could not fetch (${e.message}). Using the copy saved last time.`);
    return;
  }
  const people = {};
  for (const { site, research_interest_data: d } of Object.values(data.by_researcher)) {
    const user = site?.path?.replace(/\//g, '');
    if (user && d) people[user] = person(site, d);
  }
  const sorted = Object.fromEntries(Object.entries(people).sort(([a], [b]) => a.localeCompare(b)));
  fs.writeFileSync(OUT, JSON.stringify(sorted, null, 1) + '\n');
  console.log(`BU People: ${Object.keys(sorted).length} researchers saved to content/bu-people.json.`);
}

if (process.argv[1] === fileURLToPath(import.meta.url)) await main();
