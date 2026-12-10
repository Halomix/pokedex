# Research centres: integration plan

Brandon University has three dedicated research centres. Each one already runs its own website,
news, events and publications. This site will not promote them or copy their content. Its job is
narrower: a visitor who lands here should be able to see that a centre exists, see which BU people
belong to it, and click through to the centre's own site.

## The three centres

| Centre | Home faculty | Own site | Contact listed by BU |
|---|---|---|---|
| Rural Development Institute (RDI) | Research centre in McMaster Hall (lower level) | brandonu.ca/rdi/ | Wayne Kelly, rdi@brandonu.ca, 204-571-8513 |
| Centre for Critical Studies of Rural Mental Health (CCSRMH) | Faculty of Health Studies (set up 2019) | brandonu.ca/research-connection/faculty-department/centre-for-critical-studies-of-rural-mental-health/ | ccsrmh@brandonu.ca, 204-571-8532. Founding director Dr. Rachel Herron |
| BU CARES, Centre for Applied Research and Education in Indigenous, Rural and Remote Settings (formerly Centre for Aboriginal and Rural Education Studies) | Faculty of Education (launched 2008) | brandonu.ca/research-connection/faculty-department/bu-cares/ | Current director to confirm |

The research site (brandonu.ca/research/) has no centres section, and the facilities page does
not list any of the three. BU's Contact page lists them under "Research Institutes".

## Principle: a signpost, not a profile

A centre is a group of people and projects, not a room full of equipment. That means none of the
facility tiers fit it. A centre gets no page of its own on this site. It gets:

1. **One quiet row on the Facilities page.** It goes at the bottom, under the tier lists, with the
   heading "Research centres". Each row has three parts: the centre name, one plain line saying
   what it works on, and "Visit the centre's site ↗". There is no photo, no card, no contact
   block, no news. Three rows, done.
2. **An affiliation line on researcher profiles.** Under the job title, for example "Member,
   Centre for Critical Studies of Rural Mental Health ↗". It links out to the centre's site. This
   is where most visitors will actually meet a centre, because they arrive looking for a person.
3. **An optional "Centre" field on projects.** Some projects (an RDI study, say) belong to a
   centre. The single project page shows "Part of the Rural Development Institute ↗" in the
   details list. The Projects page gets no centre filter; the department filter is enough.
4. **Search.** Centre names and short names (RDI, CCSRMH, CARES) are searchable. A search for
   "rural mental health" returns the centre row plus its members' profiles.

## What we deliberately leave out

- Centre pages, logos, hero images, mission statements, news feeds, event lists, publication lists.
- A "Research centres" item in the top menu. The menu stays People / Equipment / Facilities / Projects.
- Centre contact details. The contact button on a profile still goes straight to the researcher.
  Anyone who wants the centre itself follows the link to its site.

## Data

One small file, `data/centres.yaml`, with one entry per centre:

```yaml
- id: rdi
  name: Rural Development Institute
  short: RDI
  faculty: ""            # leave blank if not under a faculty
  line: "[One plain sentence, agreed with the centre]"
  url: https://www.brandonu.ca/rdi/
```

People and projects point to a centre by `id`, for example `centres: [ccsrmh]`. Membership comes
from the researcher interviews: add "Are you part of a BU research centre?" to the interview guide.

## Questions to settle with each centre

1. Is the name and one-line description right? Is CARES's current name the one above?
2. Who are the members, or should membership come only from what researchers tell us?
3. Do any of them have space or equipment that outsiders can book? If yes, that item goes in the
   equipment list or facility tiers like any other, and the centre row links to it.
4. Are they happy with the light-touch approach, a single link out?

## Sources

- https://www.brandonu.ca/rdi/
- https://www.brandonu.ca/research-connection/faculty-department/centre-for-critical-studies-of-rural-mental-health/
- https://news.brandonu.ca/2019/08/30/new-brandon-university-centre-brings-together-rural-mental-health-studies/
- https://www.brandonu.ca/research-connection/faculty-department/bu-cares/
- https://www.brandonu.ca/contact/
- https://www.brandonu.ca/research/facilities-labs/ (no centres listed)
