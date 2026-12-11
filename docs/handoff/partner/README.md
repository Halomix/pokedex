# Handoff: Partner page, home audience cards, facility access and costs

Built and checked in the old scratchpad prototype (the hand-built `index.html` that fed `gh-pages`) on 2026-12-11, before the move to the Astro site. **Not live.** This folder holds everything needed to port it into `site/`. It is a design and behaviour reference, not code to drop in.

## What it adds

1. **Home: "Who are you?" cards.** Four cards: Business and industry → Partner page; Media → People filtered to *Media enquiries*; Students → People (no filter, since there is no supervision flag in the data); Researchers and collaborators → People filtered to *Collaboration*. Card counts come from the data at build time.
2. **Home: "Browse by field".** Top 8 departments by count, as chips, each opening People filtered to that department, plus "All departments".
3. **People pre-filtering by URL.** `#people?avail=Media%20enquiries`, `?avail=Collaboration`, `?dept=<name>`, `?tag=<topic>`. Known values tick their checkboxes; unknown values are ignored. The URL stays in step with the filters (`history.replaceState`), so links can be shared. A "Filtered by: …" line shows under the result count. In Astro, use real query strings on `/people/`.
4. **Partner with BU page** (new nav item): what BU can help with (expertise, equipment and labs, student projects), four steps, a "Describe your challenge" form, "Funding that can help" (Mitacs Accelerate, NSERC Alliance, NRC IRAP, CFI Research Facilities Navigator), and a to-confirm note.
   - The form validates (error summary with links, per-field messages, focus handling) and then shows a confirmation that says the prototype sends nothing. **No backend.** Where it goes in the live site is still to decide.
   - The named Research Services contact is a placeholder. Don't invent one.
   - Funding text came from search results only. The official sites were blocked from the build environment. No amounts, percentages or eligibility are stated. Check each against its official site before going live.
5. **Facility "Access and costs" block** on Tier 1 facility pages (MAF, Majumder lab): who can use it, a three-column rate table (BU researchers / other universities / industry and community), and how to book. When empty, which is every row today, it shows one line: "Costs and booking are being confirmed with the lab. Ask about access."
   - New `records.csv` columns: `access_who`, `rate_internal`, `rate_academic`, `rate_industry`, `booking`. Leave empty until the lab confirms.

## Files here

| File | What it is |
|---|---|
| `partner.js` | Partner page markup and CSS (prototype build module) |
| `partner.client.js` | Form validation and confirmation behaviour |
| `prototype-build.patch` | Changes to the prototype's `build.js` (nav item, home sections), `shell.html` (route, hash query parsing), `people.client.js` and `people.js` (pre-filter handoff, URL sync, "Filtered by" line) |
| `content-pipeline.patch` | `records.csv` columns, `content/README.md` rule, `pipeline/records.js` facility columns. **Don't apply as-is:** `records.csv` has since gained 8 rows. Re-add the 5 header columns and pad every row with `,,,,,`. |
| `shots/` | Desktop and phone screenshots, the form confirmation, and the access block empty and with TEST values (the TEST values are not real) |

## Checks it passed in the prototype

33 functional Playwright tests (cards, chips, URL filters, keyboard-only form flow, no network request on submit), axe 0 violations on all 12 routes at 1440 and 390, no horizontal scroll, impeccable detector clean. Re-run the equivalents after porting.

## Still to confirm

Research Services contact and where the form goes; the four-step wording and whether BU charges for coordination; which student project options exist; funding programme wording and links; whether any BU labs are on the CFI Navigator.
