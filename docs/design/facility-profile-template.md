# Facility profile template

The standard for every facility page: a lab, studio, hall, simulation suite, collection or
other named space. Pairs with the *Facility profile* artboard in the design canvas (next to
the researcher profile), styled to [Brand guidelines](brand-guidelines.md).

## What a good facility page does

A visitor should know within 10 seconds:

1. **What is this place, and what can it do for me?** In plain words, as outcomes ("find out
   what your sample is made of"), not as a list of instrument models.
2. **Can I use it, and how?** Paid service, collaboration, booking, or not available externally.
3. **Who do I talk to?** One button, plus the people who work there.

## Page order

| # | Section | Purpose |
|---|---|---|
| 1 | **Hero**: photo, type and unit, name, one-liner, key facts (location, outside access, turnaround), *Ask about using this space* | Answers all three questions above the fold |
| 2 | **About this space** | What happens here and who it's for, in two short paragraphs |
| 3 | **What you can get done here** (services) | Each service as an outcome, with its access mode |
| 4 | **People who work here** | Built automatically from researchers' "Where I work". Lead or primary users first, then technicians, then others. Links back to each profile |
| 5 | **Research happening here** | Built automatically from projects that list this space |
| 6 | **Equipment here** (sidebar) | Catalogue items located in this space, each linking to its equipment page |
| 7 | **Use this space** box (sidebar) | Three steps to access, plus the inquiry button |
| 8 | **Find it** (sidebar) | Building, campus map, visiting rules |
| 9 | **Last updated** | Shows the page is current |

## Fields

**Req** = required for launch. **Source:** I = inventory pipeline, F = facility contact
(questionnaire), C = BU Communications, R = derived from researcher profiles.

| Field | Req | Limit | Source | Notes |
|---|---|---|---|---|
| Name | ✅ | 40 chars | F, C | What people call it, e.g. "Electron Microscopy Lab", "Lorne Watson Recital Hall" |
| Type | ✅ | pick one | F | Research lab · Teaching lab · Studio · Performance space · Simulation suite · Collection · Core facility · Field station |
| Unit | ✅ | | I | Owning department or office |
| **One-liner** | ✅ | 20 words | F, edited by C | Outcome-first: what a visitor can find out, make or do here |
| Hero photo | ✅ | 4:3, people in action | C | The space *in use*, not an empty room |
| About | ✅ | 60–120 words | F | What happens here, who uses it, students' role |
| Building | ✅ | | I | From `BUILDING_CODE` |
| Room number | | | I | Shown **only** if the facility contact agrees |
| **Outside access** | ✅ | pick any | F | Paid service · Collaboration · Bookable · Teaching use only · On display only · Not available externally |
| Turnaround | | | F | Typical time from inquiry to results, if it's a service |
| **Services** | ✅ if accessible | 1–6 | F | Each: outcome name (≤ 40 chars), one sentence, access mode. Rates are "on request" unless the unit publishes them |
| Equipment here | | any | I | Inventory items with this `FACILITY_ID`, plus manual additions |
| People who work here | | auto | R | From researcher profiles that list this space. Roles: Lab lead · Technician · Also works here |
| Research happening here | | auto | R | Projects whose spaces include this facility |
| Access steps | ✅ if accessible | 3 steps | F | Plain steps from inquiry to results |
| Contact routing | ✅ | | C | Where inquiries go |
| Visiting rules | | 1 sentence | F | e.g. "By appointment", "Safety training required" |
| `updated_on` | ✅ | date | system | Shown as "Last updated" |

**Never on a facility page:** asset tags, serial numbers, purchase prices, security or alarm
details, internal access codes, or a room number without the owner's agreement.

## One source of truth for links

- A **researcher** lists their spaces, one marked primary. The facility page builds "People
  who work here" from those links.
- A **project** lists the spaces it uses. The facility page builds "Research happening here"
  from those.
- An **equipment item** has one `FACILITY_ID`. The facility page lists it under "Equipment
  here", and the researcher's "Equipment I use" names the space.

Nothing is typed twice, so a change on one page shows up everywhere.

## Facility questionnaire (for the facility contact, about 10 minutes)

1. What do people call this space? What kind of space is it?
2. In one sentence, what can someone find out, make or do here?
3. Who uses it day to day: researchers, students, the public?
4. What could an outside person or company get done here? (list services as outcomes)
5. How can outsiders use it: paid service, collaboration, booking, or not at all?
6. Typical turnaround? Any training or safety requirements?
7. Who should inquiries go to? Who runs bookings?
8. Is our equipment list for this space right? Anything cool missing, scientific or not?
9. Can we show the room number? Any visiting rules?
10. When can Communications photograph the space in use?

## Data shape (for the build)

```yaml
id: fac-bb-em-lab
name: Electron Microscopy Lab
type: research-lab
unit: geology
building: BB
room: null                      # only if the owner agrees
one_liner: >-
  Magnify rock, soil and materials thousands of times and find out exactly
  what they're made of.
about: |
  Two short paragraphs…
photo: facilities/fac-bb-em-lab.jpg
access: [paid-service, collaboration]
turnaround: "[x] business days"
services:
  - {name: High-magnification imaging, summary: Detailed images of a sample's surface and texture., access: paid-service}
  - {name: Elemental analysis, summary: Which elements are in a sample and where., access: paid-service}
  - {name: Mineral identification, summary: Identify minerals in a powdered sample by X-ray diffraction., access: collaboration}
access_steps:
  - Tell us about your samples and what you need to know.
  - We confirm what's possible, the cost and timing.
  - Send samples, or book training to run them yourself.
contact_route: comms-inbox      # pending PLAN §7
visiting: By appointment
updated_on: 2026-12-01
# derived, never stored here: equipment (by FACILITY_ID), people (from person.spaces), projects
```

*The sample facility's name and people are placeholders. The equipment is real BU inventory.*
