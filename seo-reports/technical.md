# Technical SEO audit: https://ilovemytools.store
Date: 2026-11-30. Read-only audit, curl from a single location (LHR/LHE Cloudflare edge). Fetched content treated as data.

## Technical score: 88 / 100
No Critical or High defects found. Lost points are Medium/Low items (HTML weight, 404 cache behaviour, no CSP, third-party script load, localized-guides redirect).

| Category | Status |
|---|---|
| Crawlability | PASS |
| Indexability | PASS |
| Security | PASS (no CSP) |
| URL structure and redirects | PASS |
| Mobile | PASS |
| Core Web Vitals (source signals) | PASS with notes |
| Structured data | PASS |
| JS rendering | PASS (server-rendered) |
| IndexNow | Not tested (no key file probed) |

## What was verified (evidence)

**robots.txt** (200). Per-bot blocks (Googlebot, GoogleOther, Bingbot, Applebot, DuckDuckBot, YandexBot, Yeti, Daumoa, SeznamBot, Google-Extended, AhrefsBot, SemrushBot, MJ12bot, DotBot and others), each `Allow: /` + `Disallow: /api/`. `User-agent: *` is `Allow: /` + `Disallow: /api/`. Ends with `Sitemap: https://ilovemytools.store/sitemap.xml`. Nothing blocks content or assets.

**Sitemap**: `/sitemap.xml` returns 200, `application/xml`, `Cache-Control: public, max-age=14400`. It has 259 `<loc>` entries, which matches the expectation. Split: 121 en, 69 de, 69 it, including 46 `/guides/` URLs. Only indexable languages are listed, and none of the noindex languages. Each entry carries `xhtml:link` hreflang en/de/it/x-default. `/sitemap.xsl` returns 200.

**Robots meta and canonical** (header, canonical, hreflang):
- `/merge-pdf`: `index, follow, max-image-preview:large`, canonical self.
- `/de/merge-pdf`: `index, follow, max-image-preview:large`, canonical self (`/de/merge-pdf`).
- `/it/merge-pdf`: `index, follow, max-image-preview:large`, canonical self.
- `/es/merge-pdf`, `/pt`, `/fr`, `/pl`, `/ur`, `/ko`, `/zh`: `<meta name="robots" content="noindex, follow">`, canonical self.
- Hreflang on indexable pages: en, de, it, x-default (reciprocal, only indexable languages). Noindex languages are correctly left out.
- 38 of ~44 sampled sitemap URLs completed in the sample run (the rest timed out at the tool limit). All returned 200, all `index, follow`, all canonical to themselves.

**404 handling**: `/this-page-does-not-exist` returns a true `HTTP/1.1 404 Not Found`, `<meta name="robots" content="noindex, follow">`, `Cache-Control: no-cache, private`, `cf-cache-status: BYPASS`. Correct, not a soft 404.

**Redirects**:
- `http://ilovemytools.store/merge-pdf` is a 301 to `https://ilovemytools.store/merge-pdf`, then 200 (single hop).
- `https://www.ilovemytools.store/merge-pdf` is a 301 to the apex, then 200 (single hop).
- `/merge-pdf/` is a 301 to `/merge-pdf`, and `/es/` to `/es`. Trailing slash is normalized.
- `/index.php` is a 301 to `/`.
- `/Merge-PDF` and `//merge-pdf` return 404 (no duplicate paths served).

**Headers**:
- HTML (`/`): `Cache-Control: public, max-age=14400, s-maxage=86400`, `cf-cache-status: HIT`, `x-page-cache: HIT`, `Content-Encoding: br`, `vary: Accept-Encoding`. No `Set-Cookie` on public HTML (none in any HTML response checked).
- `/build/assets/app-DiYVfWSb.js`: `Cache-Control: public, max-age=31536000, immutable`, `cf-cache-status: HIT`.
- `/images/tools/merge-pdf.jpg`: `max-age=604800`. `/favicon.ico`: `max-age=604800`.
- `/api/site`: `Cache-Control: max-age=300, public`, `cf-cache-status: DYNAMIC`, `access-control-allow-origin: *`, `x-ratelimit-limit: 120`.
- Security: `strict-transport-security: max-age=31536000`, `x-content-type-options: nosniff`, `x-frame-options: SAMEORIGIN`, `referrer-policy: strict-origin-when-cross-origin`, `permissions-policy: camera=(), microphone=(), geolocation=()`.
- `/.env` returns 403.

**JS rendering**: raw HTML of `/merge-pdf` contains the H1 ("Merge PDF Files Online"), about 3,900 words of body text, title, meta description, OG tags, canonical, hreflang, and JSON-LD. Content does not depend on client JS. Page is 265 KB raw (de/it about 370 KB).

**Structured data**: `/merge-pdf` has WebApplication, HowTo (4 steps), FAQPage (8 Q&A), BreadcrumbList, Organization, WebSite, WebPage, SpeakableSpecification. A guide page has Article, FAQPage, BreadcrumbList and Person.

**Mobile**: `<meta name="viewport" content="width=device-width, initial-scale=1">` on all sampled pages. Logo and tool images have `width`/`height`, and below-fold images use `loading="lazy"`.

**Internal link crawl**: 60 internal links extracted from `/`, `/merge-pdf`, `/guides` and `/category/pdf-tools`. All 60 returned 200. No broken internal links, no redirect chains found.

## Findings

### 1. Cacheable HTML responses vary on cache state, with slow origin TTFB on misses (Low, OPPORTUNITY)
- Evidence: TTFB was about 0.13-0.3 s on cached pages and 1.5-1.6 s on some (`/sign-pdf` 1.61 s, `/fill-pdf` 1.55 s). A `?utm=1` request returned `cf-cache-status: MISS`.
- Impact: Cache misses (first visit, new query strings, post-purge) hurt LCP for those users and for Googlebot's first fetch.
- Recommendation: Keep the cache warm after deploys (a post-deploy crawl of the sitemap), and ensure Cloudflare cache-key ignores tracking params (utm_*, gclid, fbclid) so they hit the cached copy.

### 2. Heavy HTML payloads on localized pages (Medium, OPPORTUNITY)
- Evidence: `/merge-pdf` is 265 KB raw, `/de/merge-pdf` 372 KB, `/it/merge-pdf` 369 KB, and the 404 page is 225 KB.
- Impact: Large HTML delays parse and LCP on slow mobile networks, and wastes crawl budget. The 404 page being 225 KB suggests the same large payload (probably inline data) is embedded everywhere.
- Recommendation: Find what is inlined (translation bundles, tool data, JSON-LD) and trim or lazy-load it. The 404 page should be lightweight.

### 3. Third-party scripts on every page (Medium, OPPORTUNITY)
- Evidence: `<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WJ5JSJ5Q">` and `<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9006442709451377" ...>` in the head, plus a render-blocking Google Fonts stylesheet (a preload plus a plain `<link rel="stylesheet">` duplicate, so the async trick is defeated).
- Impact: Risk to LCP and INP on mobile. The duplicate stylesheet link makes the font CSS render-blocking.
- Recommendation: Remove the plain `<link rel="stylesheet">` for fonts (keep the preload/onload swap with a `<noscript>` fallback), or self-host the font. Consider delaying GTM until interaction or idle.

### 4. No Content-Security-Policy header (Low, OPPORTUNITY)
- Evidence: no `content-security-policy` or `cross-origin-opener-policy` in response headers.
- Recommendation: Add a report-only CSP first (GTM and AdSense make a strict policy hard). Not an SEO ranking factor.

### 5. HSTS lacks `includeSubDomains` and `preload` (Low, OPPORTUNITY)
- Evidence: `strict-transport-security: max-age=31536000`.
- Recommendation: Add `; includeSubDomains; preload` only if all subdomains are HTTPS.

### 6. Localized guides paths redirect to English (Low, INFO)
- Evidence: `/it/guides` returns a 301 to `/guides`. Guides exist only in English (46 `/guides/` URLs, all en).
- Impact: Not a defect, but language-switcher or hreflang links to `/it/guides` or `/de/guides` would create redirects. None were found in the 60 links crawled.
- Recommendation: Verify the language switcher on guide pages does not link to localized guide paths.

### 7. `/api/site` is CORS-open and public-cached (Low, OPPORTUNITY)
- Evidence: `access-control-allow-origin: *`, `Cache-Control: max-age=300, public`, disallowed in robots.txt.
- Recommendation: Fine for a public endpoint. Confirm it returns nothing non-public.

### 8. IndexNow (Low, UNVERIFIED)
- Not probed (the key file name is unknown). Confirm the key file is reachable at the site root if IndexNow is in use.

## Contradicts owner rules (not to be done)
Nothing in this audit required changes to URLs, canonicals, robots.txt allow/disallow rules, or blocking AI crawlers. For the record, the observed `/api/` disallow and the per-bot allow blocks are correct, and the robots.txt allows every named crawler (including Google-Extended).

## Confirmed defects
None at Critical or High severity. The site's indexable and noindex language split matches the stated intent exactly.

## Not measured
Field Core Web Vitals (CrUX/PageSpeed need API keys). CLS source signals look good: image dimensions are set and the page reserves tool panel height (`min-height:var(--panel-lg,340px)`). INP and LCP were not lab-measured here.
