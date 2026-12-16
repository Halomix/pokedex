// The site's content: one spreadsheet per kind of thing in content/ (PLAN.md §3).
// Every schema is an allow-list (.strict()): a column that isn't named here stops the build.
// With WP_URL set, the same content is read from WordPress instead (wordpress/README.md); the schemas are the same.
import { defineCollection, reference } from 'astro:content';
import fs from 'node:fs';
import { file, glob, type Loader } from 'astro/loaders';
import { z } from 'astro/zod';
import { csvRecords } from './lib/csv';
import { ROUTES } from './lib/routes';
import { pageSchema } from './lib/page-schemas';
import { WP_URL, wpPages, wpRows, wpTable } from './lib/wordpress';
import { withBuPeople } from './lib/bu-people';

/** content/<file> from the repo, or its WordPress type when the build is given WP_URL. */
const source = (csv: string, type: string) => (WP_URL ? wpTable(type) : file(`../content/${csv}`, { parser: csvRecords }));

/** records.csv (or WordPress), with what researchers wrote on their BU People pages merged in (lib/bu-people.ts). */
const recordsLoader: Loader = {
  name: 'records+bu-people',
  async load({ store, parseData }) {
    store.clear();
    const rows = WP_URL ? await wpRows('bur_record') : csvRecords(fs.readFileSync('../content/records.csv', 'utf8'));
    for (const row of withBuPeople(rows)) {
      const id = String(row.id);
      store.set({ id, data: await parseData({ id, data: row }) });
    }
  },
};

const url = z.union([z.literal(''), z.url({ protocol: /^https?$/ })]);
const text = z.string().default('');
const yes = z.enum(['', 'yes']).transform(v => v === 'yes');
const photo = z.string().regex(/^[\w.-]*$/, 'a file name from site/public/img, no folders').default('');
// A page on this site, by route name (src/lib/routes.ts). Empty when the page isn't built yet.
const page = z.union([z.literal(''), z.enum(Object.keys(ROUTES) as [string, ...string[]])]).default('');

// Public data only (PLAN.md §2). The schema is an allow-list: a column that isn't named here
// never reaches a page, so serial numbers, asset tags or costs can't leak in by accident.
const records = defineCollection({
  loader: recordsLoader,
  schema: z.object({
    id: z.string(),
    row: z.number(),
    type: z.enum(['researcher', 'facility']),
    name: z.string().min(1),
    role_or_location: text,
    department: text,
    short_description: text,
    intro: text,
    email: z.union([z.literal(''), z.email()]),
    website: url, instagram: url, linkedin: url, x: url, youtube: url, orcid: url,
    google_scholar: url, researchgate: url, page_url: url,
    photo,
    research_interests: text,
    research_area: text,
    keywords: text,
    available_for: text,
    fields: text,
    media_formats: text,
    // Facility access and costs (Tier 1 pages). Leave empty until the lab confirms them.
    access_who: text, rate_internal: text, rate_academic: text, rate_industry: text, booking: text,
  }).strict(),
});

// Labs, spaces and research centres on the Facilities page (content/facilities.csv).
// kind: profile = full card with photo; short = listed under a building; centre = research centre row.
const facilities = defineCollection({
  loader: source('facilities.csv', 'bur_facility'),
  schema: z.object({
    id: z.string(),
    row: z.number(),
    name: z.string().min(1),
    kind: z.enum(['profile', 'short', 'centre']),
    department: text,
    summary: text,
    page,
    photo,
    photo_alt: text,
    photo_note: text,          // the photo we want (for the shot list); not shown on the site
    wide: yes,                 // card spans two columns
    group: text,               // short: the building heading it sits under
    column: z.enum(['', '1', '2']).default(''),
    short_name: text,          // shorter name for link lists (centres: the link label; labs: the Services page lab list)
    website: url,
  }).strict(),
});

// Showcase equipment on the Equipment page (content/equipment.csv). Public fields only (PLAN.md §2):
// never serial numbers, asset tags or costs. `facility` must be an id in facilities.csv. `building` is set
// on every row (the Building filter counts it); the page shows the facility link instead when there is one.
const equipment = defineCollection({
  loader: source('equipment.csv', 'bur_equipment'),
  schema: z.object({
    id: z.string(),
    row: z.number(),
    name: z.string().min(1),
    summary: text,
    make_model: text,
    facility: z.union([z.literal('').transform(() => undefined), reference('facilities')]).optional(),
    building: text,
    unit: text,
    kind: z.enum(['Imaging and microscopy', 'Life sciences', 'Analytical chemistry', 'Earth and field', 'Physics and astronomy',
      'Music and performance', 'Health and exercise', 'Psychology and behaviour', 'Digital and media', 'Art and collections', 'Art studio']),
    access: z.enum(['Paid service', 'Collaboration', 'Bookable', 'Teaching use only', 'On display', 'Ask the department']),
  }).strict(),
});

// Services outsiders can ask for (content/services.csv): what a lab does for you, step by step.
// `steps` and `equipment` are separated by ";". Prices go in rate_text, only as the lab publishes them.
// confirmed = yes once the lab has checked the entry; until then the site marks it "to confirm".
const services = defineCollection({
  loader: source('services.csv', 'bur_service'),
  schema: z.object({
    id: z.string(),
    row: z.number(),
    name: z.string().min(1),
    facility: reference('facilities'),
    contact: reference('records'),
    kind: z.enum(['Paid service', 'Collaboration', 'Booking']),
    summary: z.string().min(1),
    steps: text,
    equipment: text,
    who: text,
    rate_text: text,
    source: url,
    confirmed: yes,
    quote_url: url, // a booking or quote form; shown as the main button on the service page
  }).strict(),
});

// Projects (content/projects.csv). sample = yes marks a design placeholder, to be replaced by a real project.
const projects = defineCollection({
  loader: source('projects.csv', 'bur_project'),
  schema: z.object({
    id: z.string(),
    row: z.number(),
    title: z.string().min(1),
    department: text,
    summary: text,
    people: text,
    page,
    sample: yes,
  }).strict(),
});

// Page text (content/pages/*.yaml): the words of pages that have their own layout, such as profiles.
// Each file says which page it is (`page:`), and src/lib/page-schemas.ts says what that page may hold.
const pages = defineCollection({
  loader: WP_URL ? wpPages() : glob({ pattern: '*.yaml', base: '../content/pages' }),
  schema: pageSchema,
});

export const collections = { records, facilities, equipment, services, projects, pages };
