// Merges what researchers wrote on their BU People pages (content/bu-people.json, fetched by
// scripts/bu-people.mjs) into the researcher rows of records.csv, so researchers keep their own
// entry up to date on BU's site.
//
// A row is matched by its `website` (people.brandonu.ca/<username>/). For a matched row, BU's
// research area, keywords, research interests, "available for" and ORCID replace the
// spreadsheet's whenever BU has a value. The email comes from BU too, and is removed when the
// researcher has switched on "hide my contact info" there. Everything else stays as in the spreadsheet.
// Researchers on BU's list with no row yet are added to the People directory.
import fs from 'node:fs';
import path from 'node:path';

type Row = Record<string, string | number>;
type BuPerson = {
  name: string; departments: string[]; research_area: string; keywords: string[];
  research_interests: string; available_for: string[]; orcid: string;
  hide_contact: boolean; email: string;
};

const FILE = path.resolve('../content/bu-people.json');
const username = (url: unknown) => String(url || '').match(/people\.brandonu\.ca\/([a-z0-9]+)/i)?.[1]?.toLowerCase();

export function readBuPeople(): Record<string, BuPerson> {
  return fs.existsSync(FILE) ? JSON.parse(fs.readFileSync(FILE, 'utf8')) : {};
}

/** Copies BU's value over the spreadsheet's only when BU has one. */
function update(row: Row, p: BuPerson): Row {
  const set = (k: string, v: string) => { if (v) row[k] = v; };
  set('research_area', p.research_area);
  set('keywords', p.keywords.join(';'));
  set('research_interests', p.research_interests);
  set('orcid', p.orcid);
  row.available_for = p.available_for.join(';');
  if (p.hide_contact) row.email = '';
  else set('email', p.email);
  return row;
}

export function withBuPeople(rows: Row[], people = readBuPeople()): Row[] {
  const seen = new Set<string>();
  const out = rows.map(r => {
    const user = r.type === 'researcher' ? username(r.website) : undefined;
    if (!user || !people[user]) return r;
    seen.add(user);
    return update({ ...r }, people[user]);
  });
  let n = out.length;
  const blank = Object.fromEntries(Object.keys(rows[0] || {}).map(k => [k, '']));  // every column, empty
  for (const [user, p] of Object.entries(people)) {
    if (seen.has(user)) continue;
    const id = out.some(r => r.id === user) ? `bu-${user}` : user;
    out.push(update({
      ...blank, id, row: ++n, type: 'researcher', name: p.name,
      department: p.departments[0] || '', fields: p.departments.join(';'),
      website: `https://people.brandonu.ca/${user}/`,
    }, p));
  }
  return out;
}
