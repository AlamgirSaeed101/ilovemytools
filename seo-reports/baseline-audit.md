# Baseline SEO audit: ilovemytools.store (30 Nov 2026)

Live site, read-only. The site was audited behind Cloudflare (HTML `cf-cache-status: HIT`).
Specialist reports are in this folder: technical.md, schema-merge-pdf.md, hreflang.md, sitemap.md, geo.md,
content.md, page-how-to-merge-pdf-files.md, performance.md.

## Score

| Category | Weight | Score | Source |
|---|---|---|---|
| Technical SEO | 22% | 88 | technical.md |
| Content quality | 23% | 68 | content.md |
| On-page SEO | 20% | 72 | content.md |
| Schema | 10% | 86 | schema-merge-pdf.md |
| Performance (mobile, lab) | 10% | 62 | performance.md (CI Lighthouse 28 Nov; PageSpeed API quota was exhausted) |
| AI search readiness | 10% | 72 | geo.md |
| Images | 5% | not scored | (logo alt duplication and no images in guides are noted below) |

**SEO health score: 75/100.** This is the weighted average of the scored categories, re-weighted without Images.

## Baseline facts (for the after-audit comparison)

- Sitemap: 259 URLs (en 121, de 69, it 69). Sections: home 3, tools 180, categories 24, guides 47, legal 4, author 1. All 259 return 200, have a self canonical and are `index, follow`.
- hreflang: en, de, it and x-default, reciprocal on all 207 tool, category and home URLs. es/pt/fr/pl/ur/ko/zh are `noindex, follow`, have no hreflang and are not in the sitemap.
- robots.txt: every bot gets `Allow: /` and `Disallow: /api/`, plus the Sitemap line.
- 404: real 404 status, `noindex, follow`.
- Cache-Control: HTML `public, max-age=14400, s-maxage=86400`; /build/ `public, max-age=31536000, immutable` (hashed names); /api/site `public, max-age=300`. No Set-Cookie on public HTML.
- JSON-LD @types:
  - `/`: Organization, WebSite, ItemList, FAQPage, WebPage
  - `/merge-pdf`: Organization, WebSite, BreadcrumbList, WebApplication, WebPage, HowTo, FAQPage
  - `/guides/how-to-merge-pdf-files`: Organization, WebSite, BreadcrumbList, FAQPage, Article, WebPage
  - `/category/pdf-tools`: Organization, WebSite, BreadcrumbList, FAQPage, CollectionPage
- Lab Core Web Vitals (mobile, 28 Nov CI): LCP home 5.5 s, /merge-pdf 6.3 s, /guides 8.6 s; CLS 0.000; TBT home 518 ms, tools about 210 ms.

## Prioritised list

### A. Confirmed defects

| # | Issue | Severity | Owner list item |
|---|---|---|---|
| A1 | Slow LCP: 5.5 to 8.6 s on mobile against a 2.5 s target. TTFB is fine, so the cause is late rendering, plus 143 KB of inline CSS and 52 to 60 KB of inline boot data on every page | High | (new) |
| A2 | Language switcher links all 10 languages, so 7 followed links per page go to noindex pages | Medium | 1 |
| A3 | Featured Website (NashemanBot) block is the first H2 under the hero, has no rel="sponsored", and is in English on /de and /it | High | 2 |
| A4 | English guide titles and descriptions in the "Latest guides" cards on /de and /it | Medium | 1 |
| A5 | Unlinked tool mentions in guides: "Merge PDF tool" and "Rotate PDF" in the merge guide; "Delete PDF Pages", "Protect PDF" and "Split PDF" in the compress-for-email guide; more expected across all 46 | Medium | 3 |
| A6 | No og:image:alt and no twitter:site on any page | Low | 4 |
| A7 | Header and footer logo links have two `<img>` tags, both with alt="ILoveMyTools" | Low | 5 |
| A8 | HTML browser cache is 4 hours (max-age=14400), not the 10 minutes the owner wants | Low | 7 |
| A9 | adsbygoogle.js loads on every page although no ad slot IDs are set and no `<ins>` slots exist | Medium | 10 |
| A10 | The Google Fonts stylesheet is linked twice; the plain link defeats the async preload | Low | 10 |
| A11 | Text extractors lose dates ("Tested on the live site on ,"). The date is inside `<time>` with no plain-text fallback | Low | (new) |
| A12 | /de and /it tool pages lack the "We tested it", Limits and screenshot blocks that the English page has | Medium | (new, content) |

### B. Already correct (no change needed)

Indexable vs noindex languages; hreflang; sitemap count and contents; real 404 with noindex; single-hop 301s; no Set-Cookie on HTML; hashed /build/ assets with immutable caching; GTM and AdSense load async; CLS 0; FAQPage only where the FAQ is visible; HowTo only on /merge-pdf; dateModified on /merge-pdf and the guide matches the visible date and the sitemap lastmod; no broken internal links in the crawl.

### C. Opportunities

| # | Opportunity | Value |
|---|---|---|
| C1 | 40 to 60 word answer-first paragraph at the top of about 36 guides | High (AI answers, featured snippets) |
| C2 | Short "what is ILoveMyTools" paragraph near the top of the homepage (about 400 words today) | Medium |
| C3 | Link WebApplication to WebPage with @id on tool pages | Low |
| C4 | Cloudflare cache key ignores utm_* parameters (`?utm=1` gave a MISS) | Low (Cloudflare dashboard) |
| C5 | /api/site is not edge-cached (DYNAMIC); keep it uncached as the owner wants (`no-store`) | n/a |
| C6 | Off-site entity signals (Wikidata item, sameAs profiles) | Medium, owner action |
| C7 | CSP header; HSTS includeSubDomains/preload | Low |
| C8 | Header menu with only categories (nav and footer cost about 2 KB gzip: small) | Low |

### D. Flagged by the tools but contradicting the owner rules (not to be done)

- Block training-only AI crawlers or change robots.txt rules (geo.md).
- Make the 7 noindex languages indexable, or change hreflang/canonicals (geo.md).
- Rename URL slugs (geo.md).
- Add Spanish, Portuguese and French to Organization ContactPoint availableLanguage (schema-merge-pdf.md). Those languages are deliberately not ready, so the list stays en/de/it and will follow the ready flag.

---

# Merged priority list for the second brief (30 Nov 2026)

New reports: content-domain-authority-checker.md (content 62), page-de-word-counter.md (content 62, on-page 80).
The other reports above are from the same day, and nothing has been deployed since, so they still describe the live site.

## Already done on branch seo/phase3-fixes (not deployed yet)

| Brief item | Status |
|---|---|
| D. ready flag per language; menu, hreflang, robots and sitemap follow it; English home guide cards hidden on de/it | done |
| C. NashemanBot: rel="sponsored noopener", below the FAQ, config flag | done, but default is ON: **change to OFF** (this brief) |
| 4.1 guide → tool links + review list | done (6 links) |
| 4.2 og:image:alt, twitter:site only with a handle | done (no handle exists) |
| 4.3 logo alt | done |
| 4.4 schema | verified; WebApplication↔WebPage @id link added |
| 4.5 caching, /api no-store, 404, no cookies | done; Cloudflare "Browser Cache TTL" must be set to "Respect Existing Headers" (dashboard) |
| 4.6 CF-Connecting-IP + mod_remoteip doc | done |
| 4.7 AdSense min-height, async loading | already correct |
| 4.8 categories-only menu | skipped (the full list costs about 2 KB gzip) |
| 5. purge script + deploy step + .env.example | done, not run |

## Confirmed defects still open, in priority order

1. **Trust: "Runs in your browser" badge on server tools** (High). It is hard-coded on every tool page (tool.blade.php line 15), but 4 tools call the server (domain authority, domain age, broken link checker, what is my IP).
2. **Trust: "we don't store" wording on the authority checker** (High). The server caches each domain's score for 7 days and domain details for 6 hours, and the page doesn't say that domains are sent to OpenPageRank and RDAP/DNS.
3. **Test note template filler on non-file tools** (Medium). "with sample files we made for the test" appears on the authority checker, which takes no files.
4. **Priority pages (brief A)** lack worked examples, and DE pages lack the tested section that exists in English. /de/word-counter has 21 unnatural or machine-translated sentences and one mistranslation ("Wortgrenzen" means word boundaries, not word limits). The German template headings ("Was ist das Tool „…“?", "Mehr in Text-Tools") are shared by every DE tool page.
5. **English left on DE pages** (Medium): the "Zum Ratgeber" guide cards on tool pages, a sentence pointing to an English guide, and two English schema strings.
6. **Thin pages (brief B)**: by word count only split-pdf is under 300 words (en 270, de 273, it 280). The owner's named pages are dice-roller, coin-flip, spin-the-wheel, random-number-generator, countdown-timer and stopwatch.
7. **Brands (brief C)**: outside the two named comparison pages, competitor names appear in a third comparison guide (/guides/free-sejda-alternative-editing-pdfs-in-your-browser) and in one About-page FAQ answer ("Many popular PDF services, including iLovePDF and Smallpdf, process files on their servers"). Neither implies a connection. The independence line is missing on the comparison pages.
8. **Slow mobile LCP (5.5–8.7 s)**: React replaces the server-rendered page. This needs its own measured change.

## Advice that conflicts with the owner's rules or earlier decisions (not applied)

- Block training crawlers, change robots.txt, make noindex languages indexable, rename slugs (geo.md): breaks the rules.
- Add es/pt/fr to Organization availableLanguage: conflicts with the ready flag.
- **Conflict to decide:** on 20 Nov the titles and descriptions of 31 pages were restored to their 13 Oct wording, with a hold on further changes until 18 Dec (and the daily SEO routine follows that hold). Several brief-A pages are in that set (for example /de/merge-pdf, /de/word-counter, /de/image-compressor). Brief A asks for new titles, so the owner's new instruction would replace that hold for those pages.
- **Conflict to decide:** the daily SEO routine (09:00, max one page edit a day) could edit the same priority pages. It should be told to leave brief-A pages alone while this work lands.
