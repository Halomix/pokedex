#!/usr/bin/env python3
"""Turn one prototype page into an Astro page, as a starting point for porting it.

    python3 site/scripts/port-legacy-page.py <route> <astro page path> [Section]

Reads <template id="p-<route>"> from legacy/site/index.html and writes:
  - site/src/pages/<astro page path>  the page's <main> content inside the Base layout
  - site/src/styles/<route>.css       the page's own styles

Links to other prototype pages (href="#route") become pageUrl('route'); images become asset('img/...').
Links within the page (href="#section-id") and placeholder links (href="#") are kept.
The output is the page's new source: edit it from then on, don't regenerate it.
"""
import re, sys, pathlib

ROOT = pathlib.Path(__file__).resolve().parents[2]
route, out_rel = sys.argv[1], sys.argv[2]
section = sys.argv[3] if len(sys.argv) > 3 else ''

html = (ROOT / 'legacy/site/index.html').read_text(encoding='utf8')
pages = dict(re.findall(r'<template id="p-([\w-]+)">(.*?)</template>', html, re.S))
style, body = re.match(r'<style>(.*?)</style>(.*)', pages[route], re.S).groups()
main = re.search(r'<main>(.*?)</main>', body, re.S).group(1).strip('\n')
h1 = re.search(r'<h1[^>]*>(.*?)</h1>', main, re.S)
title = re.sub(r'<[^>]+>', '', h1.group(1)).strip() if h1 and route != 'home' else ''

if '{' in main or '}' in main:
    sys.exit(f'! {route}: page text has braces, which Astro would read as code. Escape them first.')

ids = set(re.findall(r' id="([^"]+)"', main))
def link(m):
    target = m.group(1)
    if target == '' or target in ids:
        return m.group(0)                                   # placeholder or same-page anchor
    if target not in pages:
        sys.exit(f'! {route}: link to "#{target}" is neither a page nor an id on this page')
    return f'href={{pageUrl({target!r})}}'
main = re.sub(r'href="#([\w-]*)"', link, main)
main = re.sub(r'src="(img/[^"]+)"', lambda m: f'src={{asset({m.group(1)!r})}}', main)

css = re.sub(r':host\{[^}]*\}\n?', '', style).replace('url(img/braid.png)', 'url(../assets/braid.png)')
if 'url(img/' in css:
    sys.exit(f'! {route}: styles use another image; move it to src/assets and fix the url')
(ROOT / f'site/src/styles/{route}.css').write_text(f'/* {route}: styles from the prototype page. */\n{css.strip()}\n', encoding='utf8')

out = ROOT / 'site/src/pages' / out_rel
depth = len(pathlib.Path(out_rel).parts) - 1
up = '../' * (depth + 1)
props = (f' title="{title}"' if title else '') + (f' current="{section}"' if section else '')
out.parent.mkdir(parents=True, exist_ok=True)
out.write_text(f'''---
// Ported from the prototype page "#{route}" (legacy/site/index.html).
import Base from '{up}layouts/Base.astro';
import {{ asset, pageUrl }} from '{up}lib/routes';
import '{up}styles/{route}.css';
---
<Base{props}>
{main}
</Base>
''', encoding='utf8')
print(f'{route} -> site/src/pages/{out_rel} ({len(main)} chars), site/src/styles/{route}.css')
