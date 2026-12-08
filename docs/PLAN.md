# Pokedex: Implementation Plan

> Working name. A browsable catalogue of the university's **researchers**, **facilities** and
> **equipment**, built from the capital equipment inventory (`ce_by_building_WORKING.xlsx`).

---

## 1. What the source data actually is

The workbook has **one sheet, "Working inventory": 2,155 rows × 15 columns**. Each row is one
fixed asset from the finance/property register. It is **not** a list of researchers or facilities.
Those have to be *derived* from it and filled in from other sources.

| Column | What it holds | State |
|---|---|---|
| `BUILDING_CODE` / `BUILDING_DESC` | 26 buildings (BB = Brodie, 791 rows; LB = Library, 254; QEB = Music, 181; …) | Complete |
| `DEPARTMENT_CODE` / `DEPARTMENT_DESC` | 95 cost centres, e.g. `BIOLOGY (Dr.Bryan Cassone)` | Complete, but the name in brackets is the **budget holder** (chair/director), not necessarily the researcher who uses the item |
| `PROPERTY_NUM` | Asset tag, unique per row | Complete. 163 tags carry an A/B/C suffix (95 base assets) |
| `GL_CODE` | Finance account (315 distinct) | Complete. Mostly irrelevant to the app |
| `ACQUISITION_DATE` | 1985 → 2026 | Complete |
| `DESCRIPTION` | Free text, usually `ITEM / MAKE / MODEL / SN:serial` | 3 blank. 143 have no `/` structure. 1,278 have a serial |
| `ROOM_NO` | e.g. `2-46`, `G-13`, `ROOF`, `HLCGYM` | **49% blank** (1,066). Almost all blank outside BB/CH/QEB/EB |
| `AMOUNT` | Book cost, CAD | Complete. 100 are `$0` (donated / written down). Median ≈ $4.5k, max $930k |
| `DECISION`, `REASON`, `FACILITY_ID`, `QUESTION` | Empty triage columns | **All blank**: this is the curation work still to do |
| `FIX_NOTE` | Notes from an earlier CSV repair | 73 rows (column-shift fixes, joined lines) |

### Things that matter for the build

1. **Researchers are thin in the data.** The only person names are the budget holders on 2,133
   rows (about 50 unique people, mixing academics such as department chairs with admin staff such
   as the IT director or Physical Plant), and **3 grant accounts that name an actual PI**
   (NSERC DGECR-2019-00487 Whittington; SSHRC 435-2020-0292 Schneider; SSHRC 435-2019-0129
   Douglas). Real researcher profiles need another source (see the questions).
2. **"Facility" isn't a field.** We have building + room. A research *facility* (e.g. "the SEM lab",
   "Brodie 2-46") is a grouping we have to define. `FACILITY_ID` was clearly meant for this.
3. **Most rows aren't "cool stuff".** Copiers, laptops, switches, scrubbers, elevators, chillers
   and food-service gear make up most of the list. 1,281 rows sit in academic (4xxx) departments.
   About 300 match research-instrument keywords. Only 166 assets are ≥ $25k.
4. **There are real gems**: a Bruker Avance 400 NMR ($930k, BB 2-19), a JEOL SEM plus an AZtec EDS
   upgrade (Geology, BB 2-46), an AB 3130 genetic analyzer, Conviron growth chambers, a Varian
   ICP-OES, a Rigaku XRD, an Anatomage table, an HPLC, a Saturn GC-MS (Anthropology), a Paramount
   16" observatory telescope (McMaster Hall), a DJI S1000 drone, Laerdal nursing simulators, and
   Steinway Model D and Bösendorfer concert grands.
5. **Duplicates and split costs.** Some assets appear twice with suffixed tags and the same
   serial (e.g. `96881A/B` Spark Cyto plate reader, `96928A/B` ULT freezer). These are usually one
   physical item whose cost was booked in two lines. They must be merged into one entry with the
   costs summed. Not every shared serial is a split, though (e.g. a cooler and a freezer share
   `10126642`), so merging needs a rule plus a manual check.
6. **Data-quality flags:** 9 cost centres are named `?????????? ()` (24 rows, mostly old $0
   admin gear). 7 rooms are `????`. Typos are common (`SPECTOMETER`, `DIFFACTION`, `MICROSCOP`).
   Descriptions are in UPPER CASE.
7. **Sensitive fields:** serial numbers, `HOM` = "Home Inventory" (48 items kept at named staff
   members' homes, some with names in the description), exact asset values, and room locations
   of high-value kit. None of these should be public by default.

---

## 2. Proposed data model

```
Building 1──* Facility 1──* Equipment *──1 Unit (department / cost centre)
                 │                │                    │
                 *                *                    1
             Person ─────────── (owner/contact)    Person (budget holder)
                                  │
                                  *──1 Grant (optional)
```

- **Building**: code, name, campus (Brandon / Winnipeg site), optional photo/map pin.
- **Facility**: id (`FAC-BB-2-46`), name ("Electron Microscopy Lab"), building, rooms[], type
  (research lab / teaching lab / studio / performance hall / core facility / service), contact
  person, description, access notes.
- **Equipment**: asset tag(s), category, make, model, display name, year acquired, value band,
  facility, unit, research-use flag, **rarity tier**, blurb, image, internal-only fields
  (serial, exact cost, GL).
- **Unit**: department code, clean name, faculty, budget-holder person.
- **Person**: name, title, unit(s), research interests, profile links (faculty page, ORCID,
  Google Scholar), facilities, equipment.
- **Grant**: agency, number, PI. Only 3 in this file, but worth modelling.

---

## 3. "Cool stuff" rubric (draft, to be agreed)

Score each asset to decide (a) whether it appears in the Pokedex at all (`DECISION`) and (b)
how prominently (rarity tier).

**Inclusion gate (`DECISION = INCLUDE`)** needs at least one of these:
- research or specialised teaching instrument (category whitelist: microscopes, spectrometers,
  chromatographs, sequencers/PCR, growth chambers, telescopes, simulators, XRD, drones, etc.)
- notable cultural or performance asset (concert pianos, gallery collection, specimens)
- value ≥ $10k **and** not generic infrastructure/IT/furniture

**Exclude (`REASON` codes):** `IT-GENERIC`, `OFFICE`, `BUILDING-SYSTEM` (HVAC, elevators,
boilers), `FOOD-SERVICE`, `FURNITURE`, `SOFTWARE`, `DISPOSED/OBSOLETE`, `UNKNOWN-OWNER`,
`DUPLICATE` (merged into another row).

**Rarity score (0–10):**
| Factor | Points |
|---|---|
| Value: ≥$100k / $25–100k / $10–25k / <$10k | 4 / 3 / 2 / 0–1 |
| Unique on campus (no other unit has one) | +2 |
| Research-grade (not purely teaching) | +2 |
| Wow factor, the kind of thing a visitor would want to see (curated) | +0–2 |

Tiers: **Legendary** 9–10 · **Rare** 6–8 · **Uncommon** 3–5 · **Common** 0–2.

---

## 4. Phases

### Phase 0: Decisions and data governance *(short; needs your answers)*
- Agree audience (internal vs public). This decides whether serials, values and rooms show.
- Decide where researcher data comes from (see questions).
- Agree on the rubric above and the facility definition.
- Pick the stack (recommendation below).
- Decide where the raw xlsx lives. **Don't commit it to a public repo** (serials, home
  inventory, names). Keep it in a private repo, or gitignore `data/raw/`.

**Exit:** written answers in this doc, plus a signed-off rubric.

### Phase 1: Ingest and clean pipeline
A repeatable script (Python + pandas) turning the xlsx into a clean, versioned dataset.
- Read the sheet and keep `PROPERTY_NUM` as text (leading zeros like `096985`).
- Parse `DESCRIPTION` → `item`, `make`, `model`, `serial`, with fallbacks for unstructured rows.
- Normalise `DEPARTMENT_DESC` → `unit_name` + `budget_holder`. Flag `??????????` units and
  `xx`/`XXX`-prefixed (closed) accounts.
- Normalise rooms (`2-46`, `G-13`, keep named spaces like `ROOF`, `HLCGYM`). Flag `????`.
- Detect split-cost groups (same base tag + same serial/desc) and propose merges.
- Light text cleanup: title case and a typo dictionary for display names.
- Output `data/clean/equipment.csv` + `units.csv` + `buildings.csv` + a **data-quality report**.
- Tests on the parser using real tricky rows (the 73 `FIX_NOTE` rows are good fixtures).

**Exit:** `make data` rebuilds everything from the xlsx. The DQ report lists every flagged row.

### Phase 2: Triage and curation (fill DECISION / REASON / FACILITY_ID / QUESTION)
- Auto-classify categories with rules (keyword → category), then auto-suggest `DECISION` and
  `REASON` from the rubric.
- A human pass over the suggestions, starting with the ~425 rows ≥ $10k and all research-dept
  rows. Low-value IT and office kit can be bulk-excluded.
- Define facilities: cluster research rows by building + room (e.g. BB has 139 distinct rooms),
  name them, assign `FACILITY_ID`. Rows with no room go to a building-level "unassigned" bucket
  plus a `QUESTION` for the department.
- Write the triage results back into the WORKING sheet's columns, so the spreadsheet stays the
  team's single source of truth (or move curation into the app's admin side in Phase 5).

**Exit:** every row has a DECISION. Every INCLUDE row has a category, a rarity tier and a
facility (or an open QUESTION).

### Phase 3: People and facility enrichment
- Seed **Person** records from the ~50 budget holders and 3 grant PIs, tagged by role
  (academic / admin).
- Add actual researchers from the chosen source (faculty directory, a CSV from the research
  office, or ORCID), and link them to facilities and equipment.
- Write short blurbs for each facility and for each Legendary/Rare item: what it does and
  what research it enables. Add photos where possible.
- Collect open `QUESTION`s into a per-department list to send to chairs or lab managers.

**Exit:** each in-scope facility has a contact person and a description. Each Rare+ item has a
blurb.

### Phase 4: MVP app
Browse and search, read-only.
- **Home:** stats (items, facilities, researchers, Legendary count) and featured items.
- **Equipment index:** filters (building, unit, category, tier, decade) and search. Card grid,
  with a collectible-card feel.
- **Equipment profile:** name, image, tier badge, specs (make/model/year), facility, contact.
- **Facility profile:** location, rooms, equipment list, people.
- **Researcher profile:** bio, interests, links, facilities, equipment.
- **Building pages** with a simple campus map.
- Built from the Phase 1–3 dataset at build time (static JSON). No database needed yet.

**Exit:** deployed preview that the team can click through.

### Phase 5: Polish and engagement
- Collection and gamification: "discovered" badges, completion per building, random "who's
  that instrument?" item.
- Comparisons ("2 SEMs on campus"), timelines (equipment acquired by year), value-weighted
  heatmaps by building.
- Accessibility pass, mobile layout, share links.
- Optional admin/edit UI so curators can stop editing the spreadsheet.

### Phase 6: Maintenance
- Re-run the pipeline on new inventory exports. Diff report: new assets, disposed assets,
  moved rooms.
- Preserve curation across refreshes (key on `PROPERTY_NUM`).
- Ownership: who approves new entries and profile edits.

---

## 5. Recommended stack (tentative)

- **Data:** Python + pandas + openpyxl scripts in `pipeline/`, outputting CSV/JSON in `data/clean/`.
- **App:** Next.js (or Astro) static site reading the JSON, Tailwind for styling, Fuse.js for
  client-side search. Deploy on Vercel or GitHub Pages.
- Move to a real DB (SQLite → Postgres) only if Phase 5's editing UI happens.

## 6. Open questions

1. **Who is the audience?** Internal staff only, or a public site for prospective
   students/partners? This decides what's hidden (serials, values, room numbers, home inventory).
2. **Where should researcher profiles come from?** The sheet only names budget holders plus 3
   grant PIs. Do you have a faculty/researcher list (names, departments, labs, interests), or
   should I plan to scrape the public faculty directory?
3. **What counts as a "facility"?** A room/lab, a named core facility (like "Geology Core
   Facility", building code `MB`), or a whole building? Should non-research spaces (Music
   halls, HLC gym, art gallery) be included?
4. **Scope of "cool stuff":** research equipment only, or also music instruments, gallery
   pieces, sports and simulation gear?
5. **What were `DECISION / REASON / FACILITY_ID / QUESTION` intended for?** I've assumed
   include/exclude triage plus facility mapping. Is that right, and does someone already have
   rules in mind?
6. **Stack preference** and where it will be hosted.
7. **Name:** keep "Pokedex" as an internal working title. A public launch should get its own
   name and visual identity.
