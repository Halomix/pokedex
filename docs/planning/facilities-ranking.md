# Facilities ranking (draft)

A public-source ranking of BU research facilities, used to choose the first facility profiles.
Source: an audit by another Claude agent, dated Dec 10, 2026. Its source links were lost when it
was pasted, so its key Tier 1 claims were re-checked separately. Results are in
[the fact check](../verification/fact-check.md#facilities-ranking-audit-tier-1-claims).

**Status:** provisional. The "Insider" column is for Nick and the facility contacts to fill in
([questions](../interview/tier1-questions-for-nick.md)). Tier 1 is final only once that column is
done.

## Open issues

1. **Labs and research groups are mixed together.** Some entries are research programmes
   with little or no equipment of their own. They belong on researcher profiles and Projects,
   not on facility cards. See [The split](#the-split).
2. **Scores don't decide the tiers.** Some 11s are in Tier 1 while a 13 is in Tier 2. Each
   move has a reason, given in the "Why" column. Treat those reasons as overrides, not as a
   ranking by score.
3. **Sources.** The audit's links were lost. Only the Tier 1 claims were re-checked. Tier 2
   claims remain unchecked.
4. **No link to the inventory.** The new labs have no `FACILITY_ID` yet. See
   [Inventory mapping](#inventory-mapping).
5. **"Tier 1 had 12, the list has 11."** The audit says this (the list now has 10, see [Review changes](#review-changes-2026-12-11)). It can't be checked from the
   repo, which holds no tier list. It probably refers to the private workbook.

## Scoring

Five criteria, each scored 0–3, total out of 15:

| | 0 | 1 | 2 | 3 |
|---|---|---|---|---|
| **R** Research standing | Unconfirmed | Established local work | Competitive funding or a solid research record | Research chair or national distinction |
| **O** Outside offer | Unconfirmed | Mainly internal | Evidence of collaboration | Explicit external services, partnerships or public access |
| **E** Equipment | Unconfirmed | General-purpose | Specialist | Distinctive infrastructure |
| **A** Activity | No dated evidence | Historical or undated | 2023–24 evidence | 2025–26 evidence |
| **V** Visual and story | Unclear | Limited | Good profile potential | Compelling story and visuals |

A 0 means "no public evidence", not "no value". V is an editorial judgment. These scores are
separate from the equipment rarity tiers in `docs/PLAN.md` §4, and the two systems still need
to be reconciled.

## The split

**Facilities:** spaces with equipment. These get facility pages and equipment cards.

| # | Facility | Lead | Department | Score |
|---|---|---|---|---|
| 1 | Micro-Analytical Facility, including the Manitoba Mineral Analytical Facility (MMAF) | Ayat Baig | Geology | 14 |
| 2 | Breast Cancer Cell & Molecular Research Laboratory (new) | Mousumi Majumder | Biology | 13 |
| 3 | Laboratory for Applied Research in Resource Geology (LARRG) | Hamid Mumin | Geology | 14 |
| 4 | Cassone Lab (new) | Bryan Cassone | Biology | 13 |
| 5 | Environmental Science Laboratories | Alex Koiter, Terence McGonigle | Env. Science / Biology / Geography | 12 |
| 6 | Gulliver Astronomical Observatory, absorbing the Astronomy Laboratory | Tyler Foster (to confirm) | Physics & Astronomy | 14 |
| 7 | Ribosome Assembly and Ribosomopathy Lab (new) | Michael Charette | Chemistry | 12 |
| 8 | Lorne Watson Recital Hall | School of Music office | School of Music | 13 |
| 9 | Knowledge Mobilization Suite | Nick Brown | Research & Graduate Studies | 11 |
| 10 | Nursing skills and simulation lab (**pending: contact to confirm**) | Unconfirmed | Health Studies (to confirm) | 10 |

Order follows the audit: usefulness to outsiders first, then distinctiveness, breadth and
story. The Recital Hall adds arts breadth and is bookable by outside groups. Slot 10 is
provisional: if Nick confirms the Quantum Computing Laboratory has its own dedicated room, it
takes that slot instead. Reserves, in order: Quantum Computing Laboratory (only with its own
room), kinesiology and exercise physiology, Visual Art studios.

The Quantum Computing Laboratory (Plosker, score 12, new) is not Tier 1 unless Nick confirms a
dedicated room. Its equipment is classical computers and software, not quantum hardware.

**Researchers and projects:** research programmes without confirmed facilities of their own.
These go into the Phase 3 people work, as profiles with projects.

| Researcher | Department | Programme | Why not a facility |
|---|---|---|---|
| Michelle Lam | Education | The Story Grounds (name not found publicly) | Storytelling and film research, CRC. Equipment score 1 |
| Aloysius Anyichie | Education | CREAMS Research Lab | SSHRC-funded. No physical space confirmed |
| Nancy Newall, Marysia Lazinski | Psychology | Social Wellness Research Lab | Community research. Equipment score 0 |
| Roberto Limongi | Psychology | Writing-brain Laboratory | Imaging equipment's location and owner unconfirmed. Move to facilities if confirmed |
| Shrinwantu Pal | Chemistry | Hydrogen storage, clean-energy chemistry | No distinct facility found |
| Emily Holland | Anthropology | Forensic anthropology | No named lab found |
| Christophe LeMoine | Biology | LeMoine lab, comparative animal physiology (lab name to confirm) | Equipment score 1. Appears via "Where I work" on his profile |
| Barry Madison | Biology | MADECOPET Lab | Equipment score 1. Appears via "Where I work" on his profile |

## Current Tier 1: proposed changes

| Facility | Lead | R | O | E | A | V | Total | Proposed | Why |
|---|---|---|---|---|---|---|---|---|---|
| Micro-Analytical Facility | Ayat Baig | 2 | 3 | 3 | 3 | 3 | 14 | 1 | Upgraded SEM and XRD. Established external services |
| LARRG | Hamid Mumin | 3 | 3 | 2 | 3 | 3 | 14 | 1 | Industry, government and community partnerships |
| Environmental Science Laboratories | Koiter, McGonigle | 2 | 1 | 3 | 3 | 3 | 12 | 1 | CFI-supported analytical infrastructure. Not a testing service |
| Gulliver Astronomical Observatory | Tyler Foster* | 2 | 3 | 3 | 3 | 3 | 14 | 1 | Largest publicly accessible telescope in Manitoba. Dome being replaced |
| Knowledge Mobilization Suite | Nick Brown | 1 | 2 | 2 | 3 | 3 | 11 | 1 | Production equipment and training. Not a public rental studio |
| Functional Genomics Laboratory | Bernadette Ardelli* | 3 | 1 | 3 | 1 | 2 | 10 | 2 | Who runs it day to day is unconfirmed |
| Mycology Research Laboratory | Wendy Untereiner* | 3 | 2 | 2 | 2 | 2 | 11 | 2 | Little recent operational information |
| Ecotoxicology and Health Assessment Lab | Bernadette Ardelli* | 3 | 1 | 2 | 1 | 2 | 9 | 2 | Confirm it is separate and active |
| Biocontainment and Tissue Culture Lab | Bernadette Ardelli* | 3 | 1 | 2 | 1 | 2 | 9 | 2 | Better shown as supporting infrastructure |
| Archaeological Residue Analysis Lab | Mary Malainey* | 3 | 1 | 2 | 1 | 3 | 10 | 2 | Current operation and access unconfirmed |
| Astronomy Laboratory | Tyler Foster* | 2 | 1 | 2 | 1 | 2 | 8 | Merge into Gulliver | One astronomy page is clearer for visitors |

\* Current operator or access to confirm. Ardelli has been VP (Research & Graduate Studies)
since January 2024, so her three labs need a separate day-to-day contact.

## Current Tier 2

| Facility | Lead | Total | Proposed | Note |
|---|---|---|---|---|
| Lorne Watson Recital Hall | School of Music office | 13 | 1 (moved 2026-12-11) | Strong equipment and external bookings. Mainly a venue. Added for arts breadth |
| Kinesiology and exercise physiology lab | Scott Forbes* | 11 | 2 | Strong researcher. Facility and testing offer unconfirmed |
| Nursing skills and simulation lab | Unconfirmed | 10 | 1, pending (moved 2026-12-11) | High-fidelity simulation. Contact and outside access unconfirmed |
| Visual Art studios: ceramics, printmaking | Department | 10 | 2 | Specialist studios. Outside bookings unconfirmed |
| Biology physiology and neuroscience labs | Neal Melvin; others unconfirmed | 10 | 2 | Melvin's lab active in 2025 |
| Geography field and remote-sensing lab | Alex Koiter* | 10 | 2* | Remote-sensing facility unconfirmed |
| Biology respirometry lab | LeMoine or Madison* | 9 | 2* | Probably part of one of their labs |
| Electronic music studio | Unconfirmed | 8 | 2 | Operator and access unconfirmed |
| Chemistry instrument labs | Bryan Hill (chair) | 7 | 2* | Inventory and shared use to confirm |
| Biology core instrument lab | Unconfirmed | 7 | 2* | This exact grouping unconfirmed |
| Biology microscopy and imaging labs | Unconfirmed | 7 | 2* | Shared vs lab-specific instruments |
| Biology molecular labs | Several | 7 | 2* | Link to the named labs instead |
| Solid-state NMR and magnets lab | Unconfirmed | 7 | 2* | May be the same NMR as Chemistry's |
| Media Room | Unconfirmed | 7 | 2 | Outside access unconfirmed |
| Sports Medicine Centre | Schad Richea* | 7 | 3 | Clinical services. No research programme found |
| Piano studios | School of Music | 7 | 3 | Teaching rooms, not the concert pianos |
| Physics computing cluster | Unconfirmed | 6 | 2* | Still running? |
| Psychology behaviour labs | Unconfirmed | 4 | 3 | Replace with named labs |
| Rock mechanics lab | Unconfirmed | 4 | 3* | Historical. Current use unconfirmed |
| Chemistry physical chemistry lab | Unconfirmed | 2 | 3 | Not confirmed as a separate facility |
| Flow cytometry and microscopy lab | Unconfirmed | 1 | 3* | Standalone flow cytometry unconfirmed |
| 3D scanning and printing | Unconfirmed | 1 | 3* | Library facility unconfirmed |

## New entries (scored)

| Lab | Lead | R | O | E | A | V | Total |
|---|---|---|---|---|---|---|---|
| Breast Cancer Cell & Molecular Research Laboratory | Mousumi Majumder | 3 | 2 | 2 | 3 | 3 | 13 |
| Cassone Lab | Bryan Cassone | 2 | 3 | 2 | 3 | 3 | 13 |
| The Story Grounds | Michelle Lam | 3 | 3 | 1 | 3 | 3 | 13 |
| Quantum Computing Laboratory | Sarah Plosker | 3 | 2 | 2 | 3 | 2 | 12 |
| Ribosome Assembly and Ribosomopathy Lab | Michael Charette | 2 | 2 | 2 | 3 | 3 | 12 |
| LeMoine lab | Christophe LeMoine | 2 | 3 | 1 | 3 | 3 | 12 |
| MADECOPET Lab | Barry Madison | 2 | 2 | 1 | 3 | 3 | 11 |
| Writing-brain Laboratory | Roberto Limongi | 2 | 2 | 1 | 3 | 3 | 11 |
| CREAMS Research Lab | Aloysius Anyichie | 2 | 3 | 0 | 3 | 2 | 10 |
| Social Wellness Research Lab | Newall, Lazinski | 2 | 3 | 0 | 2 | 2 | 9 |
| Science vivarium | Unconfirmed | 0 | 1 | 2 | 1 | 2 | 6 |
| Herbarium | Unconfirmed | 0 | 1 | 1 | 1 | 2 | 5 |

The vivarium and herbarium are Tier 3 until a curator or operator is confirmed. MMAF is part of
MAF; don't count it twice.

## Inventory mapping

The new facilities need a `FACILITY_ID` in the private workbook (`data/raw/`, never
committed). Their equipment probably sits in holding groups such as `FAC-BB-BIO-UNSORTED`.
Proposed IDs follow the `FAC-<building>-<short name>` rule. Buildings marked "?" are unconfirmed:

| Facility | Proposed ID |
|---|---|
| Breast Cancer Cell & Molecular Research Lab | `FAC-BB-BIO-MAJUMDER` |
| Cassone Lab | `FAC-BB-BIO-CASSONE` |
| Ribosome Assembly and Ribosomopathy Lab | `FAC-BB-CHEM-CHARETTE` |
| LeMoine lab | `FAC-BB-BIO-LEMOINE` |
| MADECOPET Lab | `FAC-BB-BIO-MADISON` |
| Quantum Computing Laboratory | `FAC-?-MATH-QCL` |

Steps, in the workbook: add these rows to the Facilities tab. Move matching rows out of the
holding groups by room number. Mark anything unsure "needs visit".

## Insider column

To be filled in from Nick's answers. One line per Tier 1 facility: willing (yes / no /
unknown), contact confirmed, and anything Nick has seen in person.

| Facility | Willing | Contact | Notes |
|---|---|---|---|
| Micro-Analytical Facility | | | |
| Breast Cancer Cell & Molecular Research Lab | | | |
| LARRG | | | |
| Cassone Lab | | | |
| Environmental Science Laboratories | | | |
| Gulliver Astronomical Observatory | | | |
| Ribosome Assembly and Ribosomopathy Lab | | | |
| Lorne Watson Recital Hall | | | |
| Knowledge Mobilization Suite | | | |
| Nursing skills and simulation lab (pending) | | | |
| Quantum Computing Laboratory (reserve) | | | |

## Review changes (2026-12-11)

Changes made after review. The Insider column is still empty, so the list is provisional and
depends on Nick's answers. Tier 2 claims remain unverified.

- **Consistency rule.** Entries with equipment score 1 go to researcher profiles, as with Lam's
  Story Grounds. LeMoine lab and MADECOPET (Madison) both score 1, so they moved out of Tier 1
  into the researcher list. They still appear through "Where I work" on the profiles.
- **Quantum Computing Laboratory.** Moved to reserve. It returns to Tier 1 only if Nick confirms
  it has its own dedicated room.
- **Lorne Watson Recital Hall.** Added to Tier 1 (score 13, externally bookable) for arts breadth.
- **Slot 10.** Nursing simulation lab, marked pending until its contact is confirmed. The
  Quantum lab is the alternative if its room is confirmed.
- **Tier 1 is now 10 facilities,** in the order of the table in [The split](#the-split).
