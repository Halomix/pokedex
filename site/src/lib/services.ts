// How a service's kind (services.csv `kind`) is named and explained on the site.
// The spreadsheet keeps its own values; visitors see these plainer names.
export const KINDS = {
  'Paid service': { label: 'Hire the lab', text: 'The lab does the work for you, for a fee.' },
  Collaboration: { label: 'Research partnership', text: 'A project you work on together with the lab.' },
  Booking: { label: 'Book the space', text: 'Reserve the space or equipment, with or without help.' },
} as const;
export type Kind = keyof typeof KINDS;

/** A ";"-separated services.csv cell as a list. */
export const list = (s: string) => s.split(';').map(x => x.trim()).filter(Boolean);
