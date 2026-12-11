// The site's content. Today it is one spreadsheet (content/records.csv); more collections
// (equipment, projects, services) join here as the content model grows (PLAN.md §3).
import { defineCollection } from 'astro:content';
import { file } from 'astro/loaders';
import { z } from 'astro/zod';
import { csvRecords } from './lib/csv';

const url = z.union([z.literal(''), z.url({ protocol: /^https?$/ })]);
const text = z.string().default('');

// Public data only (PLAN.md §2). The schema is an allow-list: a column that isn't named here
// never reaches a page, so serial numbers, asset tags or costs can't leak in by accident.
const records = defineCollection({
  loader: file('../content/records.csv', { parser: csvRecords }),
  schema: z.object({
    id: z.string(),
    type: z.enum(['researcher', 'facility']),
    name: z.string().min(1),
    role_or_location: text,
    department: text,
    short_description: text,
    intro: text,
    email: z.union([z.literal(''), z.email()]),
    website: url, instagram: url, linkedin: url, x: url, youtube: url, orcid: url,
    google_scholar: url, researchgate: url, page_url: url,
    photo: z.string().regex(/^[\w.-]*$/, 'a file name from site/public/img, no folders').default(''),
    research_interests: text,
    research_area: text,
    keywords: text,
    available_for: text,
    fields: text,
    media_formats: text,
    suffix: text,
  }).strict(),
});

export const collections = { records };
