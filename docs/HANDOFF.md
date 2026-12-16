# Handoff: where the project stands and what's next

Written Dec 16, 2026, for the next Claude Code session (a different account). Read this first,
then `CLAUDE.md`, [PLAN.md](PLAN.md) and [docs/README.md](README.md).

## 1. Where things are

- **Repo:** `Halomix/pokedex`. **Working branch:** `claude/facility-design-d1`, 23 commits
  ahead of `main`. **Open PR:** https://github.com/Halomix/pokedex/pull/17 (Facility pages:
  design stages D1 to D3, shared layout, photo guide). Everything below is on that branch.
  Keep working on it, or start a new branch from it if the PR merges first.
- **Two copies of the site that must match:**
  - `site/`: the Astro prototype, built to GitHub Pages at https://halomix.github.io/pokedex/.
  - `wordpress/bu-research-theme/`: the WordPress theme for BU's real site. It mirrors every
    page. Change one, change both, then run the parity check (section 4).
- **Content:** `content/*.csv` and `content/pages/*.yaml`, with schemas in
  `site/src/content.config.ts` and `site/src/lib/page-schemas.ts`. WordPress gets the same
  content via `wordpress/import.mjs`.
- **People:** "Nick" is Nick Brown, who runs the Knowledge Mobilization Suite and works on
  this project with the user.

## 2. Rules that must not slip

- **Private data never goes in git** (PLAN.md §2, `CLAUDE.md`): serial numbers, asset tags
  (PROPERTY_NUM), GL codes, costs, home-inventory names. Raw workbooks stay in `data/raw/`
  (gitignored). Make, model and year only after verification. Room numbers only when the
  facility owner agrees: the build now fails on any "Room 208"-style text.
- **Contacts and people** appear only after they approve. Interview notes stay out of git.
- **PLAN.md §7 still-open questions:** don't raise them unprompted. Ask them only when the
  user asks to revisit the questions, and record the answers in the plan.
- **Visit prep is postponed** by the user: don't start Phase B prep or the prep sheet unless
  asked. Interviews and visits are planned for next year.
- **Dr. Majumder's email:** she hides her contact details on BU People, so her profile shows no
  email. She agreed to it on the Breast Cancer Lab page (note in
  `content/pages/breast-cancer-lab.yaml`). Keep both as they are.
- **The user's style:** short, plain replies. When they ask "what is X", explain it plainly
  with an example before doing anything. End each reply with what was not checked and any
  risk. Confirm before anything outward-facing (merging, deleting, sending).

## 3. Private files the new session won't have

These are gitignored and were only on the old session's machine. Ask the user to upload them
again into `data/raw/` before any inventory work:

- `ce_by_building_WORKING.xlsx` (the source inventory)
- `ce_by_building_TRIAGE.xlsx` (output of `pipeline/triage.py`)
- `keep_list.xlsx` (the reviewed keep list; its Concerns tab has a "Desk check, Dec 16, 2026" column)
- `inventory_CLEANED.xlsx`, `items_needing_rooms.xlsx`

`content/equipment.csv` was already grown from the keep list (172 entries), so site work
doesn't need these files.

## 4. Build and check

```bash
cd site && npm ci && npm run build
```

The build runs the BU People fetch and the public data check first, then checks the built
pages and writes `dist/sitemap.xml`. Clear Astro's stale content cache with
`rm -f site/.astro/data-store.json` if content changes don't show.

WordPress parity (text, links and pixels on 15 main pages at desktop and phone, plus titles and
preview tags on all 45 pages):

```bash
(cd wordpress/checks && npm install)
```

```bash
wordpress/setup-test.sh /home/user/wp-test &
```

```bash
wordpress/checks/parity.sh /home/user/wp-test
```

Expect "screenshots compared 30 differences 0" and "pages 45 mismatches 0". The accessibility
and phone sweep is `node wordpress/checks/sweep.js`, with `npx astro preview --port 4321`
running in `site/`. Known and accepted: 20px checkboxes inside 44px labels, and one long alt
text on the Breast Cancer Lab page.

**Environment notes from the old session:**
- `gh pr create` fails because GraphQL is blocked. Use `gh api repos/Halomix/pokedex/pulls`.
- Agents can't delete remote branches (the proxy answers 403). The user deletes them.
- The network allowlist includes www.brandonu.ca, news.brandonu.ca and people.brandonu.ca
  (the personal "pokedex" environment), which is enough for desk research from BU's own pages.
- The parity check needs MariaDB (`apt-get install -y mariadb-server`) and the theme linked in and
  activated after `setup-test.sh` (see `wordpress/bu-research-theme/README.md`).

## 5. Done so far (this branch)

- Facility design D1 (audit), D2 (one shared layout for all facility pages), D3 (photo guide),
  D5 (page rules, written into `docs/design/facility-profile-template.md` and enforced by the
  build) and D6 (phone and accessibility pass on all 45 pages).
- Ten facility pages on the shared layout, including a draft Nursing Skills and Simulation Lab.
- Equipment page: 172 entries, with working search, filters (counts from the data) and sort.
- Fact-check fixes (`docs/verification/fact-check.md`; 4 items still ❓).
- Desk checks on the keep-list concerns.
- Site basics: titles, descriptions, link previews (`img/share.jpg`) and the sitemap, on both
  sites. WordPress's sitemap is limited to the site's pages, with no users list. The site stays
  `noindex` until launch.

## 6. What still needs doing

### A. Work that needs no interviews or visits (in this order)

1. **Merge PR #17.** This is the user's call, so ask first. The 10 old merged branches were deleted
   Dec 16, 2026: `all-148`, `astro-port`, `field-photos`, `page-text`,
   `people-api`, `people-decision`, `services`, `wordpress-test`, `wp-install` and `wp-theme`,
   all under `claude/`.
2. **Done Dec 16, 2026: "Ask about this" links.** Each entry with a facility page goes to that page's
   email (prefilled subject "Inquiry: <item>"), or its booking form when it has no email (the Suite).
   The rest go to the Partner page (149 entries) until department office emails are collected.
3. **Done Dec 16, 2026: facility pages list equipment from `equipment.csv`.** Each page shows its
   entries there first, then the YAML `equipment.items`, which now hold only what the inventory lacks
   (the dome, the acoustics, the teleprompter). At most 9; over that, a "See all N" link. Makes show
   in the grey line under each item, from `make_model`. Leco TruSpec, Varian ICP-OES, Shimadzu, Olympus,
   Conviron, TriCaster and Steinway were added there, each named on BU's research facilities or Lorne
   Watson Hall page and matched to the inventory. Baldwin is a page item on the recital hall. The Geology lab still has its own list,
   because `equipment.csv` puts those instruments under the Micro-Analytical Facility. Check with Nick.
4. **Done Dec 16, 2026: small cleanup.** The Chemistry page is on the shared layout (draft, contact
   chemistry@brandonu.ca from the department's page), its makes are in `equipment.csv`, and the stray
   `people-preview-bolaji.png` is gone. Still open: the Collection and Field station space types exist,
   but no page uses them yet. In `facilities.csv`, Chemistry is still `kind: short`, so the Facilities
   list shows it with the short entries.
5. **Done Dec 16, 2026: inventory pipeline, Phase 1.** `make data` builds the private and public
   datasets and runs the tests (`pipeline/README.md`). The public file is gitignored until its makes and
   models are verified. Not done: a manual-additions sheet, and merging split-cost groups (triage only
   marks them DUPLICATE). `content/equipment.csv` is still hand-made from the keep list, not built from
   the public file.
6. **Flyers built from data.** The flyers in `docs/flyers/` are hand-made HTML and PDF.
   `docs/planning/site-architecture.md` lists "flyers built from the same data" as still to do.
7. **Real projects for the 8 placeholders.** `content/projects.csv` rows `sample-1` to
   `sample-8` are samples. Replace them with real projects from public BU sources (BU News,
   faculty pages). The user said to hold this for now, so ask before starting.
8. **Done Dec 16, 2026: inquiry form, option 2.** The Partner page form sends by `wp_mail` once an
   address is set in Settings > General ("Partner inquiries go to"); see the theme README. Before
   launch: BU picks the address (Research Services?) and checks that WordPress can send mail. The
   Astro prototype still sends nothing.
9. **Check the equipment kinds with Nick.** The 11 kinds in `equipment.csv` are our own
   grouping, and the old design said 12. The buildings for the Environmental Science
   Laboratories (6 entries, "Building to confirm") and the 3 anthropology entries are unknown.

### B. Needs people (later, when the user says so)

- Design D7: review with BU Communications and one facility contact. Then D8: freeze the
  template.
- Facilities plan Phases B to F (`docs/planning/facilities.md`): visit prep, visits and photos,
  reconciling, profile drafts, handover.
- PLAN.md Phase 2 verification round. Phase 3: researcher questionnaires, photos and sign-off.
- The 4 open items in `docs/verification/fact-check.md`, and the 6 draft facility pages'
  "awaiting" lists.

### C. Known limits to keep in mind

- **Room-number check:** it blocks every room number. Add an allowlist in
  `site/scripts/check-public-data.mjs` when the first owner agrees to show one.
- **Long titles on phones:** they break mid-word. Real browsers add a hyphen; the headless test
  browser can't.
- **Link previews:** they only show once the site is deployed.
