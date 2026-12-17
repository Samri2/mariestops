# Design system: Marie Stopes Ethiopia (design proposal)

Written for: the organization reviewing this proposal, and the developer who builds the Kadence child theme. Live specimen: `design-system/index.html`. Tokens: `design-system/tokens.css`. Contrast numbers are computed, not estimated.

## World

The netela: white handwoven cotton with a woven tilet border. The page is a calm cloth with one ornament, the tilet band. It replaces the live site's mix of serif headings, three pastel cards and heavy full-bleed photos. Logo and brand colors are kept.

## Color

Sampled from the logo (cyan `#0098e0`) and the live theme's presets. Nothing here is invented outside that palette except two derived values, marked.

| Token | Hex | Role | Contrast |
|---|---|---|---|
| ground | `#FAFCFE` | Page (cotton white tinted toward brand blue) | |
| wash | `#EBF3FB` | Pale panels (live "background-blue") | |
| wash-2 | `#D6E7F7` | Dividers, footer links (live "brand-light-blue") | |
| ink | `#1A1A1A` | Body text | 16.92 on ground |
| ink-2 | `#4A4A4A` | Secondary text | 8.62 on ground |
| blue | `#283573` | Headings, buttons, links on light | 11.06 on ground, 11.37 with white text |
| blue-deep | `#1D2757` | Footer ground, button hover | 14.19 with white text |
| cyan | `#009DE0` | Thread and fills only | 2.96 on ground: never text |
| cyan-text | `#00679A` | Inline links (derived from cyan) | 5.99 on ground |
| magenta | `#BF006A` | Thread, small accents | 5.96 on ground |
| field-border | `#595959` | Form control border | 6.81 (needs 3:1) |
| error | `#a12121` | Errors (live "dark-red") | 7.41 on ground |

Rules: white text on cyan fails (3.04) and is not used. Ink on cyan passes (5.72). The live site's orange `#EA633F` (3.30), grey `#868585` (3.68) and light blue `#459BDA` (3.02) fail as text and are dropped from the text palette. Green `#2D8640` passes on white only narrowly (4.57), so it is left out.

## Type

- Latin: Atkinson Hyperlegible Next 400, 600, 700 (OFL, 37 KB for three weights, self-hosted). Chosen for legibility, with one family for headings and body.
- Amharic: Noto Sans Ethiopic 400 and 700 (OFL, Ethiopic block only, 75 KB each). Declared with `unicode-range`, so it downloads only on pages that contain Amharic. Amharic gets line height 1.8, Latin 1.6.
- Scale (fluid, mobile first): 14, 18 (body), 21, 24 to 30, 28 to 40, 32 to 52px. Nothing under 14px. Sentence case everywhere; the live site's letter-spaced capitals are dropped. Headings use `text-wrap: balance`. Measure 66 characters.
- Known trade-off: Atkinson draws a slashed zero by design (visible in "1990", "2020", "20 clinics"). It is a legibility feature and cannot be switched off. If the organization dislikes it, the fallback is Noto Sans (Latin) paired with Noto Sans Ethiopic.
- `lang="am"` is set on any Amharic element. `lang="en"` on the root.

## Space

4px base: 4, 8, 12, 16, 24, 32, 48, 64, 96. Sections use 48px on mobile and 64px on desktop. Minimum tap target 48px (the brief asks for 44).

## Components

- **Button:** 48px high, 6px radius, 2px border, 600 weight, sentence case. Variants: primary (blue fill), outline, quiet, light (on dark). Disabled is 55% opacity with no pointer events.
- **Help bar (mobile):** fixed to the bottom, three actions: Find a clinic, Call us 8044, Contact us. Desktop shows the same two main actions in a sticky header.
- **Service row:** a full-width link with a 72px thumbnail, the label and an arrow. It replaces the live site's photo tiles with overlaid labels.
- **Card:** pale panel with a tilet top edge, for contact options and clinic summaries. No nesting, no colored side borders.
- **Article teaser:** image, date, title, excerpt and a Read more link, with no box.
- **Form field:** label above, 48px high, 2px `field-border`, hint below, error text under the field in `error` with the problem and the fix. Focus is a 3px blue outline. Submission is disabled in the demo.
- **Tilet band:** a 24×12px SVG repeat: magenta outer threads, blue hairlines and cyan diamonds. Used under the header, between regions, on the quote and above the footer. Decorative only (`aria-hidden`).

## Focus, motion and states

- Focus: 3px blue outline, 3px offset, white on dark grounds. The skip link is the first tab stop.
- Motion: one moment. The tilet band under the header weaves in once, left to right, in 0.9 seconds with an exponential ease-out. It shows fully if animation is off or reduced.
- Browser surfaces are themed: selection color, caret, `accent-color`, scrollbar color.

## Placeholders

`[PLACEHOLDER: approved Amharic translation]`, `[PLACEHOLDER: maternity services image]`, `[PLACEHOLDER: which testimonials to show and in what order]`.
