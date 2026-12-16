# Facility pages: audit (D1)

Dec 16, 2026. Stage D1 of the [Facility design plan](facility-design-plan.md). This checks the facility pages
that are built now against the [Facility profile template](facility-profile-template.md), the
researcher profiles and the [Brand guidelines](brand-guidelines.md). It ends with a list of what to keep, change and add.

## What exists now

The design plan expected one sample page in the design canvas. The site actually has **10 facility
pages**, built in **three different ways**:

| How it's built | Pages | Notes |
|---|---|---|
| Its own page file | Micro-Analytical Facility, Breast Cancer Lab, Knowledge Mobilization Suite | The fullest pages, with photos (or photo placeholders) and services |
| One shared layout for draft profiles (`[lab].astro`) | LARRG, Cassone Lab, Environmental Science Labs, Gulliver Observatory, Ribosome Assembly Lab, Lorne Watson Recital Hall | Written from public sources and marked as drafts. No photos |
| A short page | Chemistry instrument labs | An equipment list with a sidebar. Closest to the template's layout |

The Facilities directory also lists 25 short entries and 3 research centres that have no page.

Checked at 1440 px and 390 px wide, plus an automatic accessibility check (axe, WCAG A and AA) on 6 of the pages:
**0 accessibility violations and no sideways scrolling on a phone.** The problems below are about
consistency, not breakage.

## Keep

1. **The navy hero:** name, unit, an outcome-first one-liner, one gold button and a row of key
   facts. It matches the template and the researcher profiles.
2. **The gold "How to work with us" band** with three numbered steps. It is clear and it is
   on brand, with navy text on gold.
3. **Services written as outcomes** ("Identifies and measures the minerals…"), not as instrument names.
4. **Honest drafts:** the "Draft profile, from public sources" label, the "To confirm with…" box
   and the list of sources. Keep all three until the owner signs off.
5. **A key fact that changes with the type of space:** *Seats: 200* for the recital hall, *Run by* for the suite. This is
   the start of D2's variants.
6. **The equipment list on the Chemistry page:** one plain line about what each instrument does. It is the best
   equipment pattern on the site.
7. **The "featured instrument" block on the Micro-Analytical page** (a big photo plus a paragraph). Keep it as an optional
   block for a facility's best item.
8. **Room numbers stay off every page.** Correct, as the template requires.

## Change

Most important first.

1. **"Last updated [Date]" shows on live pages.** The placeholder text appears on Micro-Analytical, the Suite and Chemistry
   (also on the What Were You Wearing? project page). The other 7 pages show no date at all. The
   template requires one. *Fix:* one `updated_on` date per page, shown the same way everywhere.
2. **Every page is built differently.** There are three layouts and five page files for one kind of page, so a
   design fix has to be made up to five times. *Fix:* D2 produces one shared layout. After D8, move
   the three single-page files onto it.
3. **The hero photo is not handled the same way.** The Suite has a real photo. Micro-Analytical has a grey
   placeholder box. The six drafts have no photo space at all. *Fix:* always keep a photo space,
   and show a branded fallback when there is no photo yet (D3).
4. **The same steps appear twice.** On the recital hall, "What happens here" and "How to work with us"
   both list the booking steps. *Fix:* "What happens here" describes the work done in the space. The
   steps for getting access belong only in the gold band.
5. **An empty "Access and costs" section.** On Micro-Analytical and Breast Cancer Lab it only says "being
   confirmed", right above the gold band. *Fix:* hide it until a price or booking detail is confirmed
   (D5).
6. **Different names for the same section:**
   - About: "About the facility", "About the suite", "About these labs", "About"
   - Services: "Services", "Working with the lab", "Ways to use the suite"
   - Getting access: "How to work with the facility", "How to work with us", "How to book the
     suite", "Ask about this lab"
   - Research: "Research using the facility", "Research under way", "Made in the suite"

   *Fix:* one name per section. Different wording only where D2 allows it for a type, such as "Ways to use the suite"
   for a studio.
7. **Six different main button labels:** "Ask about a project", "Ask about working together",
   "Request a quote", "How to work with us", "Ask about this lab", "Send an inquiry". *Fix:*
   one label for each way in: **Request a quote** when there is a quote form, **Send an inquiry** otherwise.
8. **Sections come in a different order on each page.** Equipment comes after People on Micro-Analytical and before
   People on Breast Cancer Lab. The template puts it in a sidebar. *Fix:* one order (below).
9. **The hero's key facts differ.** Micro-Analytical shows Where, Outside access and Works with. The Suite shows Where, Open and Run by.
   The drafts show Where, then something different each time. *Fix:* **Where** and **Outside access** on every page, then one fact
   chosen for the type of space.
10. **"People" sometimes lists an office instead of a person.** The recital hall lists "School of Music office". *Fix:* an office
   goes under Contact. Hide People when no named person is known.
11. **A map placeholder on one page only.** Micro-Analytical has a grey "Campus map" box and no other page has one.
   *Fix:* decide whether there is a map. Until then, remove the placeholder.

## Add

1. **A branded fallback for missing photos** (part of D3). Nine of the ten facility cards in the directory
   have no photo, and photos will take months to arrive.
2. **The type of space on every page.** Only Chemistry shows it ("Research lab"). The template
   requires it, and it is how D2 picks the variant.
3. **Turnaround.** It's in the template, but no page has it. Only show it for paid services, and only once the facility has confirmed it.
4. **"People who work here" filled in from the researcher pages,** as the template describes. Today each page has the
   people typed in by hand.
5. **A short-page variant** for the 25 directory entries without a page, based on the Chemistry page.

## Proposed section order (for D2)

The template's sidebar layout is only used by the short Chemistry page. Long pages already use
full-width bands, which read better on a phone. Proposal: **full-width bands for full pages, and
the sidebar only for short pages.** Update the template to match at D8.

1. Hero: photo, type and unit, name, one-liner, Where, Outside access, one fact for the type, button
2. About
3. What happens here: the work, in steps or photos
4. Services, or Ways to use for a studio or hall (hidden if there are none)
5. Featured item (optional)
6. Equipment
7. People and Research, side by side (each hidden if empty)
8. How to work with us (the gold band)
9. Contact and location, then the draft or "to confirm" box and the sources
10. Last updated

## Decisions for you

1. Full-width bands for full pages and the sidebar only for short pages, as proposed above?
2. Two button labels only, **Request a quote** and **Send an inquiry**?
3. A campus map on facility pages: yes, or leave it out?

## Design review (Dec 16, 2026)

After D2, three reviewers checked the shared layout using the impeccable design skill: desktop design, phones and accessibility, and consistency with the rest of the site. There were 0 automatic accessibility (axe) violations on 6 pages at 3 widths. Ten fixes were applied:

1. No empty photo box at the top: the text takes the full width until a photo arrives.
2. With a photo, the top section has fixed column widths (text 1.35, photo 1).
3. Grids pick their column count from the number of items, so none is left alone on a row (4 items make 2 by 2).
4. The main title is 60px, as on the other facility pages and the people pages.
5. The "To confirm" box has larger text and a gold edge.
6. A single service shows as one row, without the grey band.
7. "Photo to come" boxes are hidden from screen readers.
8. Service and source links are 44px tall.
9. "To confirm" and "Sources" are sub-headings (h3). People and Research are no longer one landmark named "People".
10. The draft label is an outline, so the gold button is the only solid gold shape at the top.

**Still needed before the three hand-built pages can move onto the shared layout:** a featured item block; services in groups with a fee-schedule link; photo galleries; "Access and costs" (hidden until filled); a "built with support" block; people with headshots and profile links; equipment rows that link to their own pages; a contact person who links to their profile. The hand-built pages also still use their own button labels and section names, and Micro-Analytical has three `href="#"` links.

**Not done:** shared colour settings for the site's greys (#F5F5F5, #5C5C5C, #D4D4D4 are used instead of the brand's #ECECEC and #404040). That is a site-wide cleanup.
