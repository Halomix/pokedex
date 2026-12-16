#!/usr/bin/env python3
"""Interview forms: one source, two versions (docs/interview/README.md).

Every form in pipeline/interview_kits.json becomes docs/interview/<name>.html: a form you fill in on a
laptop, tablet or phone (answers save in that browser as you type; "Copy answers" puts them on the
clipboard as text). The same page prints as a blank sheet with ruled lines; --pdf saves that as
<name>-printable.pdf. Printing a filled-in form prints the answers instead of the blank lines.

  python pipeline/interview_forms.py          write the HTML forms
  python pipeline/interview_forms.py --pdf    also write the printable PDFs (needs Node and Playwright)

Edit questions in pipeline/interview_kits.json, never in the HTML.
"""
import argparse, base64, html, json, pathlib, subprocess

ROOT = pathlib.Path(__file__).resolve().parent.parent
OUT = ROOT / 'docs' / 'interview'
DATA = ROOT / 'pipeline' / 'interview_kits.json'
FONTS = ROOT / 'pipeline' / 'fonts'
PAGES = {'profile', 'lab page', 'facility page', 'card'}

esc = lambda s: html.escape(str(s or ''), quote=True)

def image(name):
    return 'data:image/png;base64,' + base64.b64encode((ROOT / 'pipeline' / 'brand' / name).read_bytes()).decode()

def font(name, family, weight):
    data = base64.b64encode((FONTS / name).read_bytes()).decode()
    return f'@font-face{{font-family:"{family}";font-style:normal;font-weight:{weight};font-display:swap;src:url(data:font/woff2;base64,{data}) format("woff2")}}'

CSS = r"""
/* BU Visual Standards Guide: Brandon Text (Figtree stands in, as on the site) for headings and labels,
   Crimson Text for body; navy #003057 and gold #EAAA00; square fields; outlined rectangle tags; gold rules. */
:root{--navy:#003057;--blue:#005283;--gold:#EAAA00;--lgold:#FDBF42;--ink:#404040;--soft:#5C5C5C;--rule:#D6D6D6;--field:#8A8A8A;--panel:#F5F5F5;--sans:Figtree,Calibri,sans-serif;--serif:"Crimson Text",Georgia,serif}
*{box-sizing:border-box;min-width:0}
::selection{background:#FDBF4266}
html{scroll-padding-top:150px}
body{margin:0;background:#fff;color:var(--ink);font:19px/1.5 var(--serif);caret-color:var(--navy);-webkit-text-size-adjust:100%}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)}
.wrap{max-width:1120px;margin:0 auto;padding:0 32px}
h1,h2{font-family:var(--sans);font-weight:300;letter-spacing:-.005em;text-wrap:balance;margin:0}
.hero{background:var(--navy);color:#fff}
.hero .wrap{padding-top:48px;padding-bottom:52px}
.brand{display:flex;align-items:center;gap:12px;margin:0 0 44px;font:500 13px var(--sans);letter-spacing:.12em;text-transform:uppercase;color:#E4E9EF}
.brand::before{content:"";width:28px;height:3px;background:var(--gold)}
h1{font-size:clamp(38px,6vw,56px);line-height:1.05}
.lede{margin:18px 0 0;max-width:46ch;font-size:22px;line-height:1.4;color:#E4E9EF}
.facts{display:flex;flex-wrap:wrap;align-items:center;gap:10px 24px;margin:26px 0 0;padding:0;list-style:none;font:15px var(--sans);color:#E4E9EF}
.facts .kit{display:inline-flex;align-items:center;min-height:34px;padding:0 14px;border:1.5px solid var(--gold);color:var(--lgold);font-weight:600;letter-spacing:.1em;text-transform:uppercase}
.braid{height:12px;background:url(BRAID) repeat-x left center;background-size:auto 12px}
.wrap.meta-sec{padding-top:40px;padding-bottom:8px}
.meta{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,200px),1fr));gap:18px 24px;background:var(--panel);padding:24px 28px 28px}
label.f{display:flex;flex-direction:column;gap:6px;font:600 16px/1.35 var(--sans);color:var(--navy)}
input[type=text],input[type=date],textarea{display:block;width:100%;font:16px/1.45 var(--sans);color:var(--ink);background:#fff;border:1px solid var(--field);border-radius:0;padding:11px 14px;min-height:48px}
input:hover,textarea:hover{border-color:var(--navy)}
input:focus-visible,textarea:focus-visible,button:focus-visible,.jump a:focus-visible,.opt input:focus-visible,.chk input:focus-visible{outline:3px solid var(--blue);outline-offset:2px}
textarea{min-height:110px;resize:vertical;field-sizing:content}
.blank{display:none}
.bar{position:sticky;top:0;z-index:5;background:#fff;border-bottom:1px solid var(--rule);margin-top:32px}
.bar .wrap{padding-top:12px;padding-bottom:0}
.bar-row{display:flex;align-items:center;gap:10px 16px;flex-wrap:wrap}
.prog{flex:1 1 200px;font:15px var(--sans);color:var(--soft)}
.prog b{color:var(--navy);font-weight:600;font-variant-numeric:tabular-nums}
.meter{height:4px;background:#ECECEC;margin-top:7px}
.meter i{display:block;height:100%;width:0;background:var(--gold);transition:width .4s cubic-bezier(.16,1,.3,1)}
.saved{font:14px var(--sans);color:var(--soft);min-width:9ch}
button{display:inline-flex;align-items:center;min-height:44px;padding:0 20px;font:600 14px var(--sans);letter-spacing:.075em;text-transform:uppercase;cursor:pointer;border:1.5px solid var(--navy);border-radius:0;background:#fff;color:var(--navy)}
button:hover{background:#ECECEC}
button.go{background:var(--navy);color:#fff}
button.go:hover{background:#004577}
.jump{display:flex;gap:28px;overflow-x:auto;scrollbar-width:none;margin-top:6px}
.jump::-webkit-scrollbar{display:none}
.jump a{flex:0 0 auto;display:inline-flex;align-items:center;gap:7px;min-height:44px;color:var(--ink);text-decoration:none;font:500 15px var(--sans);white-space:nowrap;border-bottom:3px solid transparent}
.jump a:hover{color:var(--navy)}
.jump a small{font-size:13px;color:var(--soft);font-variant-numeric:tabular-nums}
.jump a.done small{color:#2E6B30}
.jump a.here{color:var(--navy);border-bottom-color:var(--gold)}
.grp{display:flex;flex-wrap:wrap;gap:24px 72px;align-items:flex-start;padding:56px 0;border-top:1px solid var(--rule)}
.grp:first-child{border-top:0}
.side{flex:1 1 260px;display:flex;flex-direction:column;gap:14px;position:sticky;top:150px}
.side h2{font-size:32px;line-height:1.1;color:var(--navy)}
.side p{margin:0;font-size:19px;line-height:1.45}
.gn{font:14px var(--sans);color:var(--soft);font-variant-numeric:tabular-nums}
.col{flex:2 1 460px;max-width:680px;display:flex;flex-direction:column;gap:36px}
.q{display:grid;grid-template-columns:30px minmax(0,1fr);gap:0 16px}
.q .n{width:30px;height:30px;display:flex;align-items:center;justify-content:center;border:1.5px solid var(--navy);font:600 14px var(--sans);color:var(--navy);font-variant-numeric:tabular-nums;transition:background .2s,border-color .2s}
.q .n svg{display:none;width:16px;height:16px}
.q.has .n{background:var(--gold);border-color:var(--gold)}
.q.has .n b{display:none}.q.has .n svg{display:block}
.q label.qt{display:block;font:600 17px/1.4 var(--sans);color:var(--navy);padding-top:3px}
.tags{display:flex;flex-wrap:wrap;align-items:center;gap:6px 10px;margin:8px 0 0;font:15px/1.4 var(--sans);color:var(--soft)}
.tag{display:inline-flex;align-items:center;padding:2px 8px;border:1px solid currentColor;font:600 11.5px/1.4 var(--sans);letter-spacing:.09em;text-transform:uppercase}
.tag.profile{color:var(--navy)}
.tag.space{color:#6B4D00;border-color:var(--gold)}
.tag.both{background:var(--navy);border-color:var(--navy);color:#fff}
.tag.card{color:var(--soft);border-color:var(--field)}
.ans{grid-column:2;margin-top:14px}
.opts{display:flex;flex-wrap:wrap;gap:0 28px;margin-bottom:8px}
.opt{display:flex;align-items:center;gap:12px;min-height:44px;cursor:pointer;font:16px/1.3 var(--sans);color:var(--ink)}
.opt input{flex:0 0 auto;width:22px;height:22px;margin:0;accent-color:var(--navy);cursor:pointer}
.opt:has(input:checked){color:var(--navy);font-weight:600}
.opts+textarea{min-height:52px}
.lines,.printed{display:none}
.list{border-top:1px solid var(--gold)}
.chk{display:grid;grid-template-columns:22px minmax(0,1fr);gap:2px 16px;align-items:start;padding:14px 0;border-bottom:1px solid var(--gold);cursor:pointer}
.chk input{width:22px;height:22px;margin:2px 0 0;accent-color:var(--navy);cursor:pointer}
.chk b{font:500 17px/1.4 var(--sans);color:var(--navy)}
.chk small{grid-column:2;font-size:17px;line-height:1.4;color:var(--ink)}
.chk:has(input:checked) b{text-decoration:line-through;text-decoration-color:var(--gold);text-decoration-thickness:2px;color:var(--soft)}
.tbc{background:var(--panel);border:1px dashed #6B6B6B;padding:14px 16px;font:16px/1.45 var(--sans);color:var(--ink)}
.tbc b{display:block;margin-bottom:2px;font-weight:600;color:var(--navy)}
.tbc b.in{display:inline;margin:0}
.foot{display:flex;align-items:flex-end;gap:28px;margin-top:24px}
.foot img{display:block;width:150px;height:auto;flex:0 0 auto}
.foot p{margin:0 0 28px;font:15px/1.45 var(--sans);color:var(--soft);max-width:52ch}
@media(max-width:700px){
 html{scroll-padding-top:116px}.wrap{padding:0 20px}.hero .wrap{padding-top:32px;padding-bottom:36px}.lede{font-size:20px}
 .meta{padding:20px}.side{position:static}.side h2{font-size:28px}.grp{padding:44px 0}
 .bar .wrap{padding-top:8px}.bar-row{flex-wrap:nowrap;gap:8px}.prog{flex:1 1 auto;font-size:14px}.prog .w,.saved{display:none}
 button{min-height:40px;padding:0 12px;font-size:12.5px;white-space:nowrap;flex:0 0 auto}.jump{gap:20px}
 .q{grid-template-columns:28px minmax(0,1fr);gap:0 12px}.q .n{width:28px;height:28px}.ans{grid-column:1/-1}
 .foot img{width:96px}.foot p{margin-bottom:12px;font-size:14px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
@page{size:letter;margin:.55in .6in .75in}
@media print{
 body{font-size:10.5pt;color:#222}
 .wrap{max-width:none;padding:0}
 .hero{background:none;color:var(--navy)}.hero .wrap{padding:0 0 10px}
 .brand{color:#444;font-size:7.5pt;margin-bottom:10px}
 h1{font-size:28pt}.lede{color:#333;font-size:11.5pt;max-width:none;margin-top:6px}
 .facts{margin-top:8px;color:#333;font-size:9pt;gap:4px 16px}.facts .kit{min-height:0;padding:1px 8px;color:#6B4D00;border-width:1px}
 .braid{height:7px;background-size:auto 7px;print-color-adjust:exact;-webkit-print-color-adjust:exact}
 .wrap.meta-sec{padding:12px 0 0}.meta{background:none;padding:0;gap:6px 24px;grid-template-columns:repeat(2,minmax(0,1fr))}
 label.f{font-size:9.5pt}
 input[type=text],input[type=date]{display:none}
 .blank{display:block;border-bottom:1px solid var(--field);height:22px}
 .bar,.screen,.gn{display:none}
 .grp{display:block;padding:14px 0 0;border:0}
 .side{position:static;display:block;margin-bottom:6px}.side h2{font-size:17pt;display:inline;margin-right:10px}.side p{display:inline;font-size:10.5pt;color:#444}.side .tbc{display:block;margin:6px 0 4px}
 .col{max-width:none;gap:0}
 .side{break-after:avoid;break-inside:avoid}
 .q{padding:8px 0 4px;break-inside:avoid;border-top:1px solid #E3E3E3;grid-template-columns:20px minmax(0,1fr);gap:0 10px}
 .q .n{width:20px;height:20px;font-size:8.5pt;border-width:1px;background:none!important;border-color:var(--navy)!important}
 .q.has .n b{display:inline}.q .n svg{display:none!important}
 .q label.qt{font-size:10.5pt;padding-top:1px}
 .tags{margin-top:2px;font-size:8.5pt}.tag{font-size:7pt;padding:0 5px}
 .tag.both{background:none;color:var(--navy)}
 .ans{grid-column:2;margin-top:4px}
 .q textarea{display:none}
 .q .lines{display:block;height:calc(var(--l,3) * 24px);background:repeating-linear-gradient(to bottom,transparent 0 23px,#B5B5B5 23px 24px)}
 .q.has .lines{display:none}.q.has .printed{display:block;white-space:pre-wrap;margin-top:2px}
 .opts{gap:0 20px;margin:2px 0}
 .opt{min-height:0;font-size:9.5pt;gap:6px}.opt:has(input:checked){font-weight:600}
 .opt input,.chk input{appearance:none;width:11px;height:11px;border:1px solid #333;border-radius:0;margin:0}
 .opt input:checked,.chk input:checked{background:var(--navy);border-color:var(--navy)}
 .list{border-top-width:1px}.chk{grid-template-columns:11px minmax(0,1fr);gap:1px 10px;padding:6px 0;break-inside:avoid}
 .chk input{margin-top:4px}.chk b{font-size:10pt}.chk small{font-size:10pt}
 .chk:has(input:checked) b{text-decoration:none;color:var(--navy)}
 .tbc{font-size:9pt;padding:8px 10px;break-inside:avoid;margin-top:10px}
 .grp.newpage{break-before:page}
 .foot{display:none}
 *{print-color-adjust:exact;-webkit-print-color-adjust:exact}
}
"""

JS = r"""
{
const K=JSON.parse(document.getElementById('kit').textContent);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const PAGES={profile:['Profile','profile'],'lab page':['Lab page','space'],'facility page':['Facility page','space'],card:['Card','card'],both:['Both','both']};
const tagOf=f=>{const m=/^([A-Za-z ]+):\s*(.*)$/.exec(f||'');const p=m&&PAGES[m[1].toLowerCase()];const [name,cls]=p||PAGES[K.page.toLowerCase()];return `<span class="tag ${cls}">${name}</span><span>${esc(p?m[2]:f)}</span>`};
let n=0;const qIndex=[];
const TICK='<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3.5 8.5l3 3 6-7" fill="none" stroke="#003057" stroke-width="2.2" stroke-linecap="square"/></svg>';
const qhtml=(q,g)=>{n++;qIndex.push(g);const o=q.options||[];return `<div class="q" style="--l:${q.lines||3}"><span class="n" aria-hidden="true"><b>${n}</b>${TICK}</span><div><label class="qt" for="q${n}"><span class="sr">${n}. </span>${esc(q.q)}</label><div class="tags">${tagOf(q.fills)}</div></div><div class="ans">${o.length?`<div class="opts" role="group" aria-label="Options">`+o.map((t,k)=>`<label class="opt"><input type="checkbox" id="q${n}o${k}">${esc(t)}</label>`).join('')+`</div>`:''}<textarea id="q${n}" rows="${o.length?1:3}"${o.length?' placeholder="Notes" aria-label="Notes"':''}></textarea><div class="lines"></div><div class="printed"></div></div></div>`};
document.getElementById('qs').innerHTML=K.groups.map((g,gi)=>{const qs=g.questions;return `<section class="grp" id="g${gi+1}" aria-labelledby="h-g${gi+1}"><div class="side"><h2 id="h-g${gi+1}">${esc(g.title)}</h2><p>${esc(g.sub)}</p><span class="gn" id="gn${gi+1}"></span></div><div class="col">`+qs.map(q=>qhtml(q,gi)).join('')+`</div></section>`}).join('');
const list=(id,items,pre)=>document.getElementById(id).innerHTML=items.map((x,i)=>`<label class="chk"><input type="checkbox" id="${pre}${i+1}"><span><b>${pre==='s'?(i+1)+'. ':''}${esc(x.item)}</b></span>${x.note?`<small>${esc(x.note)}</small>`:''}</label>`).join('');
list('shots',K.shots,'s');list('collect',K.docs,'d');
const jumps=[...K.groups.map((g,i)=>[`g${i+1}`,g.title]),['photos','Photos'],['docs','Documents']];
document.getElementById('jump').innerHTML=jumps.map(([id,t])=>`<a href="#${id}" data-for="${id}">${esc(t)} <small id="j-${id}"></small></a>`).join('');

const KEY=K.key,total=n;
const fields=[...document.querySelectorAll('input,textarea')];
const count=document.getElementById('count'),fill=document.getElementById('fill'),saved=document.getElementById('saved');
const sync=()=>{let a=0;const per=K.groups.map(()=>[0,0]);
 for(let i=1;i<=total;i++){const t=document.getElementById('q'+i),q=t.closest('.q'),v=t.value.trim()||q.querySelector('.ans input:checked');q.classList.toggle('has',!!v);q.querySelector('.printed').textContent=t.value;const g=qIndex[i-1];per[g][1]++;if(v){a++;per[g][0]++}}
 per.forEach(([d,t],i)=>{document.getElementById('j-g'+(i+1)).textContent=`${d}/${t}`;document.getElementById('gn'+(i+1)).textContent=`${d} of ${t} answered`;document.querySelector(`[data-for="g${i+1}"]`).classList.toggle('done',d===t)});
 const tick=(id,pre,len)=>{let d=0;for(let i=1;i<=len;i++)if(document.getElementById(pre+i).checked)d++;document.getElementById('j-'+id).textContent=`${d}/${len}`;document.querySelector(`[data-for="${id}"]`).classList.toggle('done',d===len)};
 tick('photos','s',K.shots.length);tick('docs','d',K.docs.length);
 count.textContent=a+' of '+total;fill.style.width=(a/total*100)+'%'};
const load=()=>{try{const d=JSON.parse(localStorage.getItem(KEY)||'{}');for(const f of fields){if(!(f.id in d))continue;f.type==='checkbox'?f.checked=!!d[f.id]:f.value=d[f.id]}}catch(e){}};
let timer;
const save=()=>{const d={};for(const f of fields)d[f.id]=f.type==='checkbox'?f.checked:f.value;
 try{localStorage.setItem(KEY,JSON.stringify(d));saved.textContent='Saved '+new Date().toLocaleTimeString([],{hour:'numeric',minute:'2-digit'})}catch(e){saved.textContent='Not saved: copy your answers out'}};
document.addEventListener('input',()=>{sync();clearTimeout(timer);timer=setTimeout(save,400)});
document.addEventListener('change',()=>{sync();save()});

const text=()=>{const v=id=>document.getElementById(id).value.trim();let o=`${K.title}\n`+K.meta.map(m=>`${m.label}: ${v(m.id)}`).join('\n')+'\n';
 let i=0;for(const g of K.groups){o+=`\n== ${g.title} ==\n`;for(const q of g.questions){i++;const opts=q.options||[];const ok=opts.length?opts.map((t,k)=>`[${document.getElementById('q'+i+'o'+k).checked?'x':' '}] ${t}`).join('\n')+'\n':'';o+=`\n${i}. ${q.q}\n[Fills: ${q.fills}]\n${ok}${v('q'+i)||(opts.length?'':'(no answer)')}\n`}}
 const ticks=(items,pre)=>items.map((x,k)=>`[${document.getElementById(pre+(k+1)).checked?'x':' '}] ${x.item}`).join('\n');
 return o+`\n== Photos taken ==\n${ticks(K.shots,'s')}\n\n== Documents collected ==\n${ticks(K.docs,'d')}\n`};
const copyBtn=document.getElementById('copy');
copyBtn.addEventListener('click',async()=>{try{await navigator.clipboard.writeText(text());copyBtn.textContent='Copied'}catch(e){copyBtn.textContent='Copy blocked: select and copy by hand'}setTimeout(()=>copyBtn.textContent='Copy answers',2500)});
const clr=document.getElementById('clear');let armed=false,at;
clr.addEventListener('click',()=>{if(!armed){armed=true;clr.textContent='Tap again to clear';at=setTimeout(()=>{armed=false;clr.textContent='New interview'},4000);return}
 clearTimeout(at);armed=false;clr.textContent='New interview';for(const f of fields)f.type==='checkbox'?f.checked=false:f.value='';try{localStorage.removeItem(KEY)}catch(e){}sync();saved.textContent='Cleared';scrollTo(0,0)});
// Highlight the section in view in the jump bar.
const links=[...document.querySelectorAll('#jump a')];
const io=new IntersectionObserver(es=>{for(const e of es)if(e.isIntersecting){links.forEach(l=>l.classList.toggle('here',l.dataset.for===e.target.id));const a=links.find(l=>l.dataset.for===e.target.id);if(a){const j=a.parentElement;j.scrollTo({left:a.offsetLeft-j.clientWidth/2+a.clientWidth/2,behavior:'smooth'})}}},{rootMargin:'-40% 0px -55% 0px'});
jumps.forEach(([id])=>io.observe(document.getElementById(id)));
load();
const dt=document.getElementById('m-date');if(!dt.value){const d=new Date();dt.value=`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`}
sync();
}
"""

def pages_of(k):
    seen = []
    for g in k['groups']:
        for q in g['questions']:
            head = q['fills'].split(':')[0].strip() if ':' in q['fills'] else ''
            name = head if head.lower() in PAGES else (None if head.lower() == 'both' else k['page'])
            if name and name not in seen: seen.append(name)
    return seen or [k['page']]

def page(name, k):
    n = sum(len(g['questions']) for g in k['groups'])
    k = dict(k, key=k.get('save_key') or f'bu-{name}-v1')
    search = (f'A {k["title"].lower()} form for Brandon University research profiles, in the BU visual standards: navy header with the '
              f'braid strip, section titles in a left column beside {n} numbered questions with square fields and outlined tags for the page '
              'each answer fills, a sticky progress bar with section links, gold-ruled photo and document checklists and dashed note boxes. '
              'Saves as you type, copies answers as text, and prints as a blank sheet with ruled lines.')
    meta = '\n'.join(f' <label class="f">{esc(m["label"])}<input type="{"date" if m["id"] == "m-date" else "text"}" id="{m["id"]}" autocomplete="off"><span class="blank"></span></label>' for m in k['meta'])
    data = json.dumps(k, ensure_ascii=False).replace('</', '<\\/')
    fonts = (font('figtree-latin.woff2', 'Figtree', '300 900') + font('crimson-text-400-latin.woff2', 'Crimson Text', 400)
             + font('crimson-text-700-latin.woff2', 'Crimson Text', 700))
    css = CSS.replace('BRAID', image('braid.png'))
    return f'''<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{esc(k["title"])}</title>
<meta name="claude:search" content="{esc(search)}">
<!-- Made by pipeline/interview_forms.py from pipeline/interview_kits.json. Edit there, not here. -->
<style>
/* VOICE: a BU field worksheet: plain, welcoming, quick to scan mid-conversation, easy to tap.
   LAYOUT: navy header and braid; each section is a title column beside its questions; print swaps fields for ruled lines. */
{fonts}
{css}
</style>
</head>
<body>
<header class="hero"><div class="wrap">
<p class="brand">Brandon University · Research</p>
<h1>{esc(k["title"])}</h1>
<p class="lede">{esc(k["lede"])}</p>
<ul class="facts"><li class="kit">Kit {esc(k["kit"])}</li><li>{esc(k["time"])}</li><li>{n} questions</li><li>Fills: {esc(" + ".join(pages_of(k)))}</li></ul>
</div></header>
<div class="braid" aria-hidden="true"></div>
<div class="wrap meta-sec"><div class="meta">
{meta}
</div></div>

<div class="bar" role="region" aria-label="Progress and sections"><div class="wrap">
 <div class="bar-row">
  <div class="prog"><b id="count">0 of {n}</b> <span class="w">answered</span><div class="meter"><i id="fill"></i></div></div>
  <span class="saved" id="saved" aria-live="polite"></span>
  <button class="go" id="copy" type="button">Copy answers</button>
  <button id="clear" type="button">New interview</button>
 </div>
 <nav class="jump" id="jump" aria-label="Sections"></nav>
</div></div>

<main class="wrap">
<div id="qs"></div>

<section class="grp{' newpage' if k.get('photos_new_page') else ''}" id="photos" aria-labelledby="h-photos">
<div class="side"><h2 id="h-photos">Photo shot list</h2><p>{esc(k.get("photos_sub"))}</p>
<div class="tbc"><b>Before shooting</b>Clear screens of personal or unpublished data, remove name tags and papers from desks, and keep anyone without signed consent out of frame.</div></div>
<div class="col"><div class="list" id="shots"></div></div>
</section>

<section class="grp" id="docs" aria-labelledby="h-docs">
<div class="side"><h2 id="h-docs">Documents to collect</h2><p>Each one fills a part of the page the interview alone cannot.</p>
<div class="tbc"><b>Never on the page</b>Asset tags, serial numbers, purchase prices, security or access details, unpublished results, or the room number without a yes. <b class="in">Ask first</b> before naming outside clients or funding amounts, and leave out anything said off the record.</div></div>
<div class="col"><div class="list" id="collect"></div></div>
</section>
</main>
<footer class="foot screen"><img src="{image('chevron.png')}" alt=""><p>Answers save in this browser only, on this device. Copy them out when you finish. Works without internet once the page is open.</p></footer>
<script type="application/json" id="kit">{data}</script>
<script>{JS}</script>
</body>
</html>
'''

PDF_JS = r'''
const { chromium } = require('playwright');
(async () => {
  const { jobs, chevron } = JSON.parse(process.argv[process.argv.length - 1]);
  // The BU guide puts the chevron at the bottom left of every page; Chromium draws it in the page footer.
  const footer = `<div style="width:100%;height:.75in;position:relative;margin:0;font:7.5pt Figtree,Calibri,sans-serif;color:#5C5C5C;-webkit-print-color-adjust:exact">
    <img src="${chevron}" style="position:absolute;left:.6in;bottom:0;width:.62in">
    <span style="position:absolute;right:.6in;bottom:.3in"><span class="title"></span> · page <span class="pageNumber"></span> of <span class="totalPages"></span></span></div>`;
  const b = await chromium.launch(); const p = await b.newPage();
  for (const [src, out] of jobs) {
    await p.goto('file://' + src); await p.evaluate(() => localStorage.clear()); await p.reload();
    await p.evaluate(() => document.querySelectorAll('input[type=date]').forEach(d => d.value = ''));
    await p.pdf({ path: out, format: 'Letter', preferCSSPageSize: true, printBackground: true,
                  displayHeaderFooter: true, headerTemplate: '<span></span>', footerTemplate: footer });
  }
  await b.close();
})();
'''

def main():
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument('--pdf', action='store_true', help='also print each form to <name>-printable.pdf')
    a = ap.parse_args()
    kits = json.loads(DATA.read_text(encoding='utf-8'))['kits']
    jobs = []
    for name, k in kits.items():
        path = OUT / f'{name}.html'
        path.write_text(page(name, k), encoding='utf-8')
        print('wrote', path.relative_to(ROOT))
        jobs.append([str(path), str(OUT / f'{name}-printable.pdf')])
    if a.pdf:
        subprocess.run(['node', '-e', PDF_JS, json.dumps({'jobs': jobs, 'chevron': image('chevron.png')})], check=True)
        for _, out in jobs: print('wrote', pathlib.Path(out).relative_to(ROOT))

if __name__ == '__main__':
    main()
