# Project documentation

Picking up the work? Read the [handoff](HANDOFF.md) first. Then the [project plan](PLAN.md). It is the source of truth for scope, privacy policy, data model and the implementation roadmap.

## Planning

- [Site architecture plan](planning/site-architecture.md): how the site is built and deployed, and the move from the prototype to a build in this repo.
- [Facilities plan](planning/facilities.md): grouping inventory, preparing visits, verifying facilities and collecting content.
- [Facilities ranking](planning/facilities-ranking.md): draft Tier 1 to 3 ranking, the facilities/researchers split and the inventory mapping.
- [Interview kits](planning/interview-kits.md): which interview to use for a researcher-led lab, a managed facility, a researcher with no space, and Tier 2 and 3 spaces.
- [Research centres plan](planning/research-centres.md): how to link researchers and projects to existing centre websites.

## Design

- [Brand guidelines](design/brand-guidelines.md): BU colour, typography, logo and photography standards.
- [Facility design plan](design/facility-design-plan.md): design work, variants, cards and review phases.
- [Facility pages audit](design/facility-audit.md): the built facility pages checked against the template (stage D1).
- [Facility photo guide](design/photo-guide.md): the shot list for every visit, what never goes in a photo, and what pages show until photos arrive (stage D3).
- [Researcher profile template](design/researcher-profile-template.md): sections, content fields and photography for people.
- [Facility profile template](design/facility-profile-template.md): sections, service details, access and contact information for spaces.

## Verification

- [Prototype fact check](verification/fact-check.md): claims checked against public sources and items requiring confirmation.

## Interview materials

Start with the [interview guide](interview/README.md): which kit to use for a researcher-led lab, a managed facility, a researcher, or a Tier 2 or 3 space, and how to fill them in on a device or on paper.

| Interview | Browser form | Printable copy |
| --- | --- | --- |
| Researcher | [Web form](interview/researcher-interview.html) | [PDF](interview/researcher-interview-printable.pdf) |
| Facility | [Web form](interview/facility-interview.html) | [PDF](interview/facility-interview-printable.pdf) |
| Tier 1 facilities (Nick) | [Questions](interview/tier1-questions-for-nick.md) | — |

## Facility visit sheets

One printable sheet per facility to take on visits (facilities plan, Phase B): the same questions, photo list and sign-off on every sheet, with that facility's details and item list at the top. [Blank template](visit-sheets/template.pdf) · [Example: Micro-Analytical Facility](visit-sheets/example-micro-analytical-facility.pdf), from public sources only.

Made by `pipeline/visit_sheet.py`. Real sheets list rooms and models, so write them to `data/raw/visit-sheets/` (gitignored), never here.

Interview forms are for collecting and reviewing information. They do not replace the owner's approval before publication.
