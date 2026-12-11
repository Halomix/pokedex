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

`npm run build` also runs the public data check before and after the build (`scripts/check-public-data.mjs`). It stops the build if a serial number, asset tag, finance code, cost or room-number column reaches `content/` or a built page (PLAN.md §2). Run it on its own with `npm run check:data`.

## Where things are

| Path | What it does |
| --- | --- |
| `../content/records.csv` | People and facility contacts: one row per person or facility. Also the facility "Access and costs" columns. |
| `../content/facilities.csv` | Everything on the Facilities page: full-profile cards, "More labs and spaces", research centres. |
| `../content/equipment.csv` | Showcase items on the Equipment page. `facility` links an item to a row in `facilities.csv`. |
| `../content/projects.csv` | Projects on the Projects page. `sample` = `yes` marks a design placeholder. |
| `../content/pages/` | The words on the eight detailed pages, one YAML file each (see rule 12 in the [content README](../content/README.md)). |
| `src/lib/page-schemas.ts` | What each file in `content/pages/` may contain, one schema per page. An unknown or missing field stops the build. |
| `src/lib/wordpress.ts` | Reads the same content from WordPress instead, when the build is given `WP_URL` (a trial: see [`wordpress/`](../wordpress/README.md)). |
| `src/lib/text.ts` | `pageText('page-name')` reads a page's text file; `inline()` turns `*italic*` and `**bold**` into HTML and escapes the rest. |
| `src/content.config.ts` | Which columns each spreadsheet may have. A column not listed stops the build, so private fields can't reach a page. Links to facilities and pages are checked too. |
| `src/lib/routes.ts` | Where every page lives. Links use a route name (`pageUrl('nick-brown')`), never a path. |
| `src/lib/people.ts` | Turns a spreadsheet row into a People directory entry. |
| `src/lib/csv.ts` | Reads the spreadsheets. Use `inFileOrder()` to list rows in spreadsheet order. |
| `src/layouts/Base.astro` | The shell for every page: head, prototype note, header, footer, "not wired up yet" messages. |
| `src/components/` | Shared pieces: header, footer, facility "Access and costs". |
| `src/pages/` | One file per page, at the same path as its address. |
| `src/scripts/` | Browser code: People search and filters, the Partner form. |
| `src/styles/` | Shared BU styles, plus one file per page that needs more. |
| `public/img/` | Photos and logos, served as they are. |
| `scripts/` | Build checks (public data). |

## Pages

All the prototype's pages are ported and match it at desktop and phone widths.

| Address | Page | Content from |
| --- | --- | --- |
| `/` | Home | People counts from `records.csv`; old prototype links (`/#nick-brown`) are sent on to the new address |
| `/people/` | People directory. Filters can be set by link: `?avail=Collaboration`, `?dept=Biology`, `?tag=…`, `?q=…` | `records.csv` |
| `/people/nick-brown/`, `/people/mousumi-majumder/` | Researcher profiles | `content/pages/`; name, intro, email and links from `records.csv` |
| `/equipment/` | Equipment | `equipment.csv` (filter counts are from the full inventory triage) |
| `/facilities/` | Facilities | `facilities.csv` |
| `/facilities/micro-analytical-facility/`, `/facilities/breast-cancer-lab/` | Tier 1 facilities | `content/pages/`; name, intro, email and "Access and costs" from `records.csv` |
| `/facilities/chemistry-labs/`, `/facilities/knowledge-mobilization-suite/` | Facility pages | `content/pages/`; names from `facilities.csv` and `records.csv` |
| `/projects/`, `/projects/what-were-you-wearing/` | Projects | `projects.csv`; project page text in `content/pages/` |
| `/partner/` | Partner with BU, with the "Describe your challenge" form (checks the entries, sends nothing) | `content/pages/partner.yaml` |

To add a page: create it under `src/pages/`, add its route to `ROUTES` in `src/lib/routes.ts`, and link to it with `pageUrl()`. Keep its words out of the page file: add `content/pages/<route>.yaml`, a schema for it in `src/lib/page-schemas.ts` (and to the `pageSchema` list at the bottom), and read it with `pageText('<route>')`. Section headings stay in the page file with the layout.

## Publishing

The **Site build** workflow builds every pull request. Publishing replaces the live prototype on GitHub Pages, so it only runs by hand: Actions → Site build → Run workflow on `main`, with "deploy" ticked. Once it has run, set Settings → Pages to deploy from the `gh-pages` branch (it already does today).
