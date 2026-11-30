# After-audit: release of 30 Nov 2026 (branch seo/phase3-fixes)

Deployed through GitHub Actions run 46465446523 (all tests passed). The Cloudflare cache was purged
with scripts/purge-cloudflare.sh (`"success": true`), then refilled with scripts/warm-cache.mjs.
Checked against the live site on 30 Nov 2026, 17:00–17:30 UTC.

Scope: this is a targeted re-check of everything the release changed plus the baseline facts, not a
second run of all seven audit specialists. The other categories (content depth, GEO, mobile speed) had
no changes in this release, so their baseline scores stand.

## Before / after

| Check | Baseline (30 Nov, before) | After |
|---|---|---|
| Sitemap URLs | 259 | 259 |
| Noindex languages in the sitemap | 0 | 0 |
| hreflang on /, /merge-pdf, /category/pdf-tools, /domain-authority-checker, /de/word-counter | en, de, it, x-default | en, de, it, x-default |
| /es/merge-pdf | noindex, follow; no hreflang | noindex, follow; no hreflang |
| robots.txt allow/disallow rules | unchanged | unchanged (code untouched) |
| 404 page | 404 + noindex | 404 + noindex, follow |
| **Language menu links** | **10 languages (7 to noindex pages)** | **en, de, it only** |
| **Featured Website (NashemanBot)** | **first H2 under the hero, rel="noopener noreferrer", English on de/it** | **below the FAQ, rel="sponsored noopener", translated, config flag** |
| **English guide cards on de/it home pages** | **yes** | **no; translated link to the guides hub** |
| **Unlinked tool mentions in guides** | **6** | **0 (auto-linked: Merge PDF, Rotate PDF, Delete PDF Pages, Protect PDF, Split PDF, Bulk Domain Authority Checker)** |
| **og:image:alt** | **missing everywhere** | **on every page (page title)** |
| twitter:site | missing | still missing: no X handle exists |
| **Logo alt duplication** | **two "ILoveMyTools" alts per logo** | **alternate image alt=""** |
| **HTML browser cache (Cloudflare HIT)** | **max-age=14400 (4 h)** | **max-age=600, s-maxage=86400** |
| **/api/site Cache-Control** | **public, max-age=300** | **no-store, private** |
| Set-Cookie on public HTML | none | none |
| **What Is My IP behind Cloudflare** | **not verified** | **shows the visitor's own IP (CF-Connecting-IP, tested)** |
| **Cloudflare purge on deploy** | **none** | **script + deploy step; manual purge confirmed working** |

## JSON-LD @types (unchanged, all valid)

| Page | @types |
|---|---|
| / | Organization, WebSite, ItemList, FAQPage, WebPage |
| /merge-pdf | Organization, WebSite, BreadcrumbList, WebApplication, WebPage, HowTo, FAQPage |
| /guides/how-to-merge-pdf-files | Organization, WebSite, BreadcrumbList, FAQPage, Article, WebPage |
| /category/pdf-tools | Organization, WebSite, BreadcrumbList, FAQPage, CollectionPage |
| /domain-authority-checker, /de/word-counter | Organization, WebSite, BreadcrumbList, WebApplication, WebPage, HowTo, FAQPage |

Tool pages now link WebApplication and WebPage with @id (mainEntity / mainEntityOfPage).

## Scores

| Category | Before | After | Why |
|---|---|---|---|
| Technical SEO | 88 | 91 | HTML cache TTL fixed, /api no-store, real visitor IP, purge on deploy |
| Content quality | 68 | 68 | no content changes in this release (second brief) |
| On-page SEO | 72 | 75 | menu no longer links 7 noindex languages per page, sponsored banner demoted, guide→tool links |
| Schema | 86 | 87 | WebApplication↔WebPage @id link |
| Performance (lab) | 62 | 62 | not changed (LCP needs its own measured change) |
| AI search readiness | 72 | 72 | not changed |
| **Health score** | **75** | **77** | weighted as in baseline-audit.md |

## New finding during this check

- **Cache misses are very slow at the origin.** Right after the full purge, uncached pages took
  38–60 s to build on the shared host (cached pages: about 2 s). The deploy pipeline purges *before*
  its cache refill for this reason. After any manual purge, run `node scripts/warm-cache.mjs`.
- The GitHub repository secrets CF_API_TOKEN and CF_ZONE_ID are not set yet, so automatic purges on
  deploy are skipped with a warning until the owner adds them.
