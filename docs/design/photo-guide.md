# Facility photo guide

Stage D3 of the [facility design plan](facility-design-plan.md). Take this on every visit. It
lists the photos a facility page can use, in the shapes the page shows them, and what never goes
in a photo. Settled Dec 16, 2026.

## The one rule

**Show the space in use, with people working in it.** An empty room tells a visitor nothing.
Someone at the instrument, a class at the benches or a performer on stage shows what the space
is for. This follows BU's brand: people first, natural and real, no filters, sepia or heavy
saturation ([brand guidelines](brand-guidelines.md#photography)).

## Shot list

Shoot everything in landscape unless it says otherwise. Shapes are width:height. The page crops
to them, so leave a little room around the subject.

| # | Shot | Shape | Where it shows | Need |
|---|---|---|---|---|
| 1 | **The space in use**: people doing the main work, the room readable behind them | 4:3 | Top of the page and the Facilities card | Must have |
| 2 | **Each activity**: one photo for each item under "What happens here" (each setup, step or use) | 3:2 | What happens here | If the space does several things |
| 3 | **The key instrument**: close, with a hand or a face in the frame | 4:3 | Featured block | If one item stands out |
| 4 | **Other notable equipment**: one item per photo, plain background, nothing else in focus | 4:3 | Equipment cards (D4) | 2 to 4 items |
| 5 | **The contact person**: head and shoulders, face in the centre, at work in the space | Square | People (cropped to a circle) and Contact | Must have |
| 6 | **The team**: everyone who agrees, outside or in the lab | Any landscape | Group photo | Optional |
| 7 | **Made here**: results, events, performances, work in progress | 3:2 | Gallery (3 photos) | Optional |
| 8 | **A wide shot of the whole room**, tidy, lights on | 4:3 | Back-up for shot 1, and the record of the visit | Must have |
| 9 | **Sign or plaque**: a funder's plaque, the door sign, an opening | 4:3 | Support block | Only if there is one |

## By type of space

What shot 1 should show, and the extra photo that matters most for each type.

| Type | Shot 1, the space in use | Most useful extra |
|---|---|---|
| Core facility | Someone running the main instrument, the screen showing a result | The instrument on its own (shot 3) |
| Research lab | Researchers at the bench, mid-task | The team (shot 6) |
| Teaching lab | Students working at benches, an instructor nearby | The room set up for a class |
| Simulation suite | A scenario running: students around the simulator, the instructor watching | The control or debrief room |
| Studio | A session being made: people in front of and behind the camera or desk | Each setup (shot 2) |
| Performance space | A performance or rehearsal from the audience side, the stage lit | The empty hall, from the back |
| Observatory | The telescope with someone at it, the dome or sky in view | A public viewing night |
| Collection | Someone examining an object or a drawer of specimens | Single objects (shot 4) |
| Field station | Fieldwork in the landscape, people in the frame | The station or base itself |

## Never in a photo

Check the frame before you shoot, and check each photo again before it is filed.

- **Serial numbers, asset tags and inventory stickers.** Turn the item or crop them out.
- **Room numbers**, unless the contact has said yes on the visit sheet.
- **Screens and whiteboards with unpublished results**, passwords, names or personal data.
- **Patient or participant information**, real or not. In the simulation suite, check charts and
  monitors: use only made-up scenario data.
- **Anyone who has not agreed.** Ask before photographing anyone, and each person signs the photo
  permission form (ask BU Communications for its current one). Faces that can be recognised need a form.
- **Hazards shown as normal**: missing goggles, gloves or lab coats where the lab requires them.

## Asking people

Say, in your own words: "This is for the facility's page on the BU research site. Would you mind
being in it? You can say no, and you can ask us to take it down later." People who say no step
out of the frame, or are not recognisable in it. Note on the visit sheet how many forms were
signed.

## Filing photos

- Keep the original at full size, at least 2400 px on the long side. Colour correction is fine;
  nothing else.
- Name each file `<facility-id>-<what>.jpg`, for example `micro-analytical-facility-sem.jpg`.
  The facility id is the one in `content/facilities.csv`.
- For each photo, note who is in it, that their form is signed, and a one-line description. The
  description becomes the photo's alt text.
- Originals and permission forms stay with the team, not in git. Only the photos chosen for the
  site, resized, go into `site/public/img/`.

## Until the photos arrive

The site already handles a facility with no photos, so a page can go live before its visit:

- **Facilities card**: a navy box with the BU chevron at bottom left. Which photo we want is in
  `photo_note` in `content/facilities.csv`, for the shot list only; it is not shown.
- **Top of the page**: no photo box. The text takes the full width.
- **What happens here**: if some items have photos and some do not, the others show a "Photo to
  come" box on desktop. On phones the box is hidden.
- **Every other photo** (featured, people, group, gallery, support, contact) is left off until
  it exists. The text around it still shows.
