# Facility profile design plan

Goal: give every facility a page as strong as a researcher's profile. A researcher page has a
headshot, a one-line "what I do", projects and a "Work with me" button. A facility page needs
the same pull: a photo of the space in use, a one-line outcome, what you can get done there,
the people, and one clear way to ask.

## What already exists

- [Facility profile template](facility-profile-template.md): the written standard (page order, fields, limits, never-show rules).
- A full-page **Facility profile** board in the design canvas (hero, key facts, services,
  people, research, equipment, "use this space", find-it). It uses a placeholder lab name and a
  real instrument list as sample content.

So this plan is about **refining and extending** that board, not starting over.

**Update, Dec 16, 2026:** the site now has 10 facility pages, built in three different layouts. The [audit](facility-audit.md) covers them and replaces the board as the starting point.

## What's missing

1. Only one layout. Facilities differ a lot: a core lab sells services, a recital hall hosts
   events, a skills lab runs training blocks, an observatory welcomes visitors.
2. No **directory card** for the Facilities grid (the researcher side has one).
3. No **equipment card** or item page in the collectible-card style from the main plan.
4. No photography direction, and no look for facilities that have no photo yet.
5. No rules for thin or overfull pages (no services, 60 pieces of equipment, a long name).
6. Not yet checked on mobile or against accessibility (WCAG AA).

## Phases

| Phase | Work | Output |
|---|---|---|
| **D1. Audit** ✅ [done Dec 16, 2026](facility-audit.md) | Review the current board against the researcher profile and [Brand guidelines](brand-guidelines.md). List what to keep, change and add. | A short change list |
| **D2. Type variants** | Design how the page flexes for: core facility / research lab, teaching lab, studio, performance space, simulation suite, collection, observatory or field site. Test each with a real, confirmed example from our research (for instance the Micro-Analytical Facility, the Lorne Watson Recital Hall, the nursing skills lab, the Gulliver Astronomical Observatory). | One board per type, sharing one skeleton. **Started Dec 16, 2026, in the site's code, not as boards:** the shared draft-lab layout (`site/src/pages/facilities/[lab].astro`, and `templates/lab.php` in the WordPress theme) now takes a `type`. It applies the audit's fixes: a photo space, Where and Outside access, one button label, no empty People section, the campus map link and Last updated. Tried on a research lab, a core facility, a performance space and an observatory. On Dec 16 the layout gained the optional sections the hand-built pages used (services groups, featured instrument, people photos and links, gallery, support, sources), and the Micro-Analytical Facility, Breast Cancer Lab and Knowledge Mobilization Suite (a studio) moved onto it. The Chemistry labs page moved onto it the same day, so every facility page now shares it. A simulation suite was added the same day: a draft page for the nursing skills and simulation lab, from the Faculty of Health Studies' public pages. Not yet tried: teaching lab, collection and field station. |
| **D3. Photo direction** ✅ [done Dec 16, 2026](photo-guide.md) | Decide the hero photo (the space in use, people, 4:3), supporting shots, equipment shots and a branded fallback. This list also feeds the visit shot list in [Facilities plan](../planning/facilities.md) Phase B, so it should be settled before any photo shoots. | A one-page shot guide and a fallback design |
| **D4. Cards** | Facility directory card (grid), equipment card and a simple equipment page. Use real display names from the inventory, never tags or costs. | Card boards |
| **D5. States and rules** ✅ [done Dec 16, 2026](facility-profile-template.md#page-rules) | Empty sections hidden or "coming soon"; many-items collapse; long names; access-mode badges; the room number off by default. | Rules in the template doc, plus example boards |
| **D6. Mobile and accessibility** ✅ done Dec 16, 2026 | Check at phone width, contrast, focus order, alt text for photos, pronouns and name line consistent with researcher pages. Swept all 45 pages at 1280px and 320px: axe (WCAG 2.2 AA and best practice), sideways scroll, tap targets under 24px, alt text, keyboard focus. Fixed: an empty email link and button on the Majumder profile (she hides her contact details on BU People), a long word overflowing a title at 320px, three small links on the What Were You Wearing page, and pronouns missing from facility People lists. Left as is: checkboxes are 20px but sit in 44px labels; the Breast Cancer Lab plaque photo has a long alt text because it reads out the plaque. | Fix list, then fixes |
| **D7. Review** | Show BU Communications and one facility contact. Revise. | Approved design |
| **D8. Freeze** | Update [Facility profile template](facility-profile-template.md) to match and mark the canvas boards as the standard. | Final template |

## Suggested order

1. **D1 and D2 first**, since the type variants decide what data each facility page needs.
2. **D3 next**, because it tells the photo visits (Phase B and C of the facilities plan) what to
   shoot. Doing the visits before this would waste trips.
3. **D4 and D5**, then **D6 and D7**, then **D8**.

D1 to D3 should be done before Phase E of the facilities plan (draft profiles), so the drafts
are filled into the final layout.

## Rules that stay fixed

- No asset tags, serial numbers, purchase prices, security details or room numbers on a
  facility page unless the owner agrees.
- Contacts and people are shown only after they approve.
- Facilities without a photo still look finished.
