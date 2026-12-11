// Turns a researcher row from records.csv into what the People directory needs.
import { getCollection, type CollectionEntry } from 'astro:content';
import { asset, pageUrl } from './routes';

const list = (s: string) => s.split(';').map(x => x.trim()).filter(Boolean);
const TITLES = /^(dr|prof|professor)\.?\s+/i;
const PARTICLES = new Set(['di', 'de', 'da', 'del', 'della', 'du', 'van', 'von', 'der', 'la', 'le', 'st.']);

/** "Dr. Matteo Di Muro" -> { first: "Matteo", last: "Di Muro" }. Middle initials are dropped. */
export function splitName(name: string) {
  const parts = name.replace(TITLES, '').trim().split(/\s+/);
  let i = parts.length - 1;
  while (i > 1 && PARTICLES.has(parts[i - 1].toLowerCase())) i--;
  return { first: parts[0], last: parts.slice(i).join(' ') || parts[0] };
}

export function directoryEntry(r: CollectionEntry<'records'>['data']) {
  const { first, last } = splitName(r.name);
  const route = (r.page_url.match(/#([\w-]+)$/) || [])[1] || '';
  // "Other" is BU's catch-all, not a department, so it isn't shown or offered as a filter.
  const fields = list(r.fields).filter(f => f !== 'Other');
  return {
    id: r.id,
    name: r.name,
    role: r.role_or_location,
    units: fields.length ? fields : r.department && r.department !== 'Other' ? [r.department] : [],
    area: r.research_area,
    kw: list(r.keywords),
    bio: r.research_interests || r.short_description,
    bioLabel: r.research_interests ? 'research interests' : 'bio',
    avail: list(r.available_for),
    email: r.email,
    site: r.website,
    orcid: r.orcid,
    photo: r.photo ? asset('img/' + r.photo) : '',
    profile: route ? pageUrl(route) : '',
    sort: `${last} ${first}`.toLowerCase(),
    initials: (first[0] + last[0]).toUpperCase(),
  };
}

/** Every researcher, ready for the directory, as JSON that is safe inside a <script> tag. */
export async function directoryJSON() {
  const people = (await getCollection('records', r => r.data.type === 'researcher'))
    .map(r => directoryEntry(r.data))
    .sort((a, b) => a.sort.localeCompare(b.sort));
  return JSON.stringify(people).replace(/</g, '\\u003c');
}

/**
 * The name as a profile page shows it. A suffix such as "PhD" comes after the name, and replaces a
 * leading "Dr." (Dr. or PhD, not both). Directory cards keep the plain `name`.
 */
export function profileName(r: CollectionEntry<'records'>['data']) {
  const suffix = r.suffix.trim();
  const name = suffix ? r.name.replace(/^Dr\.?\s+/i, '') : r.name;
  return { name, suffix, full: suffix ? `${name}, ${suffix}` : name };
}
