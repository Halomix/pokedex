# Brand: BU Visual Standards for the web

Source: *Brandon University Visual Standards Guide, v1.0 (2014)*. This file turns that print
guide into web rules for this site. The guide itself isn't stored in the repo. Per the guide,
all external communications are vetted by the BU Communications Office.

## Colours

| Token | Name in guide | Hex | Use on the web |
|---|---|---|---|
| `--bu-navy` | BU Navy Blue (primary, PMS 540 C) | `#003057` | Headings, hero and footer backgrounds, primary buttons |
| `--bu-gold` | BU Gold (primary, PMS 124 C) | `#EAAA00` | Accents: rules, bars, CTA fills, Legendary tier. **Never as text on white** |
| `--bu-light-gold` | BU Light Gold | `#FDBF42` | Small labels and links **on navy only** |
| `--bu-dark-gold` | BU Dark Gold | `#D9A028` | Photo colour effect (80% overlay) |
| `--bu-light-blue` | BU Light Blue | `#005283` | Links on white, Rare tier, chevron |
| `--bu-dark-blue` | BU Dark Blue | `#11426E` | Secondary dark surfaces, chevron |
| `--white` | White | `#FFFFFF` | Page background |
| `--bu-light-grey` | Light grey | `#ECECEC` | Cards and areas that need separating from white |
| `--bu-dark-grey` | Dark grey | `#404040` | Body text |

**Accessibility adjustments (WCAG AA), where the print guide doesn't work on screens:**
- BU Gold on white is about 2:1, so gold **titles** (shown in the guide) are replaced with navy
  titles. The guide also allows navy titles (p. 31).
- White text on BU Gold is also about 2:1, so text on gold is **navy** (≈ 6.8:1).
- Light Gold text is used only on navy (≈ 8:1).

Complementary colours (guide p. 24) must be midtones with moderate saturation. Avoid neon
colours and the colours of other regional institutions (U of Manitoba, U of Winnipeg,
Red River College, Assiniboine CC, U of Saskatchewan, U of Regina, UCN).

## Typography

| Role | Guide typeface | Web stack | Notes |
|---|---|---|---|
| Headlines, labels, UI | **Brandon Text** (fallback Calibri) | `'Brandon Text', Figtree, Calibri, sans-serif` | Brandon Text is a paid font. Ask Comms for a web licence (e.g. via Adobe Fonts). Until then Figtree (Google Fonts) is the closest free match |
| Body copy | **Crimson Text** (fallback Georgia) | `'Crimson Text', Georgia, serif` | Free on Google Fonts |

Scale (adapted from the guide's print sizes):

| Style | Guide | Web |
|---|---|---|
| Extra large title | Brandon Text Light 60pt, tracking −5 | 60px, weight 300, `letter-spacing: -0.005em` |
| Large title | Light 47pt | 38–48px, weight 300 |
| Medium title | Regular 30pt | 30px, weight 400 |
| Small title | Regular 18pt | 22px, weight 400 |
| Subtitle | Regular 14pt, UPPERCASE, tracking +75 | 12–14px, uppercase, `letter-spacing: 0.075em` |
| Lead body | Crimson Text 18pt | 22–25px |
| Body | Crimson Text 11pt | 17–19px, line-height 1.5–1.6 |
| Pull quote | Brandon Text Regular 18pt + gold bar | 24px, 6px BU Gold left bar |

**Text tones (guide p. 29):** *Friendly* is lowercase ("work with Jordan.") for welcoming
moments. *Refined* is UPPERCASE and tracked for labels and buttons. *Basic* is sentence case
for content. Never use italic Brandon for the Refined style, and never squeeze or over-space
letters.

## Graphic elements

- **Chevron**: the primary graphic. It sits at the **bottom left** and is never rotated or placed
  on the right. On the site it's in the footer. Colours: outer left Light Gold / right Gold,
  inner left Light Blue / right Navy.
- **Triangle bullets**: small gold ▶ for lists (e.g. "Available for").
- **Rectangle highlight**: an outlined box with Subtitle-style text for details or a call to
  action (used for buttons).
- **Zigzag pattern**: an accent only, used sparingly.

## Photography

People first, then campus and prairie landscapes. Natural and authentic. No filters, sepia,
heavy saturation or light effects. Colour correction is fine. Where text must sit on a photo,
use the **Dark Gold** or **Dark Blue** colour effect: a black-and-white photo multiplied over
the colour, with an 80% colour layer on top.

## Logo

Use only official files from BU Communications. Never redraw, recolour, stretch or place the
logo on patterns, busy photos or off-palette colours.

The official files are in [`brand/`](../../brand/README.md). That README says which version goes
on which background. For this site, the default is the **Brandon University │ Research** white
logo on the navy header and footer.
