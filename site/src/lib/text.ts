// Helpers for page text kept in content/pages/*.yaml.
import { getEntry } from 'astro:content';
import type { PageText } from './page-schemas';

const esc = (s: string) => s.replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]!));

/** Text with light formatting, for set:html. Only two marks: *italic* and **bold**. Everything else is escaped. */
export function inline(s: string): string {
  return esc(s).replace(/\*\*(.+?)\*\*/g, '<b>$1</b>').replace(/\*(.+?)\*/g, '<i>$1</i>');
}

/** The text of one page, typed by its `page` value: `await pageText('nick-brown')`. */
export async function pageText<P extends PageText['page']>(page: P): Promise<Extract<PageText, { page: P }>> {
  const entry = await getEntry('pages', page);
  if (!entry) throw new Error(`No content/pages/${page}.yaml`);
  if (entry.data.page !== page) throw new Error(`content/pages/${page}.yaml says page: ${entry.data.page}`);
  return entry.data as Extract<PageText, { page: P }>;
}

/** Screen-reader label for a link that opens a new tab. */
export const newTab = (label: string) => `${label} (opens in a new tab)`;
