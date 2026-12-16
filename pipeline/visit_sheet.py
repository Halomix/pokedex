#!/usr/bin/env python3
"""Printable facility visit sheets (docs/planning/facilities.md, Phase B).

Every sheet has the same questions, photo list and sign-off. What changes per facility is the
top (name, building, contact) and the list of items we think are there.

  python pipeline/visit_sheet.py                      blank template -> docs/visit-sheets/template.html
  python pipeline/visit_sheet.py facility.json ...    one sheet per file

Output goes next to the template unless --out is given. Real sheets list rooms and model details,
which stay inside the team: write them to data/raw/visit-sheets/ (gitignored), never into docs/.
Print or save as PDF from a browser (Letter).
"""
import argparse, base64, html, json, pathlib

ROOT = pathlib.Path(__file__).resolve().parent.parent
FONTS = ROOT / 'pipeline' / 'fonts'
ACCESS = ['Fee for service', 'By collaboration', 'Bookable', 'Teaching use only', 'On display only', 'Not available externally']
QUESTIONS = [
    ('What do you call this space? Which rooms belong to it?', 2),
    ('Who is the contact for visitors? Who else works here?', 2),
    ('What can an outside person or company get done here?', 3),
]
SHOTS = [  # docs/design/photo-guide.md
    'The space in use, with people working (landscape, 4:3)',
    'Each activity or setup, one photo each (3:2)',
    'The key instrument, close, with a hand or face in frame',
    'Two to four other notable items, one per photo',
    'The contact person, head and shoulders (square)',
    'A wide shot of the whole room, tidy, lights on',
    'The team, if they agree (optional)',
    'Any funder plaque or door sign',
]
BLANK_ITEMS = 12
ADD_ROWS = 4

e = lambda s: html.escape(str(s or ''))

def font(name, family, weight):
    data = base64.b64encode((FONTS / name).read_bytes()).decode()
    return f'@font-face{{font-family:"{family}";font-weight:{weight};src:url(data:font/woff2;base64,{data}) format("woff2")}}'

CSS = """
@page{size:letter;margin:.5in .55in}
*{box-sizing:border-box}
body{margin:0;font:10.5pt/1.4 Figtree,Calibri,sans-serif;color:#1d2630;background:#fff}
.sheet{max-width:7.4in;margin:0 auto;padding:24px 0}
.top{display:flex;justify-content:space-between;align-items:baseline;border-bottom:3px solid #EAAA00;padding-bottom:6px;color:#003057;font-weight:600}
.top span{font-weight:400;color:#55606b;font-size:9.5pt}
h1{font:700 26pt/1.05 "Crimson Text",Georgia,serif;color:#003057;margin:12px 0 2px}
h1.empty{color:#9aa5b0}
h2{font:700 15pt/1.1 "Crimson Text",Georgia,serif;color:#003057;margin:18px 0 6px;break-after:avoid}
h2 small{font:400 9.5pt Figtree,sans-serif;color:#55606b;margin-left:8px}
.example{margin:8px 0 0;padding:6px 10px;background:#FFF5D6;border-left:4px solid #EAAA00;font-size:9.5pt}
.meta{display:grid;grid-template-columns:1fr 1fr;gap:4px 24px;margin-top:10px}
.meta div{display:grid;grid-template-columns:7.2em 1fr;gap:8px;align-items:end;padding:3px 0;border-bottom:1px solid #c3cbd3;min-height:24px}
.meta b{font-size:9pt;color:#55606b;font-weight:600}
.q{display:grid;grid-template-columns:1.6em 1fr;gap:0 6px;margin:8px 0 0;break-inside:avoid}
.q .n{font-weight:700;color:#003057}
.q p{margin:0;font-weight:600}
.lines{grid-column:2;height:calc(var(--l) * 22px);background:repeating-linear-gradient(to bottom,transparent 0 21px,#b9c1c9 21px 22px)}
.ticks{grid-column:2;display:flex;flex-wrap:wrap;gap:4px 18px;margin:4px 0 2px}
.box{display:inline-block;width:11px;height:11px;border:1.2px solid #333;border-radius:2px;vertical-align:-1px;margin-right:5px}
table{width:100%;border-collapse:collapse;font-size:9.5pt}
th{text-align:left;font-weight:600;color:#55606b;font-size:8.5pt;border-bottom:1.5px solid #003057;padding:4px 4px}
th.c,td.c{text-align:center;width:3.2em}
td{border-bottom:1px solid #c3cbd3;padding:0 4px;height:24px;vertical-align:middle}
td.num{color:#55606b;width:1.8em}
td.model{color:#55606b}
td.notes{width:28%}
tr.add td{background:#f6f8fa}
.key{font-size:8.5pt;color:#55606b;margin:4px 0 0}
.ask{grid-column:2;margin:4px 0 0;padding-left:20px}.ask li{margin:2px 0}
.shots{columns:2;column-gap:24px;margin:0;padding:0;list-style:none}
.shots li{break-inside:avoid;padding:3px 0}
.sign{display:grid;grid-template-columns:1fr 1fr;gap:4px 24px}
.sign div{border-bottom:1px solid #c3cbd3;min-height:26px;padding-top:4px;font-size:9pt;color:#55606b;font-weight:600}
.foot{margin-top:14px;font-size:8.5pt;color:#55606b;border-top:1px solid #c3cbd3;padding-top:4px}
.pb{break-before:page}
@media screen{body{background:#e9edf1}.sheet{background:#fff;padding:.5in .55in;margin:24px auto;box-shadow:0 2px 12px rgba(0,0,0,.12)}}
"""

def sheet(f):
    items = f.get('items') or []
    rows = items + [{}] * (BLANK_ITEMS if not items else 0)
    meta = [('Facility ID', f.get('facility_id')), ('Visit date', ''),
            ('Building', f.get('building')), ('Visited by', ''),
            ('Department', f.get('department')), ('Rooms', f.get('rooms')),
            ('Contact (as we think)', f.get('contact')), ('Confidence', f.get('confidence'))]
    out = [f'<div class="sheet"><div class="top">Facility visit sheet <span>Team copy: lists models and rooms. Don\'t leave it behind.</span></div>']
    out.append(f'<h1 class="{"" if f.get("name") else "empty"}">{e(f.get("name")) or "Facility working name"}</h1>')
    if f.get('example'):
        out.append(f'<p class="example"><b>Example.</b> {e(f["example"])}</p>')
    out.append('<div class="meta">' + ''.join(f'<div><b>{e(k)}</b><span>{e(v)}</span></div>' for k, v in meta) + '</div>')

    out.append('<h2>The space</h2>')
    n = 0
    for q, l in QUESTIONS:
        n += 1
        out.append(f'<div class="q"><span class="n">{n}</span><p>{e(q)}</p><div class="lines" style="--l:{l}"></div></div>')
    n += 1
    out.append(f'<div class="q"><span class="n">{n}</span><p>Can outsiders use it, and how? Tick all that apply.</p><div class="ticks">'
               + ''.join(f'<span><span class="box"></span>{a}</span>' for a in ACCESS) + '</div></div>')
    n += 1
    out.append(f'<div class="q"><span class="n">{n}</span><p>May we show the room number on the public site?</p><div class="ticks">'
               '<span><span class="box"></span>Yes</span><span><span class="box"></span>No, facility name only</span></div></div>')
    if f.get('ask'):
        n += 1
        out.append(f'<div class="q"><span class="n">{n}</span><p>Also ask here</p><ol class="ask">' + ''.join(f'<li>{e(a)}</li>' for a in f['ask']) + '</ol><div class="lines" style="--l:2"></div></div>')

    out.append('<h2 class="pb">What\'s in it<small>Walk the room with the contact. Tick one column per item.</small></h2>')
    out.append('<table><thead><tr><th></th><th>Item</th><th>Make and model</th><th class="c">Show</th><th class="c">Skip</th><th class="c">Gone</th><th class="c">Photo</th><th>Notes</th></tr></thead><tbody>')
    for i, it in enumerate(rows, 1):
        out.append(f'<tr><td class="num">{i}</td><td>{e(it.get("name"))}</td><td class="model">{e(it.get("model"))}</td>'
                   + '<td class="c"><span class="box"></span></td>' * 4 + '<td class="notes"></td></tr>')
    out.append('<tr><th colspan="8" style="padding-top:12px">Missing from our list: things worth showing that we didn\'t know about</th></tr>')
    for _ in range(ADD_ROWS):
        out.append('<tr class="add"><td class="num">+</td><td></td><td></td>' + '<td class="c"><span class="box"></span></td>' * 4 + '<td class="notes"></td></tr>')
    out.append('</tbody></table><p class="key"><b>Show</b> worth putting on the site · <b>Skip</b> real but not interesting to visitors · <b>Gone</b> no longer here or not working · <b>Photo</b> photographed today</p>')

    out.append('<h2>Photos<small>Ask before photographing anyone. Each person signs the photo permission form. No serials, asset tags, room numbers or screens with data.</small></h2><ul class="shots">'
               + ''.join(f'<li><span class="box"></span>{e(s)}</li>' for s in SHOTS) + '</ul>')
    out.append('<h2>Before you leave</h2><div class="sign">'
               '<div>Contact agrees to review the draft page (name, date)</div><div>Photo permission forms collected (how many)</div>'
               '<div>Best way to send the draft (email)</div><div>Follow-up needed (what, by whom)</div></div>')
    out.append('<p class="foot">Answers go back into the working workbook: names, access mode, room permission and verified_on (facilities plan, Phase D). Nothing goes public until the contact approves the page.</p></div>')
    return '\n'.join(out)

def page(f):
    title = f'Visit sheet: {f.get("name") or "template"}'
    fonts = font('figtree-latin.woff2', 'Figtree', '300 900') + font('crimson-text-700-latin.woff2', 'Crimson Text', 700)
    return f'<!DOCTYPE html>\n<html lang="en"><head><meta charset="utf-8"><title>{e(title)}</title><style>{fonts}{CSS}</style></head><body>\n{sheet(f)}\n</body></html>\n'

def main():
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument('json', nargs='*', help='facility files (blank template if none)')
    ap.add_argument('--out', default=str(ROOT / 'docs' / 'visit-sheets'))
    a = ap.parse_args()
    out = pathlib.Path(a.out); out.mkdir(parents=True, exist_ok=True)
    jobs = [(json.loads(pathlib.Path(p).read_text()), None) for p in a.json] or [({}, 'template')]
    for f, name in jobs:
        path = out / f'{name or f.get("id") or "sheet"}.html'
        path.write_text(page(f), encoding='utf-8'); print('wrote', path.relative_to(ROOT) if path.is_relative_to(ROOT) else path)

if __name__ == '__main__':
    main()
