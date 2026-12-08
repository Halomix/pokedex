# Pokedex: Implementation Plan

> "Pokedex" is the internal working name. The public site needs its own name (see §7).

## 0. What we're building

A **public website** for researchers, companies and partners outside Brandon University (BU).
It does two jobs:

1. **Find and hire BU expertise.** Profiles of BU researchers and staff, saying what they
   know, what services they offer (contract research, analysis, consulting, collaboration,
   student projects) and how to get in touch.
2. **Discover what BU has.** A collectible-card style catalogue of the cool things on campus
   that can be used for research or are used on campus. It covers **not only lab
   instruments** but also performance instruments (concert pianos, harpsichord, marimbas,
   an organ if we have one), simulation suites, studios, art-making equipment, sports-science
   gear, collections and specialised spaces. Each one links to the facility it lives in and
   the people to contact.

Because the site is public, **every page must be safe to show anyone on the internet**,
and every item must be **current** (still on campus and in working order).

---

## 1. What the source data actually is

The workbook (`ce_by_building_WORKING.xlsx`) has **one sheet, "Working inventory": 2,155 rows ×
15 columns**. Each row is one fixed asset from the finance/property register. It is **not** a list
of researchers or facilities. Those have to be *derived* from it and filled in from other sources.

| Column | What it holds | State |
|---|---|---|
| `BUILDING_CODE` / `BUILDING_DESC` | 26 buildings (BB = Brodie, 791 rows; LB = Library, 254; QEB = Music, 181; …) | Complete |
| `DEPARTMENT_CODE` / `DEPARTMENT_DESC` | 95 cost centres, e.g. `BIOLOGY (Dr.Bryan Cassone)` | Complete, but the name in brackets is the **budget holder** (chair/director), not necessarily the researcher who uses the item |
| `PROPERTY_NUM` | Asset tag, unique per row | Complete. 163 tags carry an A/B/C suffix (95 base assets) |
| `GL_CODE` | Finance account (315 distinct) | Complete. Not needed by the site |
| `ACQUISITION_DATE` | 1985 → 2026 | Complete. 385 items are from before 2000 |
| `DESCRIPTION` | Free text, usually `ITEM / MAKE / MODEL / SN:serial` | 3 blank. 143 have no `/` structure. 1,278 have a serial |
| `ROOM_NO` | e.g. `2-46`, `G-13`, `ROOF`, `HLCGYM` | **49% blank** (1,066). Almost all blank outside BB/CH/QEB/EB |
| `AMOUNT` | Book cost, CAD | Complete. 100 are `$0` (donated / written down). Median ≈ $4.5k, max $930k |
| `DECISION`, `REASON`, `FACILITY_ID`, `QUESTION` | Empty triage columns | **All blank**: this is the curation work still to do |
| `FIX_NOTE` | Notes from an earlier CSV repair | 73 rows (column-shift fixes, joined lines) |

### Things that matter for the build

1. **The inventory is incomplete by design.** About 97% of priced items cost ≥ $2,500, which
   looks like the threshold for recording an item as an asset. Cheaper items are missing, and
   so is anything recorded as part of a building rather than as equipment. **There is no organ
   in this file.** If BU has one, it will have to be added by hand. So we need a
   **manual-additions source** alongside the spreadsheet.
2. **Researchers are thin in the data.** The only names are about 50 budget holders, mixing
   academics such as department chairs with admin staff such as the IT director or Physical
   Plant, and **3 grant accounts that name an actual PI** (NSERC DGECR-2019-00487 Whittington;
   SSHRC 435-2020-0292 Schneider; SSHRC 435-2019-0129 Douglas). Hireable-expert profiles need
   a separate source and **each person's consent**.
3. **"Facility" isn't a field.** We have building + room. A facility (e.g. "Electron
   Microscopy Lab", "Lorne Watson Recital Hall", "Nursing Simulation Lab") is a grouping we
   have to define. `FACILITY_ID` was clearly meant for this.
4. **Most rows aren't showcase material.** Copiers, laptops, switches, scrubbers, elevators,
   chillers and food-service gear make up most of the list. About 300 rows match
   research-instrument keywords, and 166 assets are ≥ $25k.
5. **There are real gems**, in and out of labs:
   - *Science:* Bruker Avance 400 NMR, JEOL SEM with AZtec EDS, AB 3130 genetic analyzer,
     Conviron growth chambers, Varian ICP-OES, Rigaku XRD, Waters HPLC, Saturn GC-MS
     (Anthropology), Nikon motorized inverted microscopes, real-time PCR, Paramount 16"
     observatory telescope, DJI S1000 drone, TruSpec CN elemental analyzer.
   - *Health:* Anatomage virtual dissection table, Laerdal nursing simulators (male/female),
     VitalSim units.
   - *Arts & music:* Steinway Model D concert grands (two), Steinway Model B, Bösendorfer
     semi-concert grand, Zuckermann harpsichord, Yamaha 5-octave marimba, timpani, a historic
     violin (Thos Smith, London), Bailey studio shuttle kiln, gas kiln, etching press.
   - *Other:* large-format scanner, 3D printers, an HLC LED display wall.
6. **Duplicates and split costs.** Some assets appear twice with suffixed tags and the same
   serial (e.g. `96881A/B` Spark Cyto plate reader, `96928A/B` ULT freezer). These are usually
   one physical item whose cost was booked in two lines. They must be merged into one entry.
   Not every shared serial is a split, though (e.g. a cooler and a freezer share `10126642`), so
   merging needs a rule plus a manual check.
7. **Data-quality flags:** 9 cost centres are named `?????????? ()` (24 rows). 7 rooms are
   `????`. Typos are common (`SPECTOMETER`, `DIFFACTION`, `HARPICHORD`). Descriptions are in
   UPPER CASE.
8. **Age.** 385 items predate 2000 (a 1990 60 MHz NMR, 1989 recording console). Nothing goes
   public without a "still here and still working" check.

---

## 2. Public data policy

| Field | On the public site? |
|---|---|
| Serial numbers, asset tags (`PROPERTY_NUM`), `GL_CODE` | **Never** |
| Exact `AMOUNT` | **Never.** Used only internally to score rarity |
| `HOM` (Home Inventory: 48 items at staff homes, some with staff names) | **Never.** Excluded entirely |
| Building | Yes |
| Room number | Only where the facility owner agrees. Otherwise show the facility name only |
| Make / model / year acquired | Yes, after verification |
| People | Only people who have **opted in**, showing only what they approved |
| Budget-holder names from `DEPARTMENT_DESC` | Not shown as contacts unless that person opts in |

Raw data stays out of the public repo. `data/raw/` is gitignored, and only the cleaned,
public-safe export gets committed or deployed. The internal fields live in a private dataset.

---

## 3. Data model

```
Building 1──* Facility 1──* Item *──1 Unit (department)
                 │  │          │
                 │  └──* Service (what outsiders can request)
                 *             *
               Person ─────────┘  (contact / expert)
                 │
                 *── Expertise, Services offered, Grants
```

- **Building**: code, public name, campus (Brandon / Winnipeg site), map pin, photo.
- **Facility**: id (`FAC-BB-SEM`), name, building, type (research lab / teaching lab /
  studio / performance space / simulation suite / collection / core facility), description,
  contact person(s), access summary, photo.
- **Item** (equipment, instrument or collection piece): display name, category,
  make/model, year, facility, unit, **access mode**, rarity tier, blurb, image, `verified_on`
  date, `source` (`inventory` | `manual`). Internal-only: asset tags, serial, cost.
- **Service**: what an outsider can actually get, e.g. "SEM imaging + EDS analysis",
  "Recital hall recording session", "Simulation lab training block". It has a facility, a
  contact, a description and the next step (inquire / book / quote).
- **Person** (opt-in): name, title, unit, bio, expertise tags, **available for** (contract
  research · consulting · collaboration · student projects · media), links (faculty page,
  ORCID, Scholar), facilities, items, contact preference.
- **Unit**: department code, clean name, faculty.

**Access mode** on each Item/Facility is the key field for visitors:
`Fee-for-service` · `By collaboration` · `Bookable` · `Teaching use only` · `On display only` ·
`Not available externally`.

---

## 4. Showcase rubric (draft, to be agreed)

**Include (`DECISION = INCLUDE`)** if a visitor could reasonably care about it:
- research or specialised instrument (any discipline)
- performance or creative asset (concert instruments, studios, kilns, presses)
- simulation, training or sports-science equipment
- collection piece or notable space
- anything ≥ $10k that isn't generic infrastructure

**Exclude (`REASON` codes):** `IT-GENERIC`, `OFFICE`, `BUILDING-SYSTEM` (HVAC, elevators,
boilers), `FOOD-SERVICE`, `FURNITURE`, `SOFTWARE`, `VEHICLE`, `HOME-INVENTORY`,
`DISPOSED/OBSOLETE`, `UNKNOWN-OWNER`, `DUPLICATE` (merged into another row).

**Rarity tier** (for the collectible feel; uses cost internally but never displays it):

| Factor | Points |
|---|---|
| Cost band: ≥$100k / $25–100k / $10–25k / <$10k | 4 / 3 / 2 / 0–1 |
| Only one on campus | +2 |
| Available to outsiders (any access mode except the last two) | +2 |
| Wow factor (curated: would a visitor want to see it?) | +0–2 |

**Legendary** 9–10 · **Rare** 6–8 · **Uncommon** 3–5 · **Common** 0–2.

---

## 5. Phases

### Phase 0: Decisions and sign-off
- ✅ Audience: public. External researchers hire BU people and discover equipment.
- ✅ Scope: all disciplines and all interesting equipment, not only labs.
- Agree on the public data policy (§2) and the rubric (§4).
- Settle who **owns** the site and handles inquiries (likely the Office of Research Services).
  Settle whether it carries BU branding, which may need approval from Marketing &
  Communications.
- Choose the researcher data source and the consent process.
- Choose a public name.

**Exit:** the open questions in §7 are answered.

### Phase 1: Ingest and clean pipeline
A repeatable Python script that turns the xlsx (plus a manual-additions sheet) into a clean dataset.
- Read the sheet and keep `PROPERTY_NUM` as text (leading zeros like `096985`).
- Parse `DESCRIPTION` → `item`, `make`, `model`, `serial`, with fallbacks for unstructured rows.
- Normalise `DEPARTMENT_DESC` → `unit_name` + `budget_holder`. Flag `??????????` units and
  `xx`/`XXX`-prefixed (closed) accounts.
- Normalise rooms. Flag `????`.
- Detect split-cost groups and propose merges.
- Category classifier (keyword rules → category).
- Display-name cleanup: title case and a typo dictionary.
- **Two outputs:** `private/` (everything) and `public/` (only the fields §2 allows, built
  from an allow-list, never a deny-list).
- Data-quality report. Parser tests using the 73 `FIX_NOTE` rows as fixtures.

**Exit:** `make data` rebuilds both datasets. A test fails the build if a serial, tag or cost
appears in `public/`.

### Phase 2: Triage, curation and verification
- Auto-suggest `DECISION`, `REASON` and category from the rubric. A human reviews, starting
  with the ~425 rows ≥ $10k and all academic-department rows. Generic IT and office kit gets
  bulk-excluded.
- Define facilities and fill `FACILITY_ID`. Unknown locations get a `QUESTION`.
- **Manual additions:** ask each unit what's missing (the organ, cheaper but cool kit, spaces,
  collections).
- **Verification round:** send each department a short checklist covering their included
  items. Is it still here and working? Can outsiders use it, and how (access mode)? Who's
  the contact? Can we show the room? Do you have a photo? Their answers fill `verified_on`.

**Exit:** every row has a DECISION. Every INCLUDE item is verified and has an access mode, a
facility and a contact.

### Phase 3: People and services
- Build the expert list from the chosen source, then run an **opt-in** invite. Each person
  approves their own profile: bio, expertise tags, what they're available for, links.
- Write **Service** entries per facility with their owners ("What can I get done here?").
- Write blurbs for facilities and Rare+ items. Collect photos.

**Exit:** a first batch of opted-in experts. Each facility with external access has at least one
Service and a contact.

### Phase 4: MVP public site
- **Home:** search bar ("I need XRD analysis…"), featured Legendary items, two entry
  paths: *Find an expert* / *Explore equipment*.
- **Experts:** directory with filters (expertise, faculty, available-for) and profile pages.
- **Equipment:** card grid with filters (category, discipline, building, access mode, tier) and
  item pages showing what it does, where it is, how to access it and who to contact.
- **Facilities** and **Buildings:** pages with equipment, services and people, plus a campus map.
- **Inquiry flow:** an "Ask about this" / "Hire this expert" form, prefilled with the
  item/person and routed to the facility contact with the research office copied. Add spam
  protection, and store no visitor data beyond what's needed to reply.
- Basics: SEO (good titles, sitemap, Open Graph cards), accessibility (WCAG AA), mobile.

**Exit:** live preview reviewed by the research office and a few departments.

### Phase 5: Launch and engagement
- Analytics (privacy-friendly), "most viewed" items, inquiry counts per facility.
- Collectible features: tier badges, "only one in Manitoba"-style callouts, discipline
  collections, a random "spotlight" item.
- Editor UI so facility contacts can update their own entries.

### Phase 6: Maintenance
- Re-run the pipeline on new inventory exports. A diff report lists new, disposed and moved
  assets, with new rows queued for triage.
- Curation is keyed on `PROPERTY_NUM`, so it survives refreshes.
- Annual re-verification nudges to contacts. Items not verified in 18 months are hidden.

---

## 6. Recommended stack (tentative)

- **Data pipeline:** Python + pandas + openpyxl in `pipeline/`. Outputs JSON.
- **Site:** Astro (or Next.js static export) + Tailwind. Pagefind or Fuse.js for search.
  Static hosting (Netlify / Vercel / GitHub Pages).
- **Inquiry form:** a small serverless function that emails the contact (or a form service).
  This is the only dynamic piece.
- **Content:** curated data as YAML/JSON in the repo at first. Move to a headless CMS or
  database when the editor UI arrives (Phase 5).

## 7. Open questions

1. **Researcher data source:** is there a faculty/expertise list (e.g. from the research office),
   or should we build one from the public faculty directory and then invite people to opt in?
2. **Who receives inquiries** and owns the site: the research office, each facility contact,
   or both?
3. **Is there an organ** (or other notable item) we know about that isn't in the inventory?
   Who else should we ask for missing items?
4. **What counts as a facility:** a single lab/room, a named core facility, or a whole
   building? (Suggestion: a named space with a contact, e.g. "SEM Lab", "Recital Hall".)
5. **The empty triage columns:** were `DECISION / REASON / FACILITY_ID / QUESTION` meant for
   include/exclude plus facility mapping, as assumed here?
6. **Branding and approval:** official BU site (BU branding, BU domain) or an independent
   project? This affects the name, design and sign-off.
7. **Public name.** "Pokedex" is a Nintendo/Pokémon trademark, so it can't be the public name
   or look. We'll keep the collectible-card idea in our own style and pick a name like
   *BU Research Atlas*, *Brandon Discovery Index*, *What's at BU* or *Bobcat Catalogue*.
