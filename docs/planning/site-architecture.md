# Site architecture plan

Goal: a site that can follow the project in any direction without a rewrite. Agreed with halo on 2026-12-11.

## The problem

Before this plan, the prototype lived in three places that didn't agree:

- the design canvas (page drafts, no build script, no Home, People or Knowledge Mobilization Suite pages);
- one hand-edited, 363 KB `index.html` on the `gh-pages` branch;
- `content/records.csv` (people and flyers), while most other content was typed directly into the HTML.

Every change meant patching a built file, and a pivot meant starting over.

## The decision

**One repo, content as data, templates as components, automatic deploy.**

- **Astro** static site in this repo. It builds plain HTML, so it can be hosted anywhere (GitHub Pages now, a BU host later) without a rewrite.
- **Content collections** with schemas for the PLAN §3 data model (people, facilities, equipment, projects, services). Pages are templates over that data.
- **Shared components** (header, footer, cards, profile blocks, BU brand tokens), so a redesign edits one place.
- **Build-time checks**, including a test that fails if a serial number, asset tag or cost reaches public data (PLAN §2).
- **GitHub Actions** builds and deploys on every merge to `main`. Nobody edits built files.
- **No headless CMS yet.** Data files move cleanly into one later. A git-based editor (Decap or Sveltia) can give Comms browser editing first.

## Phases

1. **Rescue** ✅ Every existing source copied into [`legacy/`](../../legacy/README.md), frozen.
2. **Rebuild** ✅ All 13 pages ported to [`site/`](../../site/README.md) on 2026-12-11, including the Partner page, home audience cards and facility costs from the `claude/partner-handoff` branch. Each page was checked against the legacy one at 1440 px and 390 px (same layout, no console errors, axe 0 violations). Real URLs replace `#` links; the home page sends old `/#route` links on. The Actions deploy is ready and runs by hand, so the switch from the prototype is a deliberate step.
3. **Content model** (started). `facilities.csv`, `equipment.csv` and `projects.csv` join `records.csv`, each with a strict schema, and equipment links to facilities by id. The build-time public data check is in place (`site/scripts/check-public-data.mjs`). The long text of the eight detailed pages is now data too: one YAML file per page in `content/pages/`, each with a strict schema, and the privacy check reads those files as well. The page files keep only layout and section headings. Still to do: flyers built from the same data.
4. **Editing for non-coders.** Git-based editor, or a headless CMS if hosting goes that way.

## Rules from now on

- Don't edit `gh-pages` or `legacy/` by hand. Change sources and rebuild.
- The canvas is for sketching new designs. Once a design is agreed, it's built in the repo.
