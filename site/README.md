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
- [x] Home (`/`)
- [x] Nick Brown and Dr. Majumder profiles (`/people/nick-brown/`, `/people/mousumi-majumder/`)
- [ ] Facilities, Micro-Analytical Facility, Chemistry labs, Breast Cancer lab, Knowledge Mobilization Suite
- [ ] Equipment
- [ ] Projects, What Were You Wearing?

To port a page:

1. `python3 site/scripts/port-legacy-page.py <route> <page path> [Section]`, for example
   `python3 site/scripts/port-legacy-page.py equipment equipment/index.astro Equipment`. It copies the page's markup and styles
   from `legacy/site/index.html` and rewrites its links and images.
2. Add the route to `PORTED` in `src/lib/routes.ts`.
3. Build and compare it with the prototype page at desktop and phone width.

The generated page is the new source: edit it from then on. Moving its facts out of the markup and into `content/`
comes after all pages are ported.
