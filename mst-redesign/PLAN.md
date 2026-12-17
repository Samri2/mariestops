# Marie Stopes Ethiopia redesign: phased checklist

Source brief: `../message.txt`. Local demo only, shown to the organization as a proposal. Nothing is built yet. Tick boxes only after the command or file exists.

## Standing rules (apply in every phase)

- [ ] Keep all existing text word for word. Never invent or rewrite medical text, phone numbers, addresses, statistics or testimonials. Mark gaps as `[PLACEHOLDER: what is needed]`.
- [ ] Live site: read-only GET, gentle rate (one request about every 1 to 2 seconds), no logins, no forms, no admin or private endpoints.
- [ ] Localhost only. Never deploy, tunnel or publish.
- [ ] "Design proposal" label and `noindex` on every page.
- [ ] No analytics, tracking or third-party embeds. Forms disabled. Fonts and assets self-hosted.
- [ ] Free software only: Kadence free theme plus a child theme. No Kadence Pro features.
- [ ] Every file lives under `./mst-redesign/`. Nothing outside it changes.
- [ ] Ask before deleting anything not created by me. If a step fails 3 times, stop and explain.
- [ ] Report at the end of each phase using only commands actually run.

Folder layout: `inventory.csv`, `screenshots/before/`, `screenshots/after/`, `audit.md`, `design-system/`, `concept/`, `plan-templates.md`, `docker-compose.yml`, `wp-content/themes/mst-child/`, `scripts/`, `changes.md`, `README.md`.

---

## Phase 0: Setup (before research)

- [x] Run `impeccable init` for PRODUCT.md (none exists yet). The brief answers most of it; ask the user only for what it does not say (audience tone, any must-keep imagery).
- [ ] Map `mst-redesign/` with graphify and keep `graphify-out/` out of git.
- [x] Install Playwright and Chromium, and WP-CLI via Docker later. All inside `mst-redesign/`.
- [ ] Note the stray `@` after `<design_requirements>` in message.txt. Treated as a typo.

## Phase 1: Research

### 1.1 Inventory
- [x] Fetch `/sitemap_index.xml` (or `/wp-sitemap.xml`) and every child sitemap.
- [x] Fetch `/wp-json/wp/v2/pages`, `posts`, `categories`, `tags`, `media`, `menus` (public ones only), with `per_page=100` and pagination.
- [x] Scrape the visible menus from the homepage HTML: header, footer, mobile.
- [x] Merge into `inventory.csv`: URL, title, type, parent, menu position, language (en or am), source (sitemap, REST, menu), HTTP status.
- [x] Cross-check the three sources. List pages found in one source and missing in another.

### 1.2 Gate: blocked or incomplete?
- [x] If the site blocks me, rate-limits, or the REST API hides content: STOP. List exactly what is missing and ask for screenshots or text. No guessing.

### 1.3 Screenshots (before)
- [x] Playwright full-page at 1440px and 375px, every page, saved to `screenshots/before/<slug>-1440.png` and `-375.png`.
- [x] More than 30 posts: capture a representative sample (one per category, newest and oldest) and record which ones in `inventory.csv`.
- [ ] Block third-party requests during capture. Record which ones the live site makes (this feeds the privacy finding).

### 1.4 Audit (`audit.md`), via impeccable `audit` and `critique`
Each finding cites a screenshot filename or a measurement.
- [ ] Navigation: depth, labels, help/contact/clinic reachability from each page.
- [ ] Hierarchy and readability: heading order, line length, font sizes.
- [ ] Contrast: measured ratios for text, buttons and links, using the live CSS.
- [ ] Mobile layout at 375px: overflow, tap target sizes (44px), sticky elements.
- [ ] Keyboard: tab order, focus visibility, skip link, menus, with a recorded Playwright run.
- [ ] Page weight: home page bytes, request count, image formats, fonts (measured).
- [ ] Imagery: flag any identifiable people or photos that could reveal why someone visits. Flag for the user, do not decide.
- [ ] Visitor privacy: trackers, cookies, third-party embeds and fonts found.
- [ ] Language: `lang` attributes, Amharic rendering.
- [ ] Impeccable `critique`: heuristic score and a prioritized fix list.

**Report and continue to Phase 2.**

---

## Phase 2: Proposal

- [x] `design-system/`: colors sampled from the logo and current CSS with contrast ratios (AA 4.5:1 for text); type scale; Latin font and Noto Sans Ethiopic (subset, WOFF2, self-hosted); spacing scale; buttons, cards, form fields (with focus and disabled states).
- [x] Impeccable `new-work` direction: pick the visual world (calm, respectful, warm), write DESIGN.md. Brand colors and logo stay.
- [x] `plan-templates.md`: every row of `inventory.csv` mapped to a template (header, footer, home, help and advice, services, article, contact). Mark any page that fits none, and name the closest.
- [x] Static homepage concept in `concept/`: mobile first, under 500 KB, WebP, lazy-loaded below the fold, skip link, "Design proposal" label, persistent help / contact / find-a-clinic access, all existing text verbatim, placeholders where needed.
- [x] Screenshot the concept at 1440px and 375px, and measure weight and contrast.
- [ ] Run impeccable `critique` on the concept and fix before showing it.

### STOP. Wait for the user's written approval. Do not set up WordPress before then.

---

## Phase 3: Build (only after approval)

### 3.1 Environment
- [ ] `docker-compose.yml`: WordPress, database, WP-CLI, bound to `127.0.0.1` only.
- [ ] Install Kadence (free) and create the child theme `mst-child`.
- [ ] Set permalink structure to match the live site. Add noindex, the "Design proposal" label, and remove any tracking.

### 3.2 Import
- [ ] Repeatable WP-CLI script in `scripts/`: pages, posts, media, menus. Match slugs, parents and menu structure.
- [ ] Download media once, convert to WebP, self-host.

### 3.3 Templates (child theme files and block patterns)
- [ ] header, footer, home, help and advice, services, article, contact.
- [ ] Apply to all pages. Disable form submission.
- [ ] Self-hosted fonts, with `lang` attributes for Amharic.

### 3.4 Verification
- [ ] Script: every path in `inventory.csv` returns 200 on localhost.
- [ ] Menu comparison and a text diff against the live content: no lost or altered content.
- [ ] Keyboard test, contrast check, page weight and Lighthouse mobile. Report real results, including failures.
- [ ] `screenshots/after/` page for page against `screenshots/before/`.
- [ ] `changes.md`: before and after side by side, one or two sentences each, plus a list of every placeholder.
- [ ] `README.md`: commands to start, rebuild and stop.

**Final report.**

---

## Open items for the user
1. Does the "Design proposal" label go in the header, or as a fixed corner tag?
2. Should I run the Phase 0 PRODUCT.md interview now, or infer it from the brief?
