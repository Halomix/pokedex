// Reads content/records.csv: one row per person or facility, one column per fact.
// Same rules as pipeline/records.js so the website, flyers and spreadsheet agree.
export function parseCSV(text: string): string[][] {
  text = text.replace(/^﻿/, '');
  const rows: string[][] = [];
  let row: string[] = [], f = '', q = false;
  for (let i = 0; i < text.length; i++) {
    const c = text[i];
    if (q) { if (c === '"') { if (text[i + 1] === '"') { f += '"'; i++; } else q = false; } else f += c; }
    else if (c === '"') q = true;
    else if (c === ',') { row.push(f); f = ''; }
    else if (c === '\n' || c === '\r') { if (c === '\r' && text[i + 1] === '\n') i++; row.push(f); f = ''; rows.push(row); row = []; }
    else f += c;
  }
  if (f !== '' || row.length) { row.push(f); rows.push(row); }
  return rows.filter(r => r.some(x => x.trim() !== ''));
}

/** CSV text -> one object per row, keyed by the header row, values trimmed. Rows without an id are skipped. */
export function csvRecords(text: string): Record<string, string>[] {
  const [head, ...body] = parseCSV(text);
  const cols = head.map(h => h.trim());
  return body
    .map(r => Object.fromEntries(cols.map((c, i) => [c, (r[i] || '').trim()])))
    .filter(r => r.id);
}
