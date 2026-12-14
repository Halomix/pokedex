// How services (content/services.csv) are named, grouped and linked on the site.
import { pageUrl } from './routes';

// The spreadsheet keeps its own `kind` values; visitors see these plainer names.
export const KINDS = {
  'Paid service': { label: 'Hire the lab', text: 'The lab does the work for you, for a fee.' },
  Collaboration: { label: 'Research partnership', text: 'A project you work on together with the lab.' },
  Booking: { label: 'Book the space', text: 'Reserve the space or equipment, with or without help.' },
} as const;
export type Kind = keyof typeof KINDS;

// The field of work a service belongs to, from its lab's department in facilities.csv.
// A department not listed here falls under "Other".
export const FIELDS: Record<string, string> = {
  Geology: 'Earth and minerals',
  Biology: 'Life sciences',
  Chemistry: 'Life sciences',
  'Environmental Science': 'Environment',
  'Physics & Astronomy': 'Space',
  'School of Music': 'Arts and media',
  'Research & Graduate Studies': 'Arts and media',
};
export const fieldOf = (department: string) => FIELDS[department] ?? 'Other';

/** A ";"-separated services.csv cell as a list. */
export const list = (s: string) => s.split(';').map(x => x.trim()).filter(Boolean);

/** A service's own page. */
export const serviceUrl = (id: string) => pageUrl('services', `${id}/`);

/** Price wording: the lab's published rate, or the honest default. */
export const priceText = (rate: string) => rate || 'No published rate. Rates are confirmed with the lab.';
// The field tiles on the Services page. A field without a photo shows its tone instead; add photo (a file in public/img) when one exists.
// Photos from BU's own pages: field-earth (people.brandonu.ca/mumin, LARRG), field-environment (brandonu.ca/environmental-science),
// field-space (news.brandonu.ca, Gulliver Astronomical Observatory, Nov 2025); field-all, the All fields tile (news.brandonu.ca, aerial of campus, Apr 2025).
export const FIELD_LOOK: Record<string, { tone: string; photo?: string }> = {
  'Earth and minerals': { tone: '#5B4A3A', photo: 'field-earth.jpg' },
  'Life sciences': { tone: '#2F5D50', photo: 'majumder-lab.jpg' },
  Environment: { tone: '#3F5F2A', photo: 'field-environment.jpg' },
  Space: { tone: '#1B2A4A', photo: 'field-space.jpg' },
  'Arts and media': { tone: '#003057', photo: 'suite-live-music.jpg' },
};
