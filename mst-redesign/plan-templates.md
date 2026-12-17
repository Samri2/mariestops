# Template plan

Written for: the project owner, to approve before any WordPress work. Every one of the 162 URLs in `inventory.csv` is assigned a template in `plan-templates.csv` (one row per URL). Pages keep their live addresses, menu positions and text.

## The seven templates

| Template | Purpose | Main blocks (block patterns in the child theme) |
|---|---|---|
| Header | Every page | "Design proposal" bar, logo, primary nav (About, Services, Help & Advice, Contact us) with the live sub-menus, Call us 8044 and Find a clinic, mobile Menu, tilet band |
| Footer | Every page | Tilet edge, About / Services / Useful Links lists, social links, copyright and Privacy policy, mobile help bar |
| Home | `/` | Hero with two actions, statement, service rows, Visit us, testimonial, "Here for you, since 1990", About us, three latest articles (see `concept/index.html`) |
| Help and advice | `/help-advice/`, categories, tags | Page title, intro, article teaser list, category and tag links |
| Services | `/services/`, 37 service pages, service-group archives | Title, intro, service rows or detail text, related services, Find a clinic action |
| Article | 13 posts | Title, date, readable single column, related articles, Find a clinic and Contact actions |
| Contact | Contact us, Get in touch, Book an appointment | Contact options as cards (Telegram, Facebook, Book an appointment), "Call us on 8044", disabled form pattern |

## Assignment (162 URLs)

| Template | Pages | Fit |
|---|---|---|
| Home | 1 (`/`) | Exact |
| Help and advice | 12: `/help-advice/`, 4 categories, 7 tags | Exact |
| Article | 13 posts | Exact |
| Contact | 3: `/contact-us/`, `/get-in-touch/`, `/book-an-appointment/` | Exact |
| Services | 38: `/services/` and 37 service pages | Exact |
| Services | 8 service-group archives (`/help-advice/service-groups/...`) | Closest. They live under help-advice but list services. |
| Services | 73: `/find-us/`, 70 clinic pages (`/find-us/service-delivery-locations/...`), 2 clinic-type archives | **Fits none.** Closest is Services, extended with a clinic block pattern (name, description, services available, Book appointment and Plan your visit actions). |
| Article | 14 content pages: 8 under `/about/`, `/arada-premium-specialty-center/`, `/flame-condom/`, `/for-professionals/`, `/join-our-team/`, `/privacy-policy/`, `/page-not-found/` | **Fit none exactly.** Closest is Article, as a plain content page without date or related articles. |

Decision for you: I recommend the two "closest" groups above, rather than adding an eighth and ninth template. Say if you want a dedicated Clinic template and a Content page template instead.

## Clinic finder (the largest gap)

The live finder (`/find-us/`) combines a service filter, a location search, a "Near me" button, a list of 70 clinics and a Google map. The demo cannot include Google Maps (third-party, tracks visitors). Proposal: keep the service filter, search and list as plain HTML, drop the map, and mark `[PLACEHOLDER: clinic locations map, self-hosted or removed, owner to decide]`. "Near me" needs the device location, so it stays off in the demo and is marked `[PLACEHOLDER: Near me behavior]`.

## Content found on the live site that I will not copy

- Hidden menu panels contain template text from another site: "Submenu 1" to "Submenu 6", "We specialise in treatment, advice & support for people considering abortion.", and the number "+93 (0) 70 770 0400". I could not confirm this belongs to Marie Stopes Ethiopia, so it is left out and flagged for the organization.
- The top bar's "Call us" link has an empty phone number (`tel:`). The demo uses the number the site shows elsewhere, 8044.
- Menu links to `/help-and-advice` and to `/help-advice` both appear. The inventory address `/help-advice/` is used.

## Placeholders so far

1. `[PLACEHOLDER: approved Amharic translation]` for any Amharic page (the live site is English only).
2. `[PLACEHOLDER: maternity services image]` (live image is served from the Tanzania site).
3. `[PLACEHOLDER: which testimonials to show and in what order]`. All six are kept word for word in `research/testimonials.md`.
4. `[PLACEHOLDER: clinic locations map]` and `[PLACEHOLDER: Near me behavior]`.

## Build order (Phase 3, after approval)

Header and footer, then Home, then Services (with the clinic pattern), Article, Help and advice, Contact. Then apply to every page and import content with the WP-CLI script.
