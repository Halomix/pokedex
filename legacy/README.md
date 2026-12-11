# Legacy site sources (frozen)

This folder is a snapshot of every source the prototype site had before the move to a proper build in this repo. See the [site architecture plan](../docs/planning/site-architecture.md) for the move itself.

**Don't edit these files.** They are the reference for porting each page, so they stay as they were. Pages are rebuilt from them, then this folder can be deleted.

## What's here

| Folder | What it is | Where it came from |
| --- | --- | --- |
| [`canvas/`](canvas/) | The 12 page drafts (`*.dc.html`) and the board layout (`canvas.json`) from the design canvas | Design canvas artifact, version `1797001587-86fa`, copied 2026-12-11 |
| [`site/`](site/) | The built single-page prototype (`index.html`) with its images | The live `gh-pages` branch (commit `78f0924`), plus two changes that are **not live yet** (listed below) |

### `site/` is ahead of the live site

`site/index.html` = live `gh-pages` + these two pending changes, so the port starts from the newest content:

1. **Knowledge Mobilization Suite page** (`#knowledge-mobilization-suite`) and its 9 `img/suite-*.jpg` photos, from branch `claude/project-thread-icnv3w`.
2. **8 more Research Experts** in the People directory (45 people in all), matching `content/records.csv` from PR #1.

Neither change goes live because it is in this folder. GitHub Pages still serves the `gh-pages` branch only.

### Gaps to know about

- The **build script (`build.js`) that turned canvas pages into `site/index.html` was never saved** anywhere. It can't be recovered. The new build replaces it.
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
