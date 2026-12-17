# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack
WordPress with the free Kadence theme plus a child theme, run locally in Docker. Phase 2 concept: static HTML/CSS. No Kadence Pro features. All fonts and assets self-hosted. Source: the project brief.

## Users
Primary (confirmed): a woman on her phone, in private, likely on a slow mobile connection, who wants to find a clinic, a phone number or trustworthy advice without being seen or tracked. Desktop is secondary.
Other audiences exist on the live site (men's services, professionals, job seekers via "For professionals" and "Join our team") and are served after the primary visitor.

## Product Purpose
Marie Stopes Ethiopia (live site: mariestopes.org.et) is a sexual and reproductive health provider in Ethiopia. The site helps visitors find services and clinics, read help and advice, and make contact or book an appointment. This project is a local redesign proposal shown to the organization. It is not published and has no admin access to the live site.

## Positioning
Not established. [PLACEHOLDER: organization's own statement of positioning, if it wants one beyond its existing homepage copy]

## Operating Context
- Live site is WordPress, English only (language switcher lists English only; no Amharic content exists).
- Content types found: 21 pages, 13 posts, 37 services, 70 clinics, plus taxonomy archives (see inventory.csv).
- Existing header actions on desktop: Find us, Book now, Chat with us. Contact page offers Telegram, Facebook, appointment booking, and a toll-free line stated as 8044 on the live site.

## Capabilities and Constraints
- Keep: all pages, menu structure, page addresses, logo, brand colors, existing content word for word.
- Change: look and layout of every page.
- Never invent or rewrite medical information, phone numbers, addresses, statistics or testimonials. Mark gaps as `[PLACEHOLDER: what is needed]`.
- Demo runs on localhost only. Never deploy, tunnel or publish. "Design proposal" label (thin bar above the header) and `noindex` on every page.
- No analytics, tracking or third-party embeds. Forms disabled. Fonts and assets self-hosted.
- Home page under 500 KB on first load. Images WebP, lazy-loaded below the fold.
- WCAG 2.2 AA, tap targets 44px, skip link, correct `lang` for English and Amharic.
- Help, contact and clinic finding reachable in one tap from every page.
- Amharic support is a design-system requirement. No Amharic text exists to migrate; any Amharic copy is `[PLACEHOLDER: approved Amharic translation]`.
- Undecided: whether every one of the 162 URLs gets a screenshot (48 sampled so far).

## Brand Commitments
- Logo: `assets/brand/MSI_Logo_2020_RGB_Ethiopia.png` (cyan `#0098e0` mark with grey wordmark).
- Brand colors from the live theme: dark blue `#283573`, cyan `#009DE0`, magenta `#BF006A`, green `#2D8640`, plus tints (see audit.md).
- Existing photos stay in the concept (owner's decision). They remain flagged in audit.md section 10 for the organization to review.

## Evidence on Hand
- Live site content, scraped read-only: `research/raw/`, `research/metrics/`, `screenshots/before/`.
- Existing testimonial (Dire Dawa, child circumcision) is on the live homepage and is kept word for word.
- Absent and not to be fabricated: any additional testimonials, statistics, clinic phone numbers or addresses not already on the live pages.

## Product Principles
1. Privacy first: no tracking, no third-party requests, nothing on screen that reveals why someone is visiting.
2. The next step is always one tap away: find a clinic, contact, or get help.
3. Light and fast on slow connections.
4. Calm and respectful: plain words, no pressure, nothing clinical or alarming in the interface.
5. Existing content is authoritative; the design never changes what the organization said.

## Accessibility & Inclusion
WCAG 2.2 AA. Keyboard operable, visible focus, skip link, 44px touch targets. English and Amharic with correct `lang` attributes. Slow-connection and small-screen users are the default case.
