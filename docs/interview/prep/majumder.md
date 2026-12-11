# Visit prep: Dr. Mousumi Majumder and her lab

For the visit to Dr. Majumder's Breast Cancer Cell & Molecular Research Laboratory (Brodie Science Centre). About 45 minutes, plus a photo walk-through if she agrees.

Her draft profile and lab page are already built from public BU sources. The goal of this visit is to **check what we have, fill the gaps, and get permissions**, not to start from scratch.

## Before you go

- Print her two draft pages (profile and lab) and both flyers from `docs/flyers/`. She marks them up as you talk.
- Bring the [researcher interview sheet](../researcher-interview-printable.pdf) and [facility interview sheet](../facility-interview-printable.pdf) as backup.
- Ask the BU photographer for the original of the October 2026 renewal portrait. The web copy is too small.
- Ask about a photographer for the lab walk-through, or bring a camera.

## 1. Opener (5 min)

Show her the draft pages. Say: *"Everything here comes from BU News and your lab site. Tell us what is wrong, out of date, or that you'd rather not show."*

## 2. Quick confirms (10 min): read out, she says yes or corrects

| We currently say | Where it shows |
|---|---|
| Professor, Department of Biology; joined BU in 2016 | Profile: At a glance, Career |
| Tier 2 Canada Research Chair in Genotoxicology, renewed June 2026 to May 2031 | Profile: hero, funders, Career |
| First Chair term announced December 2020 (which agency funded it?) | Profile: Milestones, Career |
| PhD in Cancer Genetics and Epidemiology, in India (which institution, which year?) | Profile: Career |
| Postdoc at Western University from 2009 with Dr. Peeyush Lala (end year?) | Profile: Career |
| About 300 of about 3,000 samples analysed (as of Nov 2025). What is the number today? | Profile: research section |
| Lab opened October 2023, 1,000 sq ft, up to 20 researchers and students | Lab page |
| Email majumderm@brandonu.ca as the public contact | Both pages, flyers |
| Two different phone numbers appear online. Which is right, and does she want one shown at all? | Not shown yet |
| Location wording "Brodie Science Centre" (no room number) | Lab page |

## 3. What we need from her (20 min), in priority order

1. **What can outsiders actually use?** Which of these does she offer, and which not: RNA or microRNA work for partners, blood-plasma biomarker testing, cell-culture assays, bioinformatics analysis, shared equipment, contract research, student projects for companies or community groups.
2. **How to get in touch:** email, a lab inbox, or through Research Services? Typical reply time? Who handles media requests?
3. **Media:** is she happy to do media? Which: TV, radio, print/online? *(Fills the `media_formats` column.)*
4. **Equipment, in plain words:** main instruments by type (no serial numbers or models needed). Which came from the CFI grant? *(Fills the lab page's Equipment section.)*
5. **Access and costs:** who can use the lab, rough costs for BU, other universities and industry (or "ask for a quote"), how to book. *(Fills the new access and rate columns.)*
6. **The blood test, in her words:** where it is now, what a clinic or company would need to do to join the validation work. Any patents?
7. **Partners she wants more of:** clinical sites, biobanks, industry, other labs, funders.
8. **Her voice:** one sentence on "why breast cancer, why Brandon", and what she'd tell a student thinking about joining.
9. **Listing:** she is hidden in BU's Research Experts directory. Is she happy to be listed publicly, and for media and collaboration?
10. **Links:** ORCID, LinkedIn, ResearchGate, lab Instagram, if any.

If time is short, do 1 to 5 and send the rest by email.

## 4. Self-reported items to verify (5 min)

These are on her own site but not confirmed elsewhere, so they are **not** on our pages yet:

- YWCA Westman Women of Distinction: winner or nominee (2025)?
- 2020 Senate Research Excellence award
- The unnamed Vancouver foundation grant: can we name it?
- Waves of Hope campaign goal: which figure is current?
- Total trainees supervised, and student-led papers she'd like counted

## 5. Permissions (must have before the pages are promoted)

- [ ] Photo credit and release for the 5 photos we use (portrait, lab-coat photo, ribbon cutting, plaque, group photo)
- [ ] Everyone in the group photo agreed to be shown
- [ ] OK to name her lab manager on the lab page
- [ ] Student stories: which, and who has consented
- [ ] OK to list her in the People directory

## 6. Photo walk-through (if she agrees)

- New portrait at the bench (high resolution)
- Wide shot of the lab
- A trainee working: cell culture hood, imaging, a western blot
- Main instruments in use
- The entrance, the plaque wall, the Waves of Hope plaque
- Team group shot
- Avoid: room numbers, door signs, screens with data, sample labels, anyone who hasn't agreed

## After the visit

Her pages are now built by the Astro site in `site/` ([site README](../../../site/README.md)). Each answer goes in one of these places; then open a pull request, and the build checks the data.

| Answer | Edit | Notes |
|---|---|---|
| Email, website, ORCID, LinkedIn, ResearchGate, Instagram, `media_formats`, keywords, "available for", People listing | `content/records.csv`, row `mousumi-majumder` | Directory card and profile side panel. Flyers refill with `node pipeline/records.js`. |
| Who can use the lab, rates, how to book | `content/records.csv`, row `breast-cancer-lab`, columns `access_who`, `rate_internal`, `rate_academic`, `rate_industry`, `booking` | Fills "Access and costs" on the lab page. Leave empty if she says "ask for a quote". |
| Lab summary on the Facilities page | `content/facilities.csv`, row `breast-cancer-lab` | |
| Equipment (by type, no serials or models needed) | Lab page Equipment section; showcase items in `content/equipment.csv` with `facility` = `breast-cancer-lab` | The build rejects serial numbers, asset tags and costs. |
| Career, PhD, postdoc, first Chair term, milestones, awards, publications, partners, news | `content/pages/mousumi-majumder.yaml` (`career`, `milestones`, `publications`, `partners`, `news`) | Leave out `years` for a post whose year is not published: the page shows "Year omitted". |
| What the lab does, its steps, team, research under way, services | `content/pages/breast-cancer-lab.yaml` | |
| Samples analysed (now "about 300 of about 3,000"), lab size, team size, opening date, Chair renewal to 2031 | **Both** `content/pages/mousumi-majumder.yaml` and `content/pages/breast-cancer-lab.yaml` | Written on both pages: search both files and change every copy. The progress bar's `percent` too. |
| Answered "Awaiting confirmation" items | `awaiting` in the same two files | Delete the line. |
| New photos | Add to `site/public/img/`, then point the page or the `photo` column at the file name | Only photos with a release (section 5). |
