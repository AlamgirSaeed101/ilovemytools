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
