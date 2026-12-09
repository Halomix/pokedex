# Researcher profile template

The standard every researcher profile follows. Pairs with the visual mockup: *Researcher
profile template* (design canvas), styled to `docs/BRAND.md`.

## What a good profile does

A visitor should be able to answer three questions **in 10 seconds**, from the top of the page:

1. **Who is this, and what do they do?** In plain words, not a list of journal keywords.
2. **Can they help me?** What they're available for, and what kit they have access to.
3. **How do I reach them?** One obvious button.

Everything else (bio, projects, highlights) is there to build trust and spark ideas.

## Page order

| # | Section | Purpose |
|---|---|---|
| 1 | **Hero**: photo, role and department, name line (prefix, name, suffix, pronouns), one-liner, available-for, *Work with me*, profile links | Answers all three questions above the fold |
| 2 | **About** | Who they are and why it matters, plus expertise tags and an optional quote |
| 3 | **Where I work** | Cards for the labs, studios and halls they work in, with their primary space first. Each links to that space's facility profile: the bridge between people and places |
| 4 | **What I'm working on** | Current projects, with photos. Shows the work is real and alive |
| 5 | **Equipment I use** (sidebar) | Cards linking to the catalogue, each naming the space it lives in |
| 6 | **Highlights** | Awards, news, papers. Social proof |
| 7 | **Work with [name]** box | Repeats the call to action at the end |
| 8 | **Reviewed by / date** | Shows the profile is current |

The same person also appears as a **directory card** in the People grid: photo,
department, prefix, name and pronouns (no suffix), a short version of the one-liner, 2 tags, an "Open to contract work"
badge if it applies, and *View profile*.

## Fields

**Req** = required for launch. **Source** = where the content comes from: P = the person
(questionnaire), C = BU Communications, I = inventory pipeline, A = auto from public sources
(then confirmed by the person).

| Field | Req | Limit | Source | Notes |
|---|---|---|---|---|
| Name | ✅ | | P | The name they go by, first and last, e.g. "Jordan Ellis". Used for sorting (by last name) |
| Prefix | | 1 title | P | A title before the name: Dr., Prof., Elder, Rev. Only if the person wants it |
| Suffix | | up to 3 | P | Letters after the name: degrees, licences, honours (PhD, RN, P.Geo., FRSC), in the order the person gives them |
| Pronouns | | | P | Only if the person gives them, written exactly as they write them (she/her, they/them, he/him/il). Never guessed |
| Title | ✅ | 60 chars | C | e.g. "Associate Professor" |
| Department, faculty | ✅ | | C | Drives the breadcrumb and filters |
| **Headshot** | ✅ | 4:5 portrait, ≥ 1200 px tall | C | Comms photo session. Consistent background and light across profiles |
| **One-liner ("what I do")** | ✅ | 25 words / 160 chars | P, edited by C | See writing rules below. The most important field |
| Expertise tags | ✅ | 3–6 tags | P | From a shared tag list so filters work. New tags need Comms approval |
| **Available for** | ✅ | pick any | P | Three statements, each shown only if ticked: "This researcher is available for inquiries from the public." · "…for media inquiries." · "…for collaboration." None ticked = the block is hidden |
| About (bio) | ✅ | 80–150 words, 2 paragraphs | P / A, edited by C | Third person, plain language. Para 1 = the work, para 2 = background and students |
| Quote | | 25 words | P | Optional pull quote in their own voice, shown with the BU gold bar |
| **Projects** | ✅ (≥ 1) | 1–3 projects | P | Each: title (≤ 60 chars), 1–2 sentence summary (≤ 200 chars), photo (16:9), status (Active / Completed), partners, equipment used |
| Equipment I use | | any | I + P | Picked from the catalogue, never free text, so cards link to the right item and space |
| **Spaces (Where I work)** | ✅ (≥ 1) | 1–4 | I + P | Picked from the facility list, never free text. Exactly one marked **primary**, the rest "also works in". Card shows space photo, name, building, unit, counts of equipment and people, and links to the facility profile |
| Highlights | | up to 5 | P / A | Type (Award · In the news · Paper · Grant · Media) + text + link |
| Links | | | P / A | **Researcher's site** first, shown as "Researcher's site: [Name]" and linking to their own page, e.g. `https://people.brandonu.ca/alexandrep/`. Then ORCID, Google Scholar, LinkedIn (optional), each shown only if they have one |
| "In action" photos | | 2–6 | C | Person working in their lab, studio or hall. Also reused on equipment cards |
| Contact routing | ✅ | | C | Where *Work with me* inquiries go (open question in PLAN §7) |
| `approved_on` | ✅ | date | system | Set when the person signs off. Shown as "Profile reviewed by … · date" |

**Never on a profile:** personal phone numbers, home addresses, salary or grant dollar amounts
unless already public, student names without consent, or room numbers unless the facility
owner agreed.

## Name line

Every profile's name follows one pattern. The **prefix** goes before the name. The **suffix**
and **pronouns** go on a quiet line under the name, with a small gold dot between them.
Mockup: the *Name line* board on the design canvas, which also compares the other common
patterns (same line in grey, a labelled "Pronouns" row, a tag beside the name).

```
Dr. Alex Morgan          ← prefix + name (the big heading)
RN  •  she/her           ← suffix, gold dot, pronouns (small, light)
```

- **All three extras are optional** and come only from the person. Empty means nothing shows:
  no gap, no "Pronouns: none". Only pronouns: the line under the name is just "he/him".
- **Prefix:** Dr., Prof., Elder, Rev. Same size as the name.
- **Suffix:** letters after the name (PhD, RN, P.Geo., FRSC), in the order the person gives
  them, slightly brighter than the pronouns.
- **Pronouns:** lighter grey, never inside the heading. Screen readers hear "Pronouns: she/her";
  the gold dot is skipped.
- **Dr. or PhD, not both:** they say the same thing. Dr. with other letters (RN, P.Eng.) is fine.
- **Where each part shows:**
  - Profile hero: everything.
  - Directory cards and "People who work here" on facility pages: prefix and name, pronouns
    on the line under. No suffix, to keep cards short.
  - Page title, search results and breadcrumbs: prefix and name only.
  - "Work with [name]" box: first name only.
  - Sorting: by last name; the prefix is ignored.
- **Bio:** uses the person's pronouns. With none given, write around them using their name
  ("Jordan's lab studies…").

## Writing rules

**One-liner:** "I [verb] [what] so that [who benefits / why it matters]."

| ✅ Good | ❌ Avoid |
|---|---|
| "I work out where Manitoba's critical minerals came from, so companies and communities can find them without digging blind." | "Research interests include petrogenesis, geochemistry and mineralogy of rare-element pegmatites." |
| "I help nurses practise rare emergencies safely, using life-size patient simulators." | "Simulation-based pedagogy in undergraduate nursing education." |
| "I compose music for the pipe organ and teach people how to play it." | "Composer; organist; Associate Professor of Music." |

**General:**
- Write for a smart outsider, such as a company R&D lead or a journalist, not a specialist reviewer.
- Concrete beats abstract. Name the place, the material, the instrument, the people helped.
- Bio in third person, one-liner in first person.
- Spell out acronyms on first use (SEM → scanning electron microscope).
- Equipment names in the catalogue's wording, e.g. "Scanning electron microscope", not "JEOL JSM-6390LV".
- No stats that can't be checked. Every highlight has a link or a date.

## Photo guide (for Comms)

- **Headshot:** shoulders up, 4:5, neutral or campus background, natural light, eyes to camera.
- **In action:** the person *using* something: at the microscope, at the organ console, in
  the sim lab, in the field. Faces visible. Landscape 16:9 for project cards.
- Get a signed photo release. Name every file `lastname-firstname-[headshot|action-N].jpg`.

## Profile questionnaire (sent to each researcher, about 10 minutes)

1. How should your name appear? Any title before it (Dr., Prof.), letters after it (PhD, RN),
   and pronouns, if you want them shown. All optional.
2. In one sentence a non-specialist would understand: what do you do, and why does it matter?
3. Pick 3–6 expertise tags (from the list, or suggest one).
4. Which inquiries are you open to: from the public, from the media, for collaboration? (tick boxes)
5. What are you working on right now? Up to 3 projects: title, 1–2 sentences, partners, status.
   Attach a photo if you have one.
6. Which equipment, spaces or collections do you use? (pick from the catalogue)
7. Anything we're missing in the catalogue that you think is cool?
8. Highlights you're proud of (awards, news, papers): with links.
9. Links: your own site (e.g. your people.brandonu.ca page), ORCID, Scholar.
10. Headshot: do you have a recent one, or should Comms book a session?
11. Anything you do **not** want on your profile?

The draft goes back to the person for approval. Nothing is published without it.

## Data shape (for the build)

```yaml
id: ellis-jordan              # slug, used in the URL
prefix: Dr.                   # optional
name: Jordan Ellis
suffix: P.Geo.                # optional; letters after the name
pronouns: they/them           # optional, as the person writes them
title: Associate Professor
unit: geology                 # → units.yaml
faculty: science
headshot: people/ellis-jordan-headshot.jpg
one_liner: >-
  I work out where Manitoba's critical minerals came from, so companies and
  communities can find them without digging blind.
tags: [critical-minerals, electron-microscopy, geochemistry, field-mapping]
available_for: [public, media, collaboration]
bio: |
  Two short paragraphs…
projects:
  - title: Fingerprinting lithium in Manitoba pegmatites
    summary: Mapping the chemistry of mineral grains to tell productive rock bodies from barren ones.
    status: active
    photo: projects/pegmatites.jpg
    partners: [Industry partner]
    equipment: [sem-geology, xrd-geology]
equipment: [sem-geology, xrd-geology, icp-oes-geography]   # → catalogue ids
spaces:                       # → facilities.yaml; drives "Where I work"
  - {id: fac-bb-em-lab, role: primary}
  - {id: fac-bb-envgeochem-lab, role: also}
highlights:
  - {type: news, text: "BU News story headline", url: "https://…", date: 2026-05-01}
links: {site: "https://people.brandonu.ca/…/", orcid: "https://orcid.org/…", scholar: "https://scholar.google.com/…"}
contact_route: comms-inbox    # pending PLAN §7
approved_on: 2026-12-01
```

*The sample person ("Dr. Jordan Ellis") is fictional. The equipment is real BU inventory.*

## The bridge to facility profiles

The link runs both ways, from one source of truth. A person lists their spaces, and each
**facility profile** automatically shows a **"People who work here"** section built from
those links: primary users first, each with a photo, name, one-liner and a link back to the
profile. Equipment belongs to a space, so a facility page lists its equipment, and an
equipment card names the space it's in. Nobody maintains the same link in two places.
