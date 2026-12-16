// What each file in content/pages/ may contain. One schema per page, chosen by its `page:` line.
// Schemas are strict: a misspelt or unknown key stops the build, so no text silently goes missing.
import { z } from 'astro/zod';
import { ROUTES } from './routes';

export const str = z.string().min(1);
const strs = z.array(str);
const file = z.string().regex(/^[\w.-]+$/, 'a file name from site/public/img, no folders');
const route = z.enum(Object.keys(ROUTES) as [string, ...string[]]);
const url = z.url({ protocol: /^(https?|mailto)$/ });
const obj = <T extends z.ZodRawShape>(shape: T) => z.object(shape).strict();

const photo = obj({ file, alt: z.string(), caption: str.optional() });
/** A chip in "available for" lists. pending: shown dashed, with "(to confirm)". */
const chip = obj({ label: str, pending: z.boolean().default(false) });
/** An outside link: label, address, and an optional screen-reader label when the label alone is unclear. */
const link = obj({ label: str, url, aria: str.optional() });
const quote = obj({ text: str, source: str, link: link.optional() });

const nickBrown = obj({
  page: z.literal('nick-brown'),
  breadcrumb: strs,
  kicker: strs,
  pronouns: str,
  photo,
  available_for: z.array(chip),
  about: strs,
  skills: strs,
  quote: str,
  where_i_work: z.array(obj({ label: str, facility: route, name: str, building: str, thumb: file })),
  gallery: obj({ title: str, photos: z.array(photo) }),
  projects: z.array(obj({ id: str, with: str })),
  highlights: z.array(obj({ kind: str, text: str, url })),
  equipment: z.array(obj({ name: str, place: str, photo: file })),
  contact: obj({ heading: str, text: str, button: str }),
  status: strs,
});

/** A name with a line of text under it: funders, partners. */
const named = obj({ name: str, text: str });
/** The grey "Awaiting confirmation" box at the foot of draft pages. */
const awaiting = obj({ title: str, items: strs, note: str });

const mousumiMajumder = obj({
  page: z.literal('mousumi-majumder'),
  breadcrumb: strs,
  name: str,
  name_suffix: z.string().default(''),
  kicker: strs,
  photo,
  available_for: z.array(chip),
  backers: obj({ intro: str, list: z.array(named) }),
  about: strs,
  topics: strs,
  quote,
  at_a_glance: z.array(obj({ label: str, value: str })),
  research: obj({
    intro: str,
    themes: z.array(obj({
      title: str,
      text: strs,
      progress: obj({ percent: z.number().min(0).max(100), label: str, done: str, done_text: str, goal: str, goal_text: str, caption: str }).optional(),
      quote,
    })),
  }),
  milestones: z.array(obj({ date: str, text: str })),
  where_i_work: obj({ photo, text: str, label: str, facility: route, name: str, thumb: file }),
  publications: obj({
    intro: str,
    list: z.array(obj({ year: z.number().int(), title: str, journal: str, url, summary: str })),
    more: link,
  }),
  partners: z.array(named),
  news: obj({
    bu: z.array(obj({ date: str, title: str, url })),
    other: z.array(obj({ date: str, outlet: str, title: str, url })),
  }),
  career: obj({ intro: str, list: z.array(obj({ years: str.optional(), title: str, text: str })) }),
  contact: obj({ heading: str, before: str, after: str, button: str, cards: z.array(obj({ title: str, text: str, link: link.optional() })) }),
  awaiting,
});

const labeled = obj({ label: str, value: str });

const breastCancerLab = obj({
  page: z.literal('breast-cancer-lab'),
  breadcrumb: strs,
  department: str,
  buttons: obj({ primary: str, secondary: str }),
  facts: z.array(labeled),
  hero_photo: photo,
  about: obj({ lead: str, text: str }),
  in_the_lab: obj({ photo, intro: str, steps: z.array(obj({ title: str, text: str })), note: str }),
  working_with: obj({
    intro: str,
    collaboration: obj({ title: str, intro: str, items: z.array(named) }),
    training: obj({ title: str, intro: str, items: z.array(named) }),
    services: obj({ title: str, heading: str, text: str }),
  }),
  equipment: obj({ heading: str, text: str, link: str }),
  people: obj({
    lead: obj({ page: route, name: str, role: str, note: str, photo: file }),
    others: z.array(obj({ name: str, role: str, note: str })),
    rest: str,
    group_photo: photo,
  }),
  underway: z.array(obj({ kind: str, title: str, text: str })),
  support: obj({ photo, heading: str, text: strs, link }),
  how_to: obj({ heading: str, button: str, partner_link: str, steps: strs }),
  contact: obj({ name: str, role: str, address: strs, website: obj({ label: str, aria: str }) }),
  awaiting,
});

/** Grey placeholder box text, e.g. "Photo: the SEM", until a real photo arrives. */
const placeholder = str;
// The service names and descriptions come from content/services.csv.
const offerGroup = obj({ title: str, intro: str });

const microAnalyticalFacility = obj({
  page: z.literal('micro-analytical-facility'),
  breadcrumb: strs,
  department: str,
  buttons: obj({ primary: str, secondary: str }),
  facts: z.array(labeled),
  hero_photo: placeholder,
  about: obj({ lead: str, text: str }),
  labs: z.array(obj({ title: str, text: str, photo: placeholder })),
  services: obj({ intro: str, fee_schedule: link, how_link: str, paid: offerGroup, collaboration: offerGroup }),
  instrument: obj({ name: str, text: str, photo: placeholder, link: str }),
  people: obj({ lead: obj({ name: str, role: str, note: str }), rest: str }),
  research: str,
  equipment: obj({ link: str, items: z.array(obj({ name: str, place: str })) }),
  how_to: obj({ heading: str, button: str, partner_link: str, steps: strs }),
  contact: obj({ name: str, role: str, address: strs, map: placeholder }),
  updated: str,
});

const chemistryLabs = obj({
  page: z.literal('chemistry-labs'),
  breadcrumb: strs,
  kind: str,
  department: str,
  lead: str,
  facts: z.array(labeled),
  button: str,
  about: str,
  equipment: z.array(obj({ name: str, text: str, make: str })),
  coming_soon: obj({ text: str, link: str }),
  ask: obj({ heading: str, text: str, button: str }),
  find_it: obj({ heading: str, text: str }),
  nearby: obj({ heading: str, list: z.array(obj({ name: str, facility: route.optional() })) }),
  updated: str,
});

const knowledgeMobilizationSuite = obj({
  page: z.literal('knowledge-mobilization-suite'),
  breadcrumb: strs,
  department: str,
  lead: str,
  buttons: obj({ primary: str, secondary: str }),
  quote_url: url,
  facts: z.array(labeled),
  hero_photo: photo,
  about: obj({ lead: str, text: str }),
  ways: obj({ intro: str, list: z.array(obj({ title: str, text: str, photo })) }),
  gallery: z.array(photo),
  equipment: strs,
  how_to: obj({ heading: str, button: str, steps: strs }),
  contact: obj({ name: str, person: route, role: str, address: strs, photo: file }),
  updated: str,
});

const whatWereYouWearing = obj({
  page: z.literal('what-were-you-wearing'),
  status: str,
  lead: obj({ label: str, name: str, person: route }),
  working_with: obj({ label: str, name: str, person: route.optional() }),
  buttons: obj({ primary: str, secondary: str }),
  hero_photo: placeholder,
  about: strs,
  about_todo: str.optional(),
  media: obj({ video: placeholder, photos: z.array(placeholder) }),
  people: z.array(obj({ label: str, name: str, role: str, person: route.optional(), photo: file.optional() })),
  partners_todo: str,
  funding_todo: str,
  contact: obj({ heading: str, text: str, button: str }),
  used: z.array(obj({ name: str, place: strs, photo: file, link: route })),
  used_note: str.optional(),
  started: str,
  updated: str,
});

/** An outside link with the site named for screen readers: "(Mitacs website, opens in a new tab)". */
const siteLink = obj({ label: str, url, site: str });

const partner = obj({
  page: z.literal('partner'),
  title: str,
  lead: str,
  buttons: obj({ primary: str, secondary: str }),
  help: obj({
    intro: str,
    list: z.array(obj({ title: str, text: str, links: z.array(obj({ label: str, to: z.union([route, z.string().regex(/^#[\w-]+$/)]) })) })),
  }),
  steps: z.array(obj({ title: str, text: str })),
  describe: obj({ intro: str, talk_first: str, contact: str }),
  form: obj({
    required_note: str, error_title: str,
    name: str, org: str, email: str, what: str, what_hint: str,
    help: str, help_options: z.array(obj({ value: z.string().regex(/^[a-z]+$/), label: str })),
    when: str, when_placeholder: str, when_options: strs,
    submit: str, prototype_note: str, done_title: str, done_text: str, edit: str, reset: str,
  }),
  funding: obj({
    intro: str,
    list: z.array(obj({ title: str, text: str, link: siteLink })),
    navigator: obj({ title: str, text: str, link: siteLink }),
  }),
  awaiting,
});

// Draft lab profiles: one shared layout (src/pages/facilities/[lab].astro), one file per lab,
// written from public sources until the lab checks it. `page:` is the lab's id in facilities.csv.
export const LAB_PROFILES = [
  'laboratory-for-applied-research-in-resource-geology', 'cassone-lab', 'environmental-science-laboratories',
  'gulliver-astronomical-observatory', 'ribosome-assembly-lab', 'lorne-watson-recital-hall',
] as const;
// The kinds of space a facility page can be (docs/design/facility-profile-template.md). `services` names the
// services section, so a hall says "Bookings" and a lab "Services". Mirrored in bur_space_types() in the WordPress theme.
export const SPACE_TYPES = {
  'research-lab': { label: 'Research lab', services: 'Services' },
  'core-facility': { label: 'Core facility', services: 'Services' },
  'teaching-lab': { label: 'Teaching lab', services: 'Training and bookings' },
  'simulation-suite': { label: 'Simulation suite', services: 'Training and bookings' },
  studio: { label: 'Studio', services: 'Ways to use the studio' },
  'performance-space': { label: 'Performance space', services: 'Bookings' },
  observatory: { label: 'Observatory', services: 'Visits and projects' },
  collection: { label: 'Collection', services: 'Visits' },
  'field-station': { label: 'Field station', services: 'Services' },
} as const;
const labProfileShape = {
  type: z.enum(Object.keys(SPACE_TYPES) as [keyof typeof SPACE_TYPES]),
  department: str,
  // Where, then at most one fact for this kind of space. "Outside access" comes from the services.
  facts: z.array(labeled).min(1).max(2).refine(f => f[0].label === 'Where', 'the first fact must be Where'),
  about: strs,
  in_the_lab: obj({ intro: str, numbered: z.boolean().default(true), steps: z.array(obj({ title: str, text: str, photo: photo.optional() })) }),
  equipment: obj({ intro: str, items: z.array(obj({ name: str, text: z.string().default('') })) }),
  people: z.array(obj({ name: str, role: str })).default([]),
  underway: z.array(obj({ kind: str, title: str, text: str })).default([]),
  how_to: strs,
  contact: obj({ name: str, role: str, email: z.email(), address: strs }),
  sources: z.array(link),
  awaiting,
  updated: str,
};
const labProfiles = LAB_PROFILES.map(id => obj({ page: z.literal(id), ...labProfileShape }));

export const pageSchema = z.discriminatedUnion('page', [
  nickBrown, mousumiMajumder, breastCancerLab, microAnalyticalFacility, chemistryLabs, knowledgeMobilizationSuite,
  whatWereYouWearing, partner, ...labProfiles,
]);
export type PageText = z.infer<typeof pageSchema>;
export { photo, chip, link, quote, named, awaiting, labeled, obj, strs, file, route, url };
