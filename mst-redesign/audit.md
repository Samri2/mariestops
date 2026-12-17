# Audit: mariestopes.org.et

Written for: the project owner, before the design proposal. Evidence is in `screenshots/before/<page path>/{1440,375}.png`, `research/metrics/*.json` (one file per page and width), `research/a11y-live.json`, and `inventory.csv`.

## Scope and method

- **Inventory:** 162 URLs: 21 pages, 13 posts, 37 services, 70 clinics, 21 taxonomy archives. The sitemap and the public REST API agree, except 4 taxonomy URLs that only the REST API lists.
- **Screenshotted:** 48 pages at 1440px and 375px (96 images). That is every page, every post, and a sample of services (8 of 37), clinics (2 of 70) and archives (4 of 21). All 96 loads returned 200. Two pages timed out once and succeeded on one retry.
- **Requests:** read-only GET, about one every 2 to 2.5 seconds, no logins, forms or admin endpoints.
- **Language:** all 96 captures declare `lang="en-US"`. The language switcher lists English only, so there is no Amharic content to preserve.
- **Byte counts** come from response `content-length`. Some responses lack it, so totals are minimums.
- **Not yet run:** Lighthouse, screen-reader testing, and contrast of text that sits on photos. The contrast scan below skips text on images.

## Findings, most serious first

### 1. Visitor privacy: tracking loads before anyone consents (high)
- Google Analytics, Tag Manager, DoubleClick and Cookie-Script requests fired on all 96 page loads. The test browser had not clicked the cookie banner (`research/metrics/*.json`, field `reqs`).
- Google Maps loads on 24 pages, YouTube on 2, Google Fonts on 4, and an Elfsight widget on 2.
- For a sexual and reproductive health service, the pages a person reads reveal why they are visiting. Sending those page views to advertising networks is a real risk.
- The banner is on every page (`home/1440.png`, `contact-us/375.png`). It has Accept and Decline with equal weight, which is good, but the requests above are made anyway.

### 2. Page weight is far above a slow-connection budget (high)
- **Homepage:** 5.8 MB from the site's own host, 5.4 MB of it images (`research/metrics/home-375.json`). The target is under 500 KB.
- **Largest items on the homepage:** a 4.5 MB animated GIF (`Body-2.gif`), a 3.1 MB MP4, and WebP photos of 0.6 to 1.3 MB each.
- **Median page:** 0.59 MB from the own host at 375px. The lightest pages are good (0.28 MB). The weight is concentrated in a few pages.
- **Heaviest pages:** `/about/our-commitment-to-you/` loads a 39.8 MB video (counted twice by the tool; the real size is one 39.8 MB file) and `/arada-premium-specialty-center/` loads 8.7 MB.
- **Fonts:** an Arial font file of 0.4 MB is loaded on every page, even though Arial is already installed on most devices.
- **Formats:** images are a mix of WebP (85), JPG (70), PNG (56) and SVG (294 requests). WebP is partly in use.

### 3. Help, contact and clinics are not one tap on mobile (high)
- Desktop has a top bar with "Find us", "Book now" and "Chat with us" (`home/1440.png`, top).
- At 375px that bar is gone. The header shows only the logo, search and the menu button (`contact-us/375.png`, `find-us/375.png`). Reaching a clinic or the contact page needs the menu or the footer.
- The contact page leads with Telegram, Facebook and appointment booking. The phone line ("Call us on 8044") sits below the three cards, after about 1,100px of scrolling at 375px.

### 4. Keyboard access has gaps (high)
Measured on `/`, `/contact-us/` and `/find-us/` at 1440px, tabbing through 25 stops each (`research/a11y-live.json`).
- A "Skip to content" link exists in the markup, but the first stops are the cookie banner's close button, "Read more", Accept and Decline. The skip link is not reached in the first 6 stops.
- On each page, 23 of 24 focused elements had no outline and no box-shadow. A different style, such as a background change, would not be caught by this test, so treat this as "very likely no visible focus ring" and confirm by eye.
- 6 to 10 of the focused elements per page were outside the visible screen at the time (hidden mega-menu items), so a keyboard user would tab into things they cannot see.
- The cookie banner buttons are `<div>` elements rather than buttons.

### 5. Heading structure is broken on several pages (medium)
From `research/metrics/*-1440.json` field `h1`:
- The homepage has no `<h1>` (the visible headline is not marked up as one).
- The four archive pages sampled (a clinic-type, a category, a tag, a service group) have none.
- `/arada-premium-specialty-center/` has 28 `<h1>` elements; `/flame-condom/` and one article have 2.

### 6. Touch targets are too small on mobile (medium)
- At 375px the median page has 17 interactive elements under 44×44px, out of 181 (`research/metrics`, field `small`). The homepage has 28 of 206.
- The count is of every link, button and input with a rendered box under 44px in either direction. I have not broken it down by element, so I will re-measure after the redesign rather than quote which controls fail.

### 7. Contrast: body text is fine, brand cyan is not (medium)
- The rendered-text scan found 0 failures across 81, 60 and 187 text nodes on the three test pages. This only covers text on solid backgrounds. Text on photos was skipped.
- The palette the theme defines includes colors that fail AA as text on white: cyan `#009DE0` 3.04:1, orange `#EA633F` 3.30:1, grey `#868585` 3.68:1, light blue `#459BDA` 3.02:1. Dark blue `#283573` (11.37:1), dark grey `#595959` (7.0:1) and magenta `#BF006A` (6.13:1) pass.
- The smallest text is 10px (`/find-us/`) and 12px (home, contact). That is below a comfortable reading size.

### 8. Typography and language (medium)
- Headings use Sanchez, a serif. Body text uses Arial (`research/metrics`, field `fonts`). The pairing is inconsistent: the serif heads and plain sans body feel like two different sites (`contact-us/375.png`).
- Neither font covers Amharic. Amharic text would fall back to whatever font the visitor's device has.
- Buttons use wide letter-spaced capitals ("SEND A TELEGRAM MESSAGE"), which slows reading and wraps to two lines on mobile.

### 9. Layout and hierarchy (medium)
- **Blank regions:** `home/1440.png` and `home/375.png` have large empty areas around the testimonial carousel, the "About us" block and the help articles. They are probably images or widgets that had not loaded in the capture; I have not confirmed the cause. Either way, a visitor on a slow connection would see the same gaps.
- **Loading spinner:** a spinner is visible under the testimonial in the full-page capture.
- **Cookie banner:** on desktop it covers the intro sentence under the hero (`home/1440.png`); on mobile it covers content (`find-us/375.png`).
- **Service tiles:** the seventh tile ("Services for men") sits alone in the last row.
- **Contact cards:** three pastel cards in pink, yellow and green have no clear priority between them.
- **Clinic list:** the clinic finder on mobile puts a card with a large photo (a blue door) before the map. 70 locations are shown in one long list, and the map is a Google Maps embed (`find-us/375.png`).
- **Footer:** the same links appear twice, once in a collapsed menu and again as a short list (`contact-us/375.png`).

### 10. Imagery and privacy: flagged for your decision
I have not changed or removed anything. These are the places where a photo or text may raise a concern:
- **Hero close-up:** a smiling woman's face fills the homepage hero (`home/1440.png`). It looks like stock photography, but I cannot confirm that.
- **Service tiles:** several tiles show identifiable faces: a woman holding her head with a thermometer under "Pregnancy crisis management", a woman on a bed under "Sexual reproductive health", a man under "Services for men". A photo that sits next to a sensitive service name can imply why a visitor is there.
- **Contraception tile:** shows pills, condoms and a thermometer. It is not personal, but it is explicit about the topic on a screen others may see.
- **Testimonial:** "It is my second visit for child circumcision… Dire Dawa" names a service and a town. It is existing content, so I will keep it word for word, and I flag it for your review.
- **Contact page photo:** a person at a computer with a headset, partly showing a TV screen.
- **Image alt text:** 81 images across the 48 pages have no `alt` attribute (`research/metrics`, field `imgsNoAlt`, 375px captures).

### 11. Other observations
- `robots.txt` points its sitemap at a staging hostname (`msiprod.flipside-staging.com`), and the homepage links to another staging host (`mariestopes-org-ng.msi.flipside-staging.com`). I did not request either. The organization may want to fix this.
- The site links out to a sister site, `www.mariestopes.or.tz` (Tanzania), on 2 pages.
- No page has `noindex`, as expected for the live site. The demo will add it.

### 12. Found while building the concept (all from the homepage HTML and images)
- **Alt text can read a visitor's presumed situation aloud.** Service photos carry stock-library alt text such as "Sad Multiracial Young Woman After Seeing Unexpected And Unwanted Pregnancy", with words run together by commas. A screen reader would speak this next to the "Pregnancy crisis management" link. The concept marks these photos decorative, since the link text already names the service.
- **Testimonials are six images with the text baked in** and empty `alt` text (`research/img/`, transcribed in `research/testimonials.md`). They cannot be read by a screen reader, resized, or translated, and they cost 32 to 79 KB each.
- **Original uploads are very large.** The homepage serves WebP versions, but the original JPEGs are public files of 7.9 to 12.6 MB each (for example `shutterstock_2236517677.jpg`, 12.6 MB).
- **Template text from another site is in the menu markup**: "Submenu 1" to "Submenu 6", an abortion-support line and the number "+93 (0) 70 770 0400". Hidden on screen, but present in the HTML. Flagged, not copied.
- **The top bar's "Call us" link is empty** (`tel:` with no number). The number 8044 appears elsewhere on the page.
- **Content shared with other country sites**: one service image comes from `mariestopes.or.tz`, and two menu links point at `mariestopes.org.gh` and `mariestopes.org.et` with a `www.` prefix.
- **The page asks for the visitor's location and loads maps** on the clinic finder (Google Maps on 24 pages), another route for tracking.

## What works and should be kept
- Dark blue `#283573` text on white or pale blue is strong (11.4:1 and 10.2:1).
- A clear primary action on each section ("Find a clinic", "Book appointment").
- The top bar's three actions on desktop (Find us, Book now, Chat with us) are the right idea; the redesign needs them on mobile too.
- Breadcrumbs on the clinic finder, a search box with "Near me", and a "Services available" disclosure on each clinic card.

## Critique summary (impeccable heuristics)

Scores are my judgment from the evidence above, not a measured value.

| Heuristic | Score (0 to 4) | Main reason |
|---|---|---|
| Visibility of system status | 2 | Spinner and blank regions; no loading placeholders |
| Match with the real world | 3 | Plain, warm wording |
| User control and freedom | 2 | Cookie banner covers content; mega-menu hidden items take focus |
| Consistency | 2 | Serif and Arial; three card colors; repeated footer links |
| Error prevention | 3 | Clear search and filters on the clinic finder |
| Recognition over recall | 2 | Help and contact hidden in the mobile menu |
| Flexibility and efficiency | 2 | No skip link at first focus; small touch targets |
| Aesthetic and minimal design | 2 | Large heavy images and empty areas |
| Help users recover | not tested | No forms were submitted |
| Help and documentation | 3 | Help and advice section exists |

## Priorities for the redesign
1. Remove tracking and third-party embeds, and replace the map with a self-hosted list and link.
2. Cut page weight: one light hero, WebP, lazy loading, no GIF or autoplay video.
3. Put Find a clinic, Contact and Help in a persistent bar on every page and every width.
4. Fix keyboard order (skip link first), add visible focus, correct headings, and enlarge touch targets.
5. Use dark blue for text and cyan for fills and accents only. Pair a single readable sans with Noto Sans Ethiopic.
6. Review the imagery flagged in section 10 with the owner before any photo is reused.

## Corrections to my earlier progress notes
- I said the homepage scrolled sideways by 1px at 375px. That was wrong: no page overflows (`scrollW` equals `innerW` on all 48 pages).
- I said the `/about/our-commitment-to-you/` page was 80 MB. It is one 39.8 MB video that the tool counted twice.
