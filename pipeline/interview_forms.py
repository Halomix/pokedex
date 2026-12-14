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

def font(name, family, weight):
    data = base64.b64encode((FONTS / name).read_bytes()).decode()
    return f'@font-face{{font-family:"{family}";font-style:normal;font-weight:{weight};font-display:swap;src:url(data:font/woff2;base64,{data}) format("woff2")}}'

CSS = r"""
:root{color-scheme:light dark;
 --bg:light-dark(#F3F5F8,#0b1520);--card:light-dark(#FFFFFF,#13212f);--ink:light-dark(#1d2630,#e7ecf1);--soft:light-dark(#5b6670,#a9b5c1);
 --navy:light-dark(#003057,#9cc3e6);--line:light-dark(#dde3e9,#263748);--field:light-dark(#F7F9FB,#0f1c29);--focus:light-dark(#005283,#9cc3e6);
 --gold:#EAAA00;--sel:light-dark(#fdbf4266,#fdbf4244);
 --t-profile-bg:light-dark(#E3EEF8,#1b3550);--t-profile:light-dark(#003057,#cfe2f3);
 --t-space-bg:light-dark(#FFF1CC,#3d3210);--t-space:light-dark(#5E4500,#f6dc94);
 --t-both-bg:light-dark(#003057,#cfe2f3);--t-both:light-dark(#FFFFFF,#0b1520);
 --t-card-bg:light-dark(#ECEFF2,#24313e);--t-card:light-dark(#3a4550,#d4dbe2)}
*{box-sizing:border-box;min-width:0}
::selection{background:var(--sel)}
html{scroll-padding-top:132px}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.55 Figtree,system-ui,sans-serif;caret-color:var(--navy);-webkit-text-size-adjust:100%}
.sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0)}
.hero{background:#003057;color:#fff;border-bottom:4px solid var(--gold)}
.hero-in{max-width:820px;margin:0 auto;padding:22px 20px 38px}
.brand{display:flex;align-items:center;gap:10px;font-size:13px;letter-spacing:.06em;text-transform:uppercase;color:#c9d6e3;font-weight:600}
.kit{display:inline-flex;align-items:center;justify-content:center;min-width:30px;height:30px;padding:0 8px;border-radius:15px;background:var(--gold);color:#003057;font-weight:800;letter-spacing:0;font-size:14px}
h1,h2{font-family:"Crimson Text",Georgia,serif;font-weight:700;line-height:1.05;text-wrap:balance;margin:0}
h1{font-size:clamp(34px,6vw,48px);margin-top:18px}
.lede{margin:10px 0 0;max-width:64ch;color:#dfe7ef;font-size:17px}
.facts{display:flex;flex-wrap:wrap;gap:8px;margin:18px 0 0;padding:0;list-style:none}
.facts li{padding:5px 12px;border:1px solid #2f5b85;border-radius:16px;font-size:14px;color:#e8eef4}
main{max-width:820px;margin:0 auto;padding:0 20px 80px}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px}
.meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px;padding:18px 20px;margin-top:-22px;position:relative;box-shadow:0 6px 20px rgba(0,30,60,.08)}
label.f{display:block;font-size:13px;font-weight:700;color:var(--soft);letter-spacing:.02em}
input[type=text],input[type=date],textarea{display:block;width:100%;margin-top:6px;font:inherit;font-size:16px;color:var(--ink);background:var(--field);border:1.5px solid var(--line);border-radius:8px;padding:11px 12px;transition:border-color .15s,background .15s}
input:hover,textarea:hover{border-color:light-dark(#b8c3ce,#3a4e62)}
input:focus-visible,textarea:focus-visible{outline:none;border-color:var(--focus);background:var(--card);box-shadow:0 0 0 3px light-dark(#00528326,#9cc3e633)}
textarea{min-height:92px;resize:vertical;line-height:1.5;field-sizing:content}
.blank{display:none}
.bar{position:sticky;top:0;z-index:5;margin:18px -20px 0;padding:10px 20px 8px;background:color-mix(in srgb,var(--bg) 92%,transparent);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
.bar-row{display:flex;align-items:center;gap:10px 14px;flex-wrap:wrap}
.prog{flex:1 1 180px;font-size:14px;color:var(--soft)}
.prog b{color:var(--ink);font-variant-numeric:tabular-nums}
.meter{height:6px;background:var(--line);border-radius:3px;margin-top:6px;overflow:hidden}
.meter i{display:block;height:100%;width:0;background:var(--gold);border-radius:3px;transition:width .4s cubic-bezier(.16,1,.3,1)}
.saved{font-size:13px;color:var(--soft);min-width:8ch}
button{font:inherit;font-size:15px;font-weight:700;min-height:44px;padding:0 18px;border-radius:22px;cursor:pointer;border:1.5px solid var(--navy);background:var(--card);color:var(--navy)}
button.go{background:light-dark(#003057,#9cc3e6);color:light-dark(#fff,#0b1520);border-color:light-dark(#003057,#9cc3e6)}
button:hover{filter:brightness(1.1)}
button:focus-visible,.jump a:focus-visible,.opt input:focus-visible+span,.chk input:focus-visible{outline:3px solid var(--focus);outline-offset:2px}
.jump{display:flex;gap:6px;overflow-x:auto;scrollbar-width:none;margin:10px -20px 0;padding:0 20px 2px}
.jump::-webkit-scrollbar{display:none}
.jump a{flex:0 0 auto;display:inline-flex;align-items:center;gap:6px;min-height:36px;padding:0 13px;border-radius:18px;background:var(--card);border:1px solid var(--line);color:var(--ink);text-decoration:none;font-size:14px;font-weight:600;white-space:nowrap}
.jump a small{font-weight:500;color:var(--soft);font-variant-numeric:tabular-nums}
.jump a.done small{color:light-dark(#2f7d32,#8bd48e)}
.jump a.here{background:light-dark(#003057,#9cc3e6);border-color:light-dark(#003057,#9cc3e6);color:light-dark(#fff,#0b1520)}.jump a.here small{color:light-dark(#c9d6e3,#1b3550)}
.grp{margin-top:36px}
.grp-h{display:flex;align-items:baseline;flex-wrap:wrap;gap:4px 12px;margin:0 4px 12px}
.grp-h h2{font-size:30px;color:var(--navy)}
.grp-h p{margin:0;color:var(--soft);font-size:15px;flex:1 1 200px}
.grp-h .gn{font:700 14px Figtree,sans-serif;color:var(--soft);font-variant-numeric:tabular-nums}
.q{position:relative;padding:18px 20px 20px 64px;margin-bottom:12px;transition:border-color .2s,box-shadow .2s}
.q:focus-within{border-color:light-dark(#9fb6cc,#3e5d7c);box-shadow:0 6px 20px rgba(0,30,60,.08)}
.q .n{position:absolute;left:18px;top:17px;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;background:var(--t-profile-bg);color:var(--navy);font-variant-numeric:tabular-nums;transition:background .2s}
.q.has .n{background:var(--gold);color:#003057}
.q .n i{display:none;font-style:normal}.q.has .n b{display:none}.q.has .n i{display:inline}
.q label.qt{display:block;font-weight:700;font-size:17px;line-height:1.4}
.tags{display:flex;flex-wrap:wrap;align-items:center;gap:6px 8px;margin:7px 0 0;font-size:13px;color:var(--soft)}
.tag{display:inline-block;padding:2px 9px;border-radius:10px;font-size:12px;font-weight:700;letter-spacing:.02em}
.tag.profile{background:var(--t-profile-bg);color:var(--t-profile)}
.tag.space{background:var(--t-space-bg);color:var(--t-space)}
.tag.both{background:var(--t-both-bg);color:var(--t-both)}
.tag.card{background:var(--t-card-bg);color:var(--t-card)}
.ans{margin-top:12px}
.opts{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px}
.opt{position:relative;cursor:pointer}
.opt input{position:absolute;opacity:0;width:1px;height:1px}
.opt span{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 16px;border-radius:22px;border:1.5px solid var(--line);background:var(--field);font-weight:600;font-size:15px;transition:background .15s,border-color .15s,color .15s}
.opt span::before{content:"";width:16px;height:16px;border-radius:4px;border:1.5px solid light-dark(#8a96a2,#6b7d8f);flex:0 0 auto}
.opt:hover span{border-color:light-dark(#9fb6cc,#3e5d7c)}
.opt input:checked+span{background:light-dark(#003057,#9cc3e6);border-color:light-dark(#003057,#9cc3e6);color:light-dark(#fff,#0b1520)}
.opt input:checked+span::before{border-color:var(--gold);background:var(--gold) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath d='M3.5 8.5l3 3 6-7' fill='none' stroke='%23003057' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/14px no-repeat}
.opts+textarea{min-height:52px}
.lines,.printed{display:none}
.list{padding:6px 20px}
.chk{display:grid;grid-template-columns:30px minmax(0,1fr);gap:2px 10px;align-items:start;padding:13px 0;border-top:1px solid var(--line);cursor:pointer}
.chk:first-child{border-top:0}
.chk input{width:22px;height:22px;margin:1px 0 0;accent-color:#003057;cursor:pointer}
.chk b{font-weight:700}.chk small{grid-column:2;color:var(--soft);font-size:14px}
.chk:has(input:checked) b{text-decoration:line-through;text-decoration-color:var(--gold);text-decoration-thickness:2px;color:var(--soft)}
.note{font-size:15px;background:light-dark(#FFF8E1,#2a2412);border:1px solid light-dark(#f1dc9b,#4a3f1c);border-radius:10px;padding:12px 14px;margin-top:12px}
.foot{margin-top:40px;text-align:center;color:var(--soft);font-size:14px}
@media(max-width:600px){.meta{grid-template-columns:minmax(0,1fr);gap:10px}.q{padding:16px 16px 18px 56px}.q .n{left:14px}.grp-h h2{font-size:26px}.grp-h p{flex-basis:100%}.grp-h .gn{display:none}html{scroll-padding-top:112px}.bar{padding:8px 16px 6px;margin:14px -16px 0}.bar-row{flex-wrap:nowrap;gap:8px}.prog{flex:1 1 auto;font-size:13px}.saved{display:none}button{min-height:40px;padding:0 12px;font-size:13.5px;white-space:nowrap;flex:0 0 auto}.prog .w{display:none}.jump{margin:8px -16px 0;padding:0 16px 2px}.jump a{min-height:34px;font-size:13px}main{padding:0 16px 64px}.hero-in{padding:18px 16px 34px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
@page{size:letter;margin:.55in .6in}
@media print{
 :root{color-scheme:light;--bg:#fff;--card:#fff;--ink:#111;--soft:#4a5560;--navy:#003057;--line:#c3cbd3}
 body{font-size:10.5pt;background:#fff}
 .hero{background:none;color:#003057;border-bottom:2px solid #EAAA00}
 .hero-in{padding:0 0 10px;max-width:none}
 .brand{color:#4a5560}.kit{height:22px;min-width:24px;font-size:11pt}
 h1{font-size:26pt;margin-top:8px}.lede{color:#333;font-size:10.5pt}
 .facts{margin-top:8px}.facts li{border-color:#c3cbd3;color:#333;font-size:9pt;padding:2px 9px}
 main{max-width:none;padding:0}
 .card{border:0;border-radius:0;box-shadow:none!important}
 .meta{margin:12px 0 0;padding:0;gap:6px 24px}
 .meta label.f{color:#111}
 input[type=text],input[type=date]{display:none}
 .blank{display:block;border-bottom:1px solid #8a949e;height:24px}
 .bar,.screen{display:none}
 .grp{margin-top:16px}.grp-h{margin:0 0 4px}.grp-h h2{font-size:17pt}.grp-h .gn{display:none}
 .sec-head{break-inside:avoid}
 .q{padding:8px 0 4px 34px;margin:0;break-inside:avoid;border-top:1px solid #e1e6eb}
 .q .n{left:0;top:8px;width:22px;height:22px;font-size:9pt;background:none!important;border:1.2px solid #003057}
 .q.has .n b{display:inline}.q .n i{display:none!important}
 .q label.qt{font-size:11pt}
 .tags{margin-top:2px;font-size:8.5pt}.tag{background:none!important;color:#4a5560!important;border:1px solid #c3cbd3;padding:0 6px;font-size:8pt}
 .ans{margin-top:4px}
 .q textarea{display:none}
 .q .lines{display:block;height:calc(var(--l,3) * 24px);background:repeating-linear-gradient(to bottom,transparent 0 23px,#b9c1c9 23px 24px)}
 .q.has .lines{display:none}.q.has .printed{display:block;white-space:pre-wrap;margin-top:2px}
 .opts{gap:2px 20px;margin:2px 0}
 .opt span{min-height:0;padding:0;border:0;background:none!important;color:#111!important;font-weight:500;font-size:10pt}
 .opt span::before{width:11px;height:11px;border:1.2px solid #333;border-radius:2px}
 .opt input:checked+span::before{background:#003057;border-color:#003057}
 .list{padding:0}.chk{padding:6px 0;break-inside:avoid}
 .chk input{appearance:none;width:13px;height:13px;border:1.2px solid #333;border-radius:2px}
 .chk input:checked{background:#003057}
 .chk:has(input:checked) b{text-decoration:none;color:#111}
 .note{background:none;border:1px solid #c3cbd3;break-inside:avoid;font-size:9.5pt}
 .grp.newpage{break-before:page}
 .foot{display:none}
}
"""

JS = r"""
{
const K=JSON.parse(document.getElementById('kit').textContent);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
const PAGES={profile:['Profile','profile'],'lab page':['Lab page','space'],'facility page':['Facility page','space'],card:['Card','card'],both:['Both','both']};
const tagOf=f=>{const m=/^([A-Za-z ]+):\s*(.*)$/.exec(f||'');const p=m&&PAGES[m[1].toLowerCase()];const [name,cls]=p||PAGES[K.page.toLowerCase()];return `<span class="tag ${cls}">${name}</span><span>${esc(p?m[2]:f)}</span>`};
let n=0;const qIndex=[];
const qhtml=(q,g)=>{n++;qIndex.push(g);const o=q.options||[];return `<div class="q card" style="--l:${q.lines||3}"><span class="n" aria-hidden="true"><b>${n}</b><i>&#10003;</i></span><label class="qt" for="q${n}"><span class="sr">${n}. </span>${esc(q.q)}</label><div class="tags">${tagOf(q.fills)}</div><div class="ans">${o.length?`<div class="opts" role="group" aria-label="Options">`+o.map((t,k)=>`<label class="opt"><input type="checkbox" id="q${n}o${k}"><span>${esc(t)}</span></label>`).join('')+`</div>`:''}<textarea id="q${n}" rows="${o.length?1:3}"${o.length?' placeholder="Notes" aria-label="Notes"':''}></textarea><div class="lines"></div><div class="printed"></div></div></div>`};
document.getElementById('qs').innerHTML=K.groups.map((g,gi)=>{const qs=g.questions;return `<section class="grp" id="g${gi+1}"><div class="sec-head"><div class="grp-h"><h2>${esc(g.title)}</h2><p>${esc(g.sub)}</p><span class="gn" id="gn${gi+1}"></span></div>${qhtml(qs[0],gi)}</div>`+qs.slice(1).map(q=>qhtml(q,gi)).join('')+`</section>`}).join('');
const list=(id,items,pre)=>document.getElementById(id).innerHTML=items.map((x,i)=>`<label class="chk"><input type="checkbox" id="${pre}${i+1}"><span><b>${pre==='s'?(i+1)+'. ':''}${esc(x.item)}</b></span>${x.note?`<small>${esc(x.note)}</small>`:''}</label>`).join('');
list('shots',K.shots,'s');list('collect',K.docs,'d');
const jumps=[...K.groups.map((g,i)=>[`g${i+1}`,g.title]),['photos','Photos'],['docs','Documents']];
document.getElementById('jump').innerHTML=jumps.map(([id,t])=>`<a href="#${id}" data-for="${id}">${esc(t)} <small id="j-${id}"></small></a>`).join('');

const KEY=K.key,total=n;
const fields=[...document.querySelectorAll('input,textarea')];
const count=document.getElementById('count'),fill=document.getElementById('fill'),saved=document.getElementById('saved');
const sync=()=>{let a=0;const per=K.groups.map(()=>[0,0]);
 for(let i=1;i<=total;i++){const t=document.getElementById('q'+i),q=t.closest('.q'),v=t.value.trim()||q.querySelector('.ans input:checked');q.classList.toggle('has',!!v);q.querySelector('.printed').textContent=t.value;const g=qIndex[i-1];per[g][1]++;if(v){a++;per[g][0]++}}
 per.forEach(([d,t],i)=>{const s=`${d}/${t}`;document.getElementById('j-g'+(i+1)).textContent=s;document.getElementById('gn'+(i+1)).textContent=s;document.querySelector(`[data-for="g${i+1}"]`).classList.toggle('done',d===t)});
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
    search = (f'A {k["title"].lower()} form for a university research website: {n} questions in cards tagged with the page each answer '
              'fills, tap-friendly options, a sticky progress bar with section links, and photo and document checklists. Navy and gold, serif '
              'headings. Saves as you type, copies answers as text, and prints as a blank sheet with ruled lines.')
    meta = '\n'.join(f' <label class="f">{esc(m["label"])}<input type="{"date" if m["id"] == "m-date" else "text"}" id="{m["id"]}" autocomplete="off"><span class="blank"></span></label>' for m in k['meta'])
    data = json.dumps(k, ensure_ascii=False).replace('</', '<\\/')
    fonts = font('figtree-latin.woff2', 'Figtree', '300 900') + font('crimson-text-700-latin.woff2', 'Crimson Text', 700)
    return f'''<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{esc(k["title"])}</title>
<meta name="claude:search" content="{esc(search)}">
<!-- Made by pipeline/interview_forms.py from pipeline/interview_kits.json. Edit there, not here. -->
<style>
/* VOICE: a field worksheet; calm, quick to scan mid-conversation, easy to tap.
   LAYOUT: navy header, one column of question cards, sticky progress and section links; print swaps fields for ruled lines. */
{fonts}
{CSS}
</style>
</head>
<body>
<header class="hero"><div class="hero-in">
<div class="brand"><span class="kit">{esc(k["kit"])}</span>Brandon University Research · {esc(k["tag"])}</div>
<h1>{esc(k["title"])}</h1>
<p class="lede">{esc(k["lede"])}</p>
<ul class="facts"><li>{esc(k["time"])}</li><li>{n} questions</li><li>Fills: {esc(" + ".join(pages_of(k)))}</li></ul>
</div></header>
<main>
<div class="meta card">
{meta}
</div>

<div class="bar" role="region" aria-label="Progress and sections">
 <div class="bar-row">
  <div class="prog"><b id="count">0 of {n}</b> <span class="w">answered</span><div class="meter"><i id="fill"></i></div></div>
  <span class="saved" id="saved" aria-live="polite"></span>
  <button class="go" id="copy" type="button">Copy answers</button>
  <button id="clear" type="button">New interview</button>
 </div>
 <nav class="jump" id="jump" aria-label="Sections"></nav>
</div>

<div id="qs"></div>

<section class="grp{' newpage' if k.get('photos_new_page') else ''}" id="photos">
<div class="sec-head"><div class="grp-h"><h2>Photo shot list</h2><p>{esc(k.get("photos_sub"))}</p></div>
<div class="card list" id="shots"></div></div>
<p class="note"><b>Before shooting:</b> clear screens of personal or unpublished data, remove name tags and papers from desks, and keep anyone without signed consent out of frame.</p>
</section>

<section class="grp" id="docs">
<div class="sec-head"><div class="grp-h"><h2>Documents to collect</h2><p>Each one fills a part of the page the interview alone cannot.</p></div>
<div class="card list" id="collect"></div></div>
<p class="note"><b>Never on the page:</b> asset tags, serial numbers, purchase prices, security or access details, unpublished results, or the room number without a yes. <b>Ask first</b> before naming outside clients or funding amounts, and leave out anything said off the record.</p>
</section>

<p class="foot screen">Answers save in this browser only, on this device. Copy them out when you finish. Works without internet once the page is open.</p>
</main>
<script type="application/json" id="kit">{data}</script>
<script>{JS}</script>
</body>
</html>
'''

PDF_JS = r'''
const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch(); const p = await b.newPage();
  for (const [src, out] of JSON.parse(process.argv[process.argv.length - 1])) {
    await p.goto('file://' + src); await p.evaluate(() => localStorage.clear()); await p.reload();
    await p.evaluate(() => document.querySelectorAll('input[type=date]').forEach(d => d.value = ''));
    await p.pdf({ path: out, format: 'Letter', preferCSSPageSize: true, printBackground: true });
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
        subprocess.run(['node', '-e', PDF_JS, json.dumps(jobs)], check=True)
        for _, out in jobs: print('wrote', pathlib.Path(out).relative_to(ROOT))

if __name__ == '__main__':
    main()
