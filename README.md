# Pokedex

Pokedex is just this repository's name. It holds a Brandon University research discovery website, which will have its own public name. The public site will help visitors find BU researchers, explore equipment and facilities, and discover the projects that connect them.

This repository contains the site (`site/`), its content (`content/`), a trial of keeping that content in WordPress (`wordpress/`), planning documents, design standards, interview materials, a private-data triage script and the old prototypes.

## Start here

- [Project plan](docs/PLAN.md) — purpose, data model, public-data policy and implementation phases.
- [Documentation index](docs/README.md) — plans, design standards, fact checks and interview materials.
- [Nick Brown profile prototype](review/nick-brown/index.html) — draft for review, not an approved public profile.
- [Brand assets](brand/README.md) — official BU logos, graphics, banners and video.
- [Inventory triage](pipeline/README.md) — how to run the existing local data script.

## Repository structure

| Folder | What's inside |
| --- | --- |
| [`docs/`](docs/) | Project plan and human-readable documentation |
| [`docs/planning/`](docs/planning/) | Facilities and research-centres plans |
| [`docs/design/`](docs/design/) | BU brand guidelines, page design plans and content templates |
| [`docs/verification/`](docs/verification/) | Source checks and outstanding facts to verify |
| [`docs/interview/`](docs/interview/) | Browser interview forms and printable questionnaires |
| [`brand/`](brand/) | Official BU visual assets |
| [`pipeline/`](pipeline/) | Local inventory processing scripts |
| [`review/`](review/) | Working prototypes for feedback |
| [`legacy/`](legacy/) | Frozen copy of the prototype site and canvas page drafts, kept as the reference while the site is rebuilt ([plan](docs/planning/site-architecture.md)) |

## Data and publication

Keep the source inventory and working spreadsheets in the local, gitignored `data/raw/` folder. Never commit serial numbers, asset tags, costs, credentials or private inventory details. Confirm facility access, equipment status and profile content with their owners before publication. Follow the public-data policy in the [project plan](docs/PLAN.md) and BU Communications' approval process.

The review and interview HTML files retain their existing paths so links and embedded assets continue to work.
