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

export const pageSchema = z.discriminatedUnion('page', [nickBrown]);
export type PageText = z.infer<typeof pageSchema>;
export { photo, chip, link, quote, obj, strs, file, route, url };
