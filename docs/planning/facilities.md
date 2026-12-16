# Facilities phase plan

How we get from the cleaned inventory to verified facilities with photos and draft profiles.
This is the working detail for the "Define facilities" and "Verification round" bullets in
Phase 2 of `docs/PLAN.md`. Brandon campus only; Winnipeg is out of scope.

**Rule throughout:** serial numbers, asset tags, costs and room numbers stay in `data/raw/`
(gitignored). Nothing about a person or a facility goes public until its owner approves it.

## Where we are

| | |
|---|---|
| Keep list | 363 rows (about 480 items once identical ones are grouped), every row reviewed by hand |
| Draft facilities | 55 groups (Phase A done). 7 are confirmed by BU's own pages, 7 match a lab BU lists by name, the rest are our grouping or still unsorted |
| Rooms | About two thirds of keep rows have a room number. The rest are tied to a building and department only |
| Largest sites | Brodie Building (Biology, Geology, Physics, Geography, Chemistry, Dean of Science), then QE II Music Building |

## Phase A: Draft the facilities (desk work, Claude): done

1. Group keep rows by building, room and department. Merge neighbouring rooms when the
   equipment clearly belongs together (for example the Geology microscope rooms).
2. Give every group a stable ID, `FAC-<building>-<short name>` (for example `FAC-BB-GEO-PETRO`).
   The ID never changes when a facility is renamed.
3. Rows with no room go into one holding facility per building and department (for example
   `FAC-BB-BIO-UNSORTED`), to be sorted on the visit.
4. Write `FACILITY_ID` onto the keep list and the working workbook. Add a **Facilities** tab:
   ID, working name, type, building, department, rooms (internal), item count, headline items
   and a confidence flag (clear, probable, needs visit).
5. Turn the three flagged spaces into facilities with their equipment attached.

**Exit:** every keep row has a `FACILITY_ID`. You have marked up the Facilities tab (merge,
split, rename, drop).

## Phase B: Visit preparation (Claude and you)

1. Order the visits by building, so each trip covers several facilities. Brodie is the
   biggest, so split it by floor or department.
2. Produce a **visit sheet** per facility ([template and example](../visit-sheets/), made by `pipeline/visit_sheet.py`): working name, what we think is in it, the
   questions below and blank columns for the answers. Item lists carry model details to help
   find things, but never go outside the team.
3. Agree the **shot list**: the space in use (people, 4:3), plus a few hero instruments, plus
   any collection pieces.
4. Photo permission wording for anyone who appears in a picture.
5. Contact list: who to ask in each department for access and a lab lead.

Questions asked at every facility:
- What do you call this space, and which rooms belong to it?
- Who is the contact, and who works here?
- Which items are genuinely interesting, which are not, and what is missing?
- Can outsiders use it, and how (fee for service, collaboration, bookable, teaching only,
  display only, not available)?
- May we show the room number publicly?

**Exit:** visit sheets and a route for the first building, and each department has been told
we are coming.

## Phase C: Visits and photography

For each facility:
1. Confirm name, rooms, contact and people.
2. Walk the items against the sheet. Mark each one cool, not, or what-is-it. Record anything
   missing, anything gone and anything that was mislabelled.
3. Photograph the space and the hero items. Log which photo belongs to which item and facility.
4. Record the access mode and the room-number permission.

Do the biggest or most photogenic facilities first (music halls, simulation lab, imaging and
analytical labs) so we have strong material early.

**Exit:** each visited facility has an answered visit sheet and photos filed against its ID.

## Phase D: Reconcile

1. Update the keep list from the answers: drop items the facility did not want, add the ones
   they suggested, correct names, set `verified_on`.
2. Apply merges, splits and renames to the Facilities tab. IDs only change when two groups
   truly merge.
3. Move cleared rooms or unknown items out of the `UNSORTED` holding facilities.

**Exit:** the Facilities tab and keep list agree with what the people there told us, and no
`UNSORTED` rows remain for visited buildings.

## Phase E: Facility profile drafts

The page design is planned in [Facility design plan](../design/facility-design-plan.md). Finish its first three phases before drafting.

1. Create one draft per facility from [Facility profile template](../design/facility-profile-template.md): name, type, unit, building,
   equipment list (display names only), access mode and photos. Everything else stays blank.
2. Send each contact their draft for approval. Nothing is published until they sign off.
3. Fill the one-liner, about text and services with the facility contact, edited by BU
   Communications.

**Exit:** each facility with outside access has an approved draft with a contact, an access
mode and at least one photo.

## Phase F: Hand off to people and site

- Link researchers to facilities by ID through "Where I work" (Phase 3 of the main plan).
- Feed approved facilities, items and photos into the site build (Phase 4).

## Open decisions

- None. What counts as a facility is settled (below).

## What counts as a facility

Decided Dec 14, 2026 (see `docs/PLAN.md` §7).

**A facility is a named space with one contact.** It is a room, or a small group of
neighbouring rooms whose equipment is used together.

- **Yes:** Micro-Analytical Facility, Knowledge Mobilization Suite, Lorne Watson Recital Hall,
  the nursing skills lab, the Gulliver Astronomical Observatory.
- **Not a facility:** a whole building (that is a Building), a single instrument (that is an
  Item), or a research group or programme with little or no equipment of its own (that goes on
  its researchers' profiles and on Projects).
- **Naming:** if BU already names the space, use BU's name. Otherwise use a plain working name
  and confirm it with the contact.
- **One contact:** every facility has one named person visitors can write to. A space with no
  contact stays a draft until it has one.
- **Holding groups** such as `FAC-BB-BIO-UNSORTED` are working buckets, not facilities. They
  are never shown on the site.

## What the web research changed

Checked against Brandon University's public pages (research-facilities list, department pages,
news items and learning-space listings):
- BU lists about ten named research facilities, each with a contact. Seven of our draft
  groups match one by name (Micro-Analytical Facility, Environmental Science Laboratories,
  Functional Genomics, Mycology, Archaeological Residue Analysis, Astronomy Laboratory and
  the Knowledge Mobilization Suite). We now use BU's names.
- Confirmed from BU pages: the recital hall, the nursing skills lab, the Visual Art studios'
  building and the rooftop observatory (renamed the Gulliver Astronomical Observatory in 2025).
- The Micro-Analytical Facility already serves industry, government and academia, so it is
  the likeliest first "fee-for-service" facility to profile.
- Two draft groups were merged or split to follow BU's list: the growth chambers moved into the
  Environmental Science Laboratories, and the Biology molecular group was split into
  Functional Genomics, Mycology and a smaller remainder.

## Concerns

1. **Scope.** 55 facilities is too many for a first launch. Draft tiers are in the
   [facilities ranking](facilities-ranking.md). Suggest three tiers: BU's listed
   research facilities first, then named teaching and performance spaces, then the rest after
   the visits.
2. **Out-of-date sources.** BU pages disagree with each other on some instrument models, so
   equipment names are "to confirm" until a facility contact checks them. Desk check (Dec 16,
   2026): for the SEM's X-ray detector, the facility's own page wins over BU's research list.
   The Functional Genomics PCR machine is still open: two BU pages and the inventory name three
   different models.
3. **A building mismatch** for one lab: the inventory and a BU-related page give different
   buildings. BU's own pages name no building (desk check, Dec 16, 2026). Ask the lab lead.
4. **Observatory.** The dome is being replaced (funded November 2025). In May 2026 BU still
   listed it as underway, with no finish date. Check before planning photos or visits. The 2009
   telescope replaced the original one, so the older telescopes in the inventory are very likely
   retired or used elsewhere; confirm on the visit.
5. **Unlocated spaces.** Desk check (Dec 16, 2026): the nursing skills lab is in the Health
   Studies Building and the newer simulation lab in Clark Hall; where the 2015 Hi-fidelity
   Simulation Centre is now is still to confirm. The Media Room is in the Music Building and
   records three halls; it is not the Knowledge Mobilization Suite. The Sports Medicine Centre is
   in the Healthy Living Centre.
6. **No-room items.** About a quarter of the keep items have no room. They stay in holding
   groups until the visits.
7. **Privacy.** Contacts, room numbers, asset tags and costs live only in the private
   workbook. Nothing about a facility or person goes public until its owner approves. A
   facility's published fee schedule is theirs to confirm before we repeat it.
8. **Research limits.** Some BU pages did not load in this environment at first. They were
   read in full on Dec 16, 2026 (on www.brandonu.ca). The detailed sources and contact
   names are in the private workbook.
