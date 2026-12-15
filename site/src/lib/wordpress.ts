// Reads the site's content from WordPress instead of content/, when the build is given WP_URL.
// The entries come from the plugin in wordpress/research-site.php: each has a `research` field holding the
// row exactly as it is in the spreadsheet (id, row number, columns), or the page's YAML text.
// Only published entries are public, so drafts never reach the site. The same schemas check everything.
import type { Loader } from 'astro/loaders';
import { parse as parseYaml } from 'yaml';

export const WP_URL = process.env.WP_URL?.replace(/\/$/, '');

type Row = Record<string, string | number>;

/** Every published entry of one content type, from the REST API, page by page. */
export async function wpRows(type: string): Promise<Row[]> {
  const rows: Row[] = [];
  for (let page = 1; ; page++) {
    const res = await fetch(`${WP_URL}/wp-json/wp/v2/${type}?per_page=100&page=${page}&orderby=id&order=asc&_fields=research`);
    if (!res.ok) throw new Error(`WordPress ${type}: ${res.status} ${res.statusText} from ${WP_URL}`);
    rows.push(...(await res.json()).map((e: { research?: Row }) => {
      if (!e.research) throw new Error(`WordPress ${type}: no "research" field. Is the research-site plugin installed?`);
      return e.research;
    }));
    if (page >= Number(res.headers.get('x-wp-totalpages') || 1)) return rows;
  }
}

/** A loader for a spreadsheet-shaped type: one entry per row, same fields as the CSV. */
export function wpTable(type: string): Loader {
  return {
    name: `wordpress:${type}`,
    async load({ store, parseData }) {
      store.clear();
      for (const row of await wpRows(type)) {
        const id = String(row.id);
        store.set({ id, data: await parseData({ id, data: row }) });
      }
    },
  };
}

/** A loader for page text: each entry's YAML, read the same way as content/pages/*.yaml. */
export function wpPages(type = 'bur_page'): Loader {
  return {
    name: `wordpress:${type}`,
    async load({ store, parseData }) {
      store.clear();
      for (const row of await wpRows(type)) {
        const id = String(row.id);
        store.set({ id, data: await parseData({ id, data: parseYaml(String(row.page_yaml)) }) });
      }
    },
  };
}
