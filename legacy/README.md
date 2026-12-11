# Legacy site sources (frozen)

This folder is a snapshot of every source the prototype site had before the move to a proper build in this repo. See the [site architecture plan](../docs/planning/site-architecture.md) for the move itself.

**Don't edit these files.** They are the reference the Astro pages were ported from. Every page is now ported (see [`site/README.md`](../site/README.md)); this folder can be deleted once the new site is published and checked.

## What's here

| Folder | What it is | Where it came from |
| --- | --- | --- |
| [`canvas/`](canvas/) | The 12 page drafts (`*.dc.html`) and the board layout (`canvas.json`) from the design canvas | Design canvas artifact, version `1797001587-86fa`, copied 2026-12-11 |
| [`build/`](build/) | The prototype build script and the People and Partner page generators | Rescued from the scratchpad of the session that built them, 2026-12-11 |
| [`site/`](site/) | The built single-page prototype (`index.html`) with its images | The live `gh-pages` branch, commit `7ab37dd` (Knowledge Mobilization Suite page, 45 Research Experts, Partner with BU page, home audience cards and field browse, facility access and costs) |

### `site/` matches the live site

`site/index.html` is a copy of live `gh-pages` commit `7ab37dd`. The Partner page, home audience cards and facility costs were built in the scratchpad prototype and merged onto the live file; their sources and a porting guide are on the branch `claude/partner-handoff` in `docs/handoff/partner/`.

### Gaps to know about

- The **build script** that turned canvas pages into `site/index.html` is in [`build/`](build/), rescued from the session that wrote it. `node build/build.js <canvas folder>` renders each `*.dc.html` page in Chromium (Playwright) and wraps them in `shell.html`; `people*.js` and `partner*.js` generate the People directory and Partner page. It does not reproduce the Knowledge Mobilization Suite page or later hand edits on `gh-pages`, so treat `site/index.html` as the truth and `build/` as a reference.
- **Home, People directory and the Knowledge Mobilization Suite page have no canvas draft.** They exist only inside `site/index.html`.
- Canvas pages load `./support.js` (the canvas runtime) and show images from canvas-only `/_blob/<id>` addresses. They don't open as normal web pages. The same images are in `site/img/` under readable names.

## Canvas boards

| File | Board |
| --- | --- |
| `Main.dc.html` | Researcher profile, full page (Nick Brown) |
| `DirectoryCard.dc.html` | Directory card (People grid) |
| `NameLine.dc.html` | Name line: prefix, suffix and pronouns |
| `Majumder.dc.html` | Researcher profile: Dr. Mousumi Majumder |
| `Facility.dc.html` | Facility profile, full page |
| `FacilitiesIndex.dc.html` | Facilities directory: all three tiers |
| `FacilityTier1.dc.html` | Tier 1: full profile (Micro-Analytical Facility) |
| `FacilityTier2.dc.html` | Tier 2: short page (Chemistry instrument labs) |
| `EquipmentList.dc.html` | Tier 3: equipment list only |
| `MajumderLab.dc.html` | Tier 1: Breast Cancer Cell & Molecular Research Lab |
| `ProjectsIndex.dc.html` | Projects list |
| `Project.dc.html` | Project page (What Were You Wearing?) |
