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
2. **Rebuild** (in progress: Astro set up in [`site/`](../../site/README.md); People, Home and the two researcher profiles ported). Scaffold Astro and port pages one at a time, People directory first (already fed by `records.csv`). Compare each page with the legacy one. Switch to the Actions deploy only when all pages are ported. Real URLs replace `#` links, with redirects for old links that were shared.
3. **Content model.** Split data into the collections above. Flyers build from the same data.
4. **Editing for non-coders.** Git-based editor, or a headless CMS if hosting goes that way.

## Rules from now on

- Don't edit `gh-pages` or `legacy/` by hand. Change sources and rebuild.
- The canvas is for sketching new designs. Once a design is agreed, it's built in the repo.
