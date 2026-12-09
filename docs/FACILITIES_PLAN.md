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
| Spaces | 3 flagged: Brandon nursing simulation lab, Healthy Living Centre fitness area, Physics machine shop |
| Rooms | About two thirds of keep rows have a room number. The rest are tied to a building and department only |
| Largest sites | Brodie Building (Biology, Geology, Physics, Geography, Chemistry, Dean of Science), then QE II Music Building |

## Phase A: Draft the facilities (desk work, Claude)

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
2. Produce a one-page **visit sheet** per facility: working name, what we think is in it, the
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

1. Create one draft per facility from `docs/FACILITY_TEMPLATE.md`: name, type, unit, building,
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

- What counts as a facility is still parked in `docs/PLAN.md` §7. This plan assumes a named
  room or small cluster of rooms with one contact. Confirm that before Phase A is final.
