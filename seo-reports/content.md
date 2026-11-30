# Content quality: site sample

Site: https://ilovemytools.store, fetched 2026-11-30 (raw fetch, all HTTP 200). Read-only review; nothing changed.
Sample: / , /merge-pdf , /compress-pdf , /de/merge-pdf , /it/merge-pdf , /guides , /de , /it (added to verify the localized homepage blocks), plus the guides /guides/how-to-compress-pdf-for-email , /guides/avif-vs-webp-vs-jpg-file-size-test , /guides/how-to-split-a-pdf-into-separate-files . The merge guide itself is covered in page-how-to-merge-pdf-files.md.
Owner rules respected: no URL or canonical changes recommended.

## Scores

| Score | Value |
|---|---|
| Content quality | 68 / 100 |
| On-page SEO | 72 / 100 |
| E-E-A-T (sitewide, internal model) | 66 / 100 (Experience 12/20, Expertise 18/25, Authority 11/25, Trust 25/30) |
| AI citation readiness | 68 / 100 |
| Templated metadata (metadata_template.py, 13 pages) | site_risk **low**, templated_ratio 0.0, shared_cta_phrases none |

## Word counts (main content, extracted_text)

| Page | Words | Notes |
|---|---|---|
| / | ~397 | Below the 500 homepage floor; mostly tool grid + FAQ |
| /de , /it | ~380 / ~392 | Same structure |
| /merge-pdf | ~550 | Has "We tested it" + Limits + screenshot |
| /de/merge-pdf , /it/merge-pdf | ~431 / ~433 | No tested block, no Limits, no screenshot (C3) |
| /compress-pdf | ~828 | Strong: tested data (716 KB to 122 KB), Recommended vs Strong, troubleshooting |
| /guides | ~1,626 | Index of 46 guides, each with a description |
| guide: compress-pdf-for-email | ~1,028 | No first-hand test |
| guide: avif-vs-webp-vs-jpg-file-size-test | ~1,430 | Original data (24 images, median savings); the site's best E-E-A-T asset |
| guide: split-a-pdf | ~938 | No first-hand test |

## Findings

### C1. Homepage "Featured Website" block: prime position, followed link, untranslated (CONFIRMED DEFECT, High)
Evidence (/, /de and /it are identical):
- It sits directly after the hero `</section>` and before the first tool category. The H1 is at byte ~169k and the banner at ~170k, so it's the first thing after the H1. Its heading `<h2 id="feature-banner-heading">Discover NashemanBot</h2>` is the **first H2 on the homepage** in all three languages. Text: label "FEATURED WEBSITE", "Explore NashemanBot on its official website.", button "Visit NashemanBot" plus sr-only "(opens in a new tab)".
- Link: `<a class="feature-banner__button" href="https://nashemanbot.io/" target="_blank" rel="noopener noreferrer">`. It has **no nofollow and no sponsored**, so it passes link equity from the most-linked page on the site to an unrelated third-party site.
- On /de and /it the whole block is English. The section has `lang="en"`, which is semantically honest but still puts English content on indexable localized pages.
Why it matters: if the placement involves any payment, exchange or favour, a followed link breaks Google's link-spam policy, and it needs rel="sponsored" (or "nofollow"). Even if it is unpaid, an unrelated brand as the first H2 dilutes the homepage topic ("free online tools for PDF, image and text") and pushes the tool grid down. The 8-word promo is thin.
Fix: add rel="sponsored noopener" (or "nofollow noopener"). Move it below the tool grid or into the footer. Use a `<p>`/`<div>` title instead of an H2. Translate it for /de and /it, or don't render it there.

### C2. English guide titles and descriptions on German/Italian pages (CONFIRMED DEFECT, Medium)
Evidence:
- /de "Neueste Ratgeber" and /it "Guide recenti": the heading is translated, but the 3 cards are English: "How to fix a sideways or upside-down PDF", "How to convert a Word document to PDF", "How to convert a PDF to JPG", each with its English description. They are marked `<a ... lang="en">` / `<p lang="en">`.
- /de/merge-pdf "Zum Ratgeber" and /it/merge-pdf "Leggi la guida": the cards "How to merge PDF files into one" and "How to check if an online tool uploads your file" are English, with English descriptions.
- Guides exist only in English. /de/guides returns 301 to /guides.
- The DE/IT HTML also inlines a JSON dataset that includes English guide titles/descriptions (homepage "guides":[...] array).
Fix (no URL changes): translate the card title and description strings, keeping the link to the English guide and adding a visible "(auf Englisch)" / "(in inglese)" marker. Alternatively, drop the guide cards on DE/IT until translated guides exist. Keep lang="en" on any English that remains.

### C3. DE/IT tool pages missing the first-hand "We tested it" block and screenshot (CONFIRMED DEFECT, Medium)
Evidence: /merge-pdf has H2 "We tested it" (tested 2026-11-04: 3 PDFs, 8 pages, 0 bytes uploaded), H3 "Limits", and the figure /images/tools/merge-pdf.jpg (alt "Merge PDF tool with three PDF files listed in order, ready to combine"). /de/merge-pdf and /it/merge-pdf have none of these. Their H2 lists skip straight from "So verwendest du..." / "Come usare..." to "Funktionen" / "Funzionalità", and they contain no content `<img>`. /compress-pdf has the same EN-only pattern (its tested block and figure exist in EN). The two tool pages sampled share this pattern, so it is probably sitewide, but this wasn't verified beyond that.
Why it matters: the localized versions lose their strongest Experience signal and their only content image. Pages ~20% shorter, with the same template, look more like machine translation.
Fix: translate the tested block, the Limits list and the figure alt, and render the figure on DE/IT.

### C4. og:image:alt and twitter:site absent sitewide (CONFIRMED DEFECT, Low)
Evidence: none of the 13 sampled pages (EN, DE, IT, guides, index) has og:image:alt, twitter:image:alt or twitter:site. og:image and twitter:image are present (1200x630).
Fix: add og:image:alt (and twitter:image:alt) per page, describing the share image in the page's language. Add twitter:site only if the project has an X/Twitter account.

### C5. Logo `<img>` alt duplicated in header and footer (CONFIRMED DEFECT, Low)
Evidence: each logo link `<a class="logo" href="https://ilovemytools.store/">` contains `<img class="logo__img logo__img--light" src="/images/logo.svg?v=3" alt="ILoveMyTools">` and `<img class="logo__img logo__img--dark" src="/images/logo-white.svg?v=3" alt="ILoveMyTools">`. That's 4 alt="ILoveMyTools" per page, on every sampled page. CSS display:none hides the inactive variant, so screen readers announce it once. Crawlers and non-CSS readers get the anchor text "ILoveMyTools ILoveMyTools".
Fix: give the dark variant alt="" (decorative duplicate), or use one image with a CSS or `<picture>` theme swap. Keep alt="ILoveMyTools" on exactly one image per link.

### C6. Hype Star badge (OK, informational)
The sitewide footer badge link has rel="noopener nofollow" and target="_blank"; the img has alt "Featured on Hype Star", width/height and loading="lazy". This is compliant. The alt is English on DE/IT (very minor).

### C7. Homepage below content floor (OPPORTUNITY, Low)
About 397 main-content words against a 500-word homepage floor. Word count isn't a ranking factor, but the homepage carries almost no explanatory text beyond the hero and FAQ. Moving the feature banner (C1) and adding 2-3 sentences of real context per category intro would help topical clarity.

### C8. Tool page and guide overlap (OPPORTUNITY, Low)
/merge-pdf and the merge guide both answer "Can I merge a password-protected PDF?" with near-identical wording ("Open the file in your PDF reader with the password and save or print a copy without protection, then merge that copy"). Both also cover "why merge" (job applications, portals). The overlap is moderate and the intents differ (tool vs how-to), so cannibalization risk is low. Differentiate by having the guide go deeper (Unlock PDF, bookmarks/form-field caveats) and keeping the tool page brief, linking across.

### C9. Unlinked tool mentions in other guides (CONFIRMED DEFECT, Low)
Found the same pattern as the merge guide:
- compress-pdf-for-email: "remove the rest with Delete PDF Pages" -> /delete-pdf-pages; "add a password with Protect PDF" -> /protect-pdf; "Split it into parts with Split PDF" -> /split-pdf; step "Open the Compress PDF tool" (it's linked elsewhere in the body, but not in the step).
- split-a-pdf: the "Split PDF" step text is unlinked (the tool is linked elsewhere in the body; low).
- avif-vs-webp: "Convert an AVIF to WebP or JPG" (already linked elsewhere; negligible).
Suggest a one-off sweep of all 46 guides for unlinked tool names (first mention only).

### C10. Title brand-suffix inconsistency (OPPORTUNITY, Low)
EN /merge-pdf, /compress-pdf and IT /it/merge-pdf end with "| ILoveMyTools". DE /de/merge-pdf ("PDF zusammenfügen: PDF-Dateien online kostenlos kombinieren") doesn't. Among guides, split-a-pdf has the suffix and merge and compress don't. This affects titles only.

### C11. Inline translation dictionary inflates DE/IT HTML (OPPORTUNITY, Low; perf rather than content)
/de/merge-pdf is ~371 KB and /it/merge-pdf ~370 KB, against ~265 KB for /merge-pdf. The DE/IT HTML embeds ~2,250 key:value string pairs (including terms, about-page and site-wide strings) against ~820 on EN. Pass this to the performance review; ship only the keys the page uses.

## Positive signals (keep)
- No templated metadata: unique, specific titles and descriptions on all 13 pages; DE/IT metadata is properly localized.
- Hreflang en/de/it/x-default is reciprocal on tool pages. es/fr/pl tool pages are noindex,follow, consistent with "only de/it indexable".
- Guides have bylines linked to a substantial author page (/about/m-alamgir-saeed), Article schema with author @id, sources and visible dates.
- The AVIF/WebP/JPG test guide and the EN "We tested it" blocks are real Experience content. Extend this pattern to the other guides.

## Priority order
1. C1 Featured banner: rel + position + localization (High).
2. C2 English guide cards on DE/IT, and C3 missing tested block/screenshot on DE/IT (Medium).
3. Merge guide links (page report F1/F2) plus the C9 sweep.
4. C4/C5 sitewide head and logo alt fixes (Low, quick).
