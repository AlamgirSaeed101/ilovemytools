# Performance report: ilovemytools.store (2026-11-30, read-only)

**Performance score: 62/100** (mobile lab, field data unavailable)

## Method and limits
- PSI API (no key): HTTP 429, daily quota exhausted. Local Lighthouse via npx did not produce output (Node 20.20; current Lighthouse needs Node 22.19+). No fresh lab run, no CrUX data.
- Lab numbers below come from the repo's own CI run, `docs/perf-scores.md` (2026-11-28, GitHub Actions, mobile, median of 3). The guide page was not in that run.
- Headers, HTML weight, load order and TTFB were measured live today with curl. Nothing was modified.
- INP: no field data. TBT is the lab proxy.

## Core Web Vitals (mobile lab, CI 2026-11-28)
| Page | Perf | FCP | LCP | TBT | CLS |
|---|---|---|---|---|---|
| / | 64 | 2.7s | 5.5s FAIL | 518ms | 0 |
| /merge-pdf | 72 | 2.0s | 6.3s FAIL | 213ms | 0 |
| /guides (index) | 69 | 2.0s | 8.6s FAIL | 241ms | 0 |
| /guides/how-to-merge-pdf-files | not measured | | | | |

Other tool pages: LCP 4.5-8.7s. Only /about and /category/pdf-tools pass (1.9-2.0s).
LCP: poor (>4.0s) on every tool page. CLS: pass (0.000). TBT: needs work (home 518ms, tool pages 160-270ms).

## Findings

### 1. CONFIRMED DEFECT, High: LCP is 4.5-8.7s on nearly all pages
Evidence: CI table above. TTFB is not the cause: 0.14-0.16s, HTML served from Cloudflare cache (cf-cache-status HIT). The gap between FCP 2.0s and LCP 6.3s on /merge-pdf suggests the LCP element appears late, probably rendered by React after hydration. This is a hypothesis, not verified. Check the LCP element and its subparts in DevTools.

### 2. CONFIRMED DEFECT, High: every page inlines about 143KB of CSS (27KB gzip) and 52-60KB of boot-data JSON (about 15KB gzip)
- Inline `<style>` is 142,994 bytes, identical on every page, so it is not cacheable across pages. Move site-wide CSS to an external hashed file (`/build/` is immutable) and inline only about 10KB of critical CSS.
- `boot-data`: `site` is 54KB and `page` 4.7KB. The same `site` data is also served by `/api/site` (52KB), so it is redundant.
- Total HTML: 285KB for / (54KB gzip), 265KB for /merge-pdf (53.8KB gzip), 246KB for the guide (53.2KB gzip).

### 3. CONFIRMED DEFECT, Medium: high TBT (home 518ms, tool pages about 210ms)
JS is modulepreloaded: app 74.9KB gzip, chunk-OB3PAWPO 30.6KB gzip, i18n 3.8KB gzip, plus small chunks (about 110KB+ gzip), hydrated on every page including static guides. Code-split home and skip hydration on static pages.

### 4. Third-party loading
- GTM (GTM-WJ5JSJ5Q): `<script async>` in head. Not render-blocking.
- OPPORTUNITY, Low: the inline snippet only defines `gtag()` and calls `gtag('js', ...)`. It does not push the standard `gtm.start` event. No direct GA tag is in the HTML, so GA4 is presumably configured inside GTM. Verify the GA4 tag fires. Consider deferring GTM until load or first interaction (analytics tradeoff).
- AdSense: `<script async ... crossorigin>` in head. Not render-blocking.
- OPPORTUNITY, Medium: all AdSense slot IDs in boot-data are empty, placeholders are false, and there is no `<ins>` in the HTML. adsbygoogle.js still loads on every page. Load it only when ads are enabled (unless Auto ads are in use).
- Fonts: Google Fonts use preload plus onload swap, `display=swap`, and a noscript fallback. Non-blocking. OPPORTUNITY, Low: self-host Plus Jakarta Sans.

### 5. Ad slots and layout shift: no defect
`AdSlot.jsx` and the CSS reserve `min-height:120px` (header, below_tool, in_content, footer) and 280px (sidebar, hidden at 1024px or narrower). Measured CLS is 0.000. Re-test when real slot IDs are enabled. Auto ads, if enabled in AdSense, reserve no space.

### 6. Caching
| Resource | Cache-Control | Verdict |
|---|---|---|
| HTML (/, /merge-pdf, guide) | `public, max-age=14400, s-maxage=86400`, gzip, Cloudflare HIT (Age about 3560s) | OK |
| /build/assets/*.js | `public, max-age=31536000, immutable`, hashed names (`app-DiYVfWSb.js`) | Good |
| /api/site | `max-age=300, public`, cf-cache-status DYNAMIC | OPPORTUNITY, Low: not cached at the edge. Add `s-maxage` or a Cloudflare cache rule. |
| Compression | gzip (curl asked for gzip only) | OPPORTUNITY, Low: check/enable brotli. |

### 7. Nav/footer repetition
- Footer: 12,926 bytes raw, 79 links (65 unique internal URLs), about 1.9KB gzip, identical on every page.
- Header: about 3KB, 20 links. Total `<a>` count: 173 on home, 137 on /merge-pdf, 120 on the guide.
- /merge-pdf also has a 14.8KB, 27-link in-page nav.
- Net cost of nav and footer: about 13-16KB raw, 2-3KB gzip per page. This is small and not a performance problem. The heavy repeated payload is the inline CSS and boot-data (item 2). The tool list is sent twice, as footer HTML and as boot-data JSON.

### 8. Render-blocking resources
No blocking external CSS or JS in `<head>`. The app script is `type=module` (deferred). Remaining cost is parsing the 143KB inline CSS and three small inline scripts. The language-redirect script skips Lighthouse and bots by UA, so lab runs do not include the extra navigation real non-English visitors get (Low).

## Prioritized recommendations
1. Diagnose and fix LCP (item 1). Server-render or inline the LCP element and reserve its space.
2. Move the 143KB inline CSS to an external immutable file.
3. Remove or slim the inlined boot-data.
4. Cut hydration on static pages and code-split home. Target home TBT under 200ms.
5. Load AdSense and GTM only when needed or after load.
6. Edge-cache /api/site, enable brotli, self-host fonts.
7. Run a real PSI run (with a key, or after the quota resets), pull CrUX data, and measure the guide page.
