---
version: 1
slug: "concept-index-html"
primary_target: "concept/index.html"
related_targets: []
---

# Surface brief: homepage concept (Persuade; Marie Stopes Ethiopia)

Scope: static homepage concept, mobile first (375px) then 1440px. Visitor: a woman on her phone, in private, on a slow connection. Job: find a clinic, a phone number, or trustworthy advice without being tracked. Action: Find a clinic, Call 8044, Contact us. Constraints: all copy verbatim from the live homepage, under 500 KB, no third-party requests, "Design proposal" bar, noindex. Existing photos stay (owner's decision).

## Direction contract

THESIS: The homepage is a clean white cloth with one woven border, not a card grid. It refuses the NGO default (hero photo with overlaid headline, icon-card grid, stat strip, carousel) and the clinic default (cold clinical blue-and-white). Everything is quiet and one tap from help.

OWN-WORLD: The Ethiopian netela, handwoven white cotton edged with a tilet band. Ground is blue-tinted cotton white (not cream), ink is brand dark blue. The tilet band is the only ornament: three threads in brand magenta, cyan and dark blue with a small diamond repeat, used at the header edge, between regions and above the footer. Cyan is fill and thread only, never text on white. Type is Atkinson Hyperlegible Next with Noto Sans Ethiopic, sentence case, no tracked capitals. Radius is small (6px), flat surfaces, shadows only on the sticky action bar.

STORY: She understands within one screen that this is a trusted, long-established provider and that she can reach it privately. She believes it because nothing tracks her, the words are plain and the next step is always visible. She taps Find a clinic or Call 8044.

FIRST VIEWPORT (375x812): proposal bar, then logo and Menu. Under the tilet band the headline "Providing Trusted Women’s Health Services Through Every Stage of Life" at about 32px, the line "Partnering with Women and Families Through Every Reproductive Journey", and two buttons, Find a clinic (filled dark blue) and Call 8044 (outlined), both 48px tall. The hero photo sits below, 4:3, with a tilet band along its lower edge. A sticky bottom bar keeps Find a clinic, Call 8044 and Contact us on screen at every scroll position.

FORM: The netela with tilet border, position 4 of my ranked list of seven (1 hand-painted market signboard, 2 coffee ceremony tray, 3 Ge’ez manuscript page, 4 netela with tilet border, 5 painted compound gate door, 6 highland sky and terraces, 7 light-rail station wayfinding). seed:25c0a5a12971fa5d

SIGNATURE: The tilet band weaves in left to right once under the header on first load (about 700ms, exponential ease-out, a clip-path reveal that starts fully visible without script), and is static afterwards. Reduced motion shows it already woven.

Unresolved: the quick-exit button is recommended, not designed (new interface text needs owner approval). Photo choices stay flagged in audit.md section 10.
