# Website

The BU Research site, built with [Astro](https://astro.build). It replaces the hand-edited prototype in [`legacy/`](../legacy/README.md), one page at a time. See the [site architecture plan](../docs/planning/site-architecture.md).

## Run it

Needs Node.js 22.

```bash
cd site
npm install
npm run dev      # live preview at http://localhost:4321/pokedex/
npm run build    # writes the finished site to site/dist/
```

## Where things are

| Path | What it does |
| --- | --- |
| `../content/records.csv` | The content: one row per person or facility. Edit this, not the pages. |
| `src/content.config.ts` | Which columns the site may use. A column not listed here stops the build, so private fields can't reach a page. |
| `src/lib/routes.ts` | Where every page lives. Pages not built here yet link to the live prototype. |
| `src/lib/people.ts` | Turns a spreadsheet row into a People directory entry. |
| `src/layouts/Base.astro` | The shell for every page: head, prototype note, header, footer. |
| `src/components/` | Shared pieces (header, footer). |
| `src/pages/` | One file per page. `people/index.astro` is the People directory. |
| `src/scripts/` | Browser code, such as People search and filters. |
| `src/styles/` | Shared BU styles, plus one file per page. |
| `public/img/` | Photos and logos, served as they are. |

## Pages built so far

- [x] People directory (`/people/`)
- [ ] Home (until it's built, `/` sends visitors to People)
- [ ] Nick Brown and Dr. Majumder profiles
- [ ] Facilities, Micro-Analytical Facility, Chemistry labs, Breast Cancer lab, Knowledge Mobilization Suite
- [ ] Equipment
- [ ] Projects, What Were You Wearing?

To port a page, copy its markup from the matching `<template id="p-…">` in `legacy/site/index.html`, use `Base.astro` for the shell, move its facts into `content/`, then add its route to `PORTED` in `src/lib/routes.ts`.
