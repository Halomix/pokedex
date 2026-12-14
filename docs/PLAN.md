# Pokedex: Implementation Plan

> "Pokedex" is only the repository's name. The public site will have its own name (see §7).

## 0. What we're building

A **public website owned by BU Communications** for researchers, companies and partners
outside Brandon University (BU). It does two jobs:

1. **Find and hire BU people.** Rich profiles of BU staff researchers: a photo, what they
   do in plain words, what they're working on now, project photos and highlights, and what
   they can be hired or approached for (contract research, analysis, consulting,
   collaboration, student projects).
2. **Discover the cool stuff BU has.** A collectible-card style catalogue of interesting things
   on campus that are used for research or used on campus. **"Cool" is not only
   scientific.** A concert organ, a Steinway, a harpsichord, a kiln, a nursing simulator or
   an observatory telescope count just as much as an electron microscope. Each one links to the
   facility it lives in and the people behind it.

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
   so is anything recorded as part of a building rather than as equipment (built-in organs,
   stage rigging, specialised rooms). So we need a **manual-additions list** alongside the
   spreadsheet for cool things the inventory doesn't capture.
2. **The spreadsheet isn't the people source.** Researcher profiles come from **BU staff**.
   The spreadsheet only names about 50 budget holders (chairs and directors) and 3 grant PIs.
   Its job for people is to **link staff to equipment and facilities**, not to say who they
   are. Profile content (photos, bios, projects) is new material we gather (Phase 3).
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
| Staff profiles | Yes. Each person **reviews and approves** their profile and photos before it goes live |
| Budget-holder names from `DEPARTMENT_DESC` | Not shown as a contact unless that person has an approved profile |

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
                 *── Projects, Expertise, Services offered, Highlights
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
- **Person** (BU staff): name, title, unit, **headshot**, **"what I do" one-liner**, longer
  bio, expertise tags, **current projects**, highlights (awards, publications, news
  stories, media appearances), **available for** (contract research · consulting ·
  collaboration · student projects · media), links (BU faculty page, ORCID, Scholar), the
  facilities and items they use, contact preference, `approved_on` date.
- **Project**: title, plain-language summary, photos/video, status (active / completed),
  people, facilities and items used, funding (optional), partners (optional). Projects make
  profiles come alive and show what the equipment is actually used for.
- **Unit**: department code, clean name, faculty.

**Access mode** on each Item/Facility is the key field for visitors:
`Fee-for-service` · `By collaboration` · `Bookable` · `Teaching use only` · `On display only` ·
`Not available externally`.

---

## 4. Showcase rubric (draft, to be agreed)

**Include (`DECISION = INCLUDE`)** if a visitor would find it interesting or useful, in any
discipline:
- research or specialised instrument
- performance or creative asset (concert pianos, organ, harpsichord, percussion, studios,
  kilns, presses)
- simulation, training or sports-science equipment
- collection piece, historic object or notable space
- anything ≥ $10k that isn't generic infrastructure

**Exclude (`REASON` codes):** `IT-GENERIC`, `OFFICE`, `BUILDING-SYSTEM` (HVAC, elevators,
boilers), `FOOD-SERVICE`, `FURNITURE`, `SOFTWARE`, `VEHICLE`, `HOME-INVENTORY`,
`DISPOSED/OBSOLETE`, `UNKNOWN-OWNER`, `DUPLICATE` (merged into another row).

**Rarity tier** (for the collectible feel; uses cost internally but never displays it):

| Factor | Points |
|---|---|
| Cost band: ≥$100k / $25–100k / $10–25k / <$10k | 3 / 2 / 1 / 0 |
| Only one on campus | +2 |
| Available to outsiders (any access mode except the last two) | +2 |
| Wow and story (curated): would a visitor want to see it? Does it have history? | +0–3 |

Cost is capped and "wow and story" carries real weight. That way a historic violin or a
harpsichord can be as Legendary as a mass spectrometer.

**Legendary** 9–10 · **Rare** 6–8 · **Uncommon** 3–5 · **Common** 0–2.

---

## 5. Phases

### Phase 0: Decisions and sign-off
- ✅ Audience: public. External researchers hire BU people and discover equipment.
- ✅ Scope: all disciplines. "Cool" includes music, art, health and sport, not only science.
- ✅ People: BU staff researchers, with rich profiles (photos, what they do, current work).
- ✅ Owner: BU Communications. Official BU site, so BU brand guidelines and Comms sign-off apply.
- Agree on the public data policy (§2) and the rubric (§4) with Comms.
- ✅ Inquiries go straight to the researcher (see §7).
- ✅ Hosting: most likely BU's WordPress (see §7).
- ✅ Researcher list: 148 researchers from our survey (see §7).
- ✅ What counts as a facility (see §7).
- Choose a public name with Comms.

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
- Define facilities and fill `FACILITY_ID`. Unknown locations get a `QUESTION`. Step-by-step
  plan in [Facilities plan](planning/facilities.md).
- **Manual additions:** ask each unit what cool things are missing (built-in instruments,
  cheaper but interesting kit, spaces, collections, historic objects).
- **Verification round:** send each department a short checklist covering their included
  items. Is it still here and working? Can outsiders use it, and how (access mode)? Who's
  the contact? Can we show the room? Do you have a photo? Their answers fill `verified_on`.

**Exit:** every row has a DECISION. Every INCLUDE item is verified and has an access mode, a
facility and a contact.

### Phase 3: People, projects and stories
Turns a list of names into profiles people want to read.
- **Roster:** the 148 researchers from our survey (name, title, unit, email).
  Link each person to the units, facilities and items from Phases 1–2.
- **Starter drafts:** pre-fill each profile from public BU sources: faculty pages, BU News
  stories, grant announcements, ORCID and publications. Mark every pre-filled field as a draft.
- **Profile questionnaire** (a short form, about 10 minutes for each person):
  - What do you do, in one sentence a non-specialist gets?
  - What are you working on right now? (1–3 projects, each with a photo)
  - What can outside people hire or approach you for?
  - What equipment or spaces do you use? (pick from the catalogue)
  - Highlights and links. Do you have a headshot, or would you book a Comms photo session?
- **Photography:** Comms schedules headshots plus "in action" shots in labs, studios and
  halls. The same shoots supply photos for equipment and facility cards.
- **Featured stories:** Comms writes a few longer pieces linking a person, a project and a
  cool item (e.g. "the pianist and the Steinway Model D", "mapping soil carbon with drones").
- **Services:** write "What can I get done here?" entries per facility with their owners.
- **Review and approve:** each person signs off their profile before it goes live.

**Exit:** a launch set of approved profiles (suggest 20–30 across all faculties) with photos and
at least one project each. Each facility with external access has a Service and a contact.

### Phase 4: MVP public site
- **Home:** search bar ("I need XRD analysis…"), featured Legendary items, two entry
  paths: *Find an expert* / *Explore equipment*.
- **People:** directory with filters (expertise, faculty, available-for). Profile pages show
  a photo, "what I do", current projects with images, the equipment they use (as cards),
  highlights, and a "Work with me" button.
- **Projects:** a browsable list connecting people and equipment.
- **Equipment:** card grid with filters (category, discipline, building, access mode, tier) and
  item pages showing what it does, where it is, how to access it and who to contact.
- **Facilities** and **Buildings:** pages with equipment, services and people, plus a campus map.
- **Inquiry flow:** an "Ask about this" / "Hire this expert" form, prefilled with the
  item or person and routed as agreed in §7. Add spam protection, and store no visitor data
  beyond what's needed to reply.
- BU brand guidelines (colours, type, logo), applied in our own collectible-card style.
- Basics: SEO (good titles, sitemap, Open Graph cards), accessibility (WCAG AA), mobile.

**Exit:** live preview reviewed by BU Communications and a few departments.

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
- **Content:** curated data as CSV/YAML in `content/` for now. Hosting is most likely BU's
  WordPress (§7), so content moves into WordPress. A trial plugin and import script are in
  `wordpress/`.

## 7. Open questions

> The answered ones are recorded below. Ask the remaining ones again only when the user asks
> to revisit the questions.

Answered earlier: audience (public), scope (all disciplines, not only science), people (BU
staff), owner (BU Communications).

### Answered (Dec 14, 2026)

1. **Staff roster:** we ran a survey and **148 researchers** came up. That is the starting list.
   The list lives in the **Interview Notes** artifact (People list tab), which also tracks each
   person's interview status. Everyone on it is now in the People directory (`content/records.csv`),
   with only what BU already publishes: name, title, department, BU email, BU web page and, where BU
   has one, a research summary. Interview notes stay in the artifact, out of git.
   As of Dec 14, 2026, 44 of the 45 researchers on the site (Nick Brown is listed as "Nicholas (Nick) Brown")
   are on it; Chris Hunt (Political Science) is the one missing, and "john doe" is a test entry.
   Researchers keep their research interests, keywords, availability and contact switch up to
   date themselves on their BU People page; the site reads it every night (`site/README.md`).
2. **Inquiries:** "Work with me" goes **straight to the researcher**. "Ask about this" on a
   facility or item goes to that facility's named contact.
3. **What counts as a facility:** a **named space with one contact**: a room or a small group of
   neighbouring rooms used together (e.g. "Micro-Analytical Facility", "Knowledge Mobilization
   Suite", "Lorne Watson Recital Hall"). Not a whole building, and not a single instrument.
   Where BU already names the space, we use BU's name. A research group or programme with
   little or no equipment of its own is **not** a facility: it goes on its researchers'
   profiles and on Projects. Details in [Facilities plan](planning/facilities.md#what-counts-as-a-facility).
4. **Hosting:** most likely **BU's WordPress**, best case **people.brandonu.ca**, where the site
   replaces the Research Experts list. Still to confirm with IT: which site, and who installs the plugin.
   **Decided Dec 14, 2026: researcher profiles are tied to the BU People site.** Researchers keep
   editing what BU's People form holds (research area, keywords, research summary, availability for
   media and collaboration, ORCID, contact details and the "hide my contact info" switch) on their
   own people.brandonu.ca page. Our site reads it through IT's REST API, so what they change there
   shows on our site too. Everything else on a profile (title, photo, projects, highlights) is edited
   on our side by Comms. BU's "images" field is not used: most are book covers or diagrams.
5. **Name:** "Pokedex" is only the repository's name, never the public one. The public name
   is still to be chosen with Comms.

### Still open

1. **The empty triage columns:** were `DECISION / REASON / FACILITY_ID / QUESTION` meant for
   include/exclude plus facility mapping, as assumed here?
2. **Public name:** to choose with Comms, e.g. *BU Research Atlas*, *Brandon Discovery Index*,
   *What's at BU* or *Bobcat Catalogue*.
