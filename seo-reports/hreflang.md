# Hreflang audit: ilovemytools.store (live)

Date: 2026-11-30. Read-only audit with curl (Googlebot UA). Nothing on the site or in the repo was changed.

Intended policy: en (root), de (/de), it (/it) indexable; es, pt, fr, pl, ur, ko, zh "noindex, follow" and not in hreflang. Every indexable page should carry exactly en, de, it and x-default (x-default pointing to English). The tags must self-reference, be reciprocal and use absolute https URLs, and every target must return 200 with a self canonical.

## Verdict

**The hreflang setup is correct.** No hreflang defects were found on the sampled pages or anywhere else in the sitemap.

- On the 22 pages checked by hand (plus 11 more locale and redirect checks), hreflang matches the policy exactly.
- A full crawl of all 259 sitemap URLs agrees:
  - 207 pages carry hreflang: 69 clusters of en, de and it.
  - Every page has a self canonical, `index, follow` and the right `<html lang>`.
  - Every cluster has the codes {en, de, it, x-default}, includes the page itself, has x-default equal to en, uses absolute https URLs, and is fully reciprocal.
  - The HTML hreflang matches the sitemap `xhtml:link` entries 1:1.
  - All 207 hreflang targets return 200.
- The sitemap has no es, pt, fr, pl, ur, ko or zh URLs.
- The noindexed locales serve `noindex, follow`, have a self canonical and carry **no** hreflang. robots.txt does not block them, so Google can read the noindex.
- Guides are English-only and correctly carry **no** hreflang. Their /de and /it URLs 301 to the English guide, so nothing points at a missing page.

The only gap from the stated end state is the visible language switcher. It still links to all 10 locales: see OPP-1.

## Per-page results

Column legend:
- **hreflang**: the `<link rel="alternate" hreflang>` tags in `<head>`.
- **robots**: the `<meta name="robots">` content. No page sends an `X-Robots-Tag` header.
- **canonical**: the `rel="canonical"` URL.
- **lang**: the `<html lang>` value.

"Standard set" for a path P means: `en -> https://ilovemytools.store/P`, `de -> https://ilovemytools.store/de/P`, `it -> https://ilovemytools.store/it/P`, `x-default -> https://ilovemytools.store/P`.

### / (home)
| Item | Value |
|---|---|
| HTTP | 200 |
| hreflang | en -> https://ilovemytools.store/ ; de -> https://ilovemytools.store/de ; it -> https://ilovemytools.store/it ; x-default -> https://ilovemytools.store/ |
| robots | index, follow, max-image-preview:large |
| canonical | https://ilovemytools.store/ (self) |
| lang | en (matches) |
| Switcher | en, es, pt, fr, de, it, pl, ur, ko, zh-Hant |

### /de and /it (home targets)
| Page | HTTP | hreflang | robots | canonical | lang |
|---|---|---|---|---|---|
| /de | 200 | same 4 tags as / (reciprocal) | index, follow, max-image-preview:large | https://ilovemytools.store/de (self) | de |
| /it | 200 | same 4 tags as / (reciprocal) | index, follow, max-image-preview:large | https://ilovemytools.store/it (self) | it |

### /merge-pdf, /de/merge-pdf, /it/merge-pdf
| Page | HTTP | hreflang | robots | canonical | lang | Switcher |
|---|---|---|---|---|---|---|
| /merge-pdf | 200 | standard set (merge-pdf) | index, follow, max-image-preview:large | https://ilovemytools.store/merge-pdf | en | all 10 locales |
| /de/merge-pdf | 200 | identical standard set | index, follow, max-image-preview:large | https://ilovemytools.store/de/merge-pdf | de | all 10 locales |
| /it/merge-pdf | 200 | identical standard set | index, follow, max-image-preview:large | https://ilovemytools.store/it/merge-pdf | it | all 10 locales |

The three tag sets are identical, so they are self-referencing and reciprocal.

### /es/merge-pdf and other noindexed locales
| Page | HTTP | hreflang | robots | canonical | lang |
|---|---|---|---|---|---|
| /es/merge-pdf | 200 | none | noindex, follow | https://ilovemytools.store/es/merge-pdf | es |
| /pt/merge-pdf | 200 | none | noindex, follow | self | pt |
| /fr/merge-pdf | 200 | none | noindex, follow | self | fr |
| /pl/merge-pdf | 200 | none | noindex, follow | self | pl |
| /ur/merge-pdf | 200 | none | noindex, follow | self | ur |
| /ko/merge-pdf | 200 | none | noindex, follow | self | ko |
| /zh/merge-pdf | 200 | none | noindex, follow | self | zh-Hant |
| /es, /pt, /fr, /pl, /ur, /ko, /zh | 200 | none | noindex, follow | self | matches locale |
| /es/category/pdf-tools | 200 | none | noindex, follow | self | es |

None of these pages appears in any hreflang tag or in the sitemap: 0 matches in sitemap.xml.

### /category/pdf-tools, /de/category/pdf-tools, /it/category/pdf-tools
| Page | HTTP | hreflang | robots | canonical | lang |
|---|---|---|---|---|---|
| /category/pdf-tools | 200 | standard set (category/pdf-tools) | index, follow, max-image-preview:large | self | en |
| /de/category/pdf-tools | 200 | identical standard set | index, follow, max-image-preview:large | self | de |
| /it/category/pdf-tools | 200 | identical standard set | index, follow, max-image-preview:large | self | it |

Both category pages show the switcher with all 10 locales.

### /guides/how-to-merge-pdf-files (and de/it)
| Page | HTTP | hreflang | robots | canonical | lang |
|---|---|---|---|---|---|
| /guides/how-to-merge-pdf-files | 200 | **none** (correct: no translations exist) | index, follow, max-image-preview:large | self | en |
| /de/guides/how-to-merge-pdf-files | 301 -> /guides/how-to-merge-pdf-files | n/a | n/a | n/a | n/a |
| /it/guides/how-to-merge-pdf-files | 301 -> /guides/how-to-merge-pdf-files | n/a | n/a | n/a | n/a |

No hreflang tag points to a missing guide page. In the sitemap, the guide entries (47 including /guides) also have no `xhtml:link`. On the guide page the switcher sends each locale to that locale's home page (/es, /de, ...), because no translated guide exists.

### Four random tool pages from the sitemap
These were picked with `shuf`. privacy-policy came up and was replaced by protect-pdf because it is not a tool.

| Page | HTTP | hreflang | robots | canonical | lang |
|---|---|---|---|---|---|
| /add-text-to-pdf | 200 | standard set | index, follow, max-image-preview:large | self | en |
| /de/add-text-to-pdf | 200 | identical | index, follow, ... | self | de |
| /it/add-text-to-pdf | 200 | identical | index, follow, ... | self | it |
| /random-number-generator | 200 | standard set | index, follow, ... | self | en |
| /de/random-number-generator | 200 | identical | index, follow, ... | self | de |
| /it/random-number-generator | 200 | identical | index, follow, ... | self | it |
| /json-formatter | 200 | standard set | index, follow, ... | self | en |
| /de/json-formatter | 200 | identical | index, follow, ... | self | de |
| /it/json-formatter | 200 | identical | index, follow, ... | self | it |
| /protect-pdf | 200 | standard set | index, follow, ... | self | en |
| /de/protect-pdf | 200 | identical | index, follow, ... | self | de |
| /it/protect-pdf | 200 | identical | index, follow, ... | self | it |

All of these pages show the switcher with all 10 locales.

### Pages without hreflang (by design)
- **English pages:** /about, /about/m-alamgir-saeed, /contact, /privacy-policy and /terms are indexable, have a self canonical and carry no hreflang.
- **Their de/it versions** (checked /de/about, /de/privacy-policy, /de/contact, /it/terms) are `noindex, follow` with a self canonical.
- **Result:** leaving hreflang off these pages is consistent with the policy.
- **/guides hub:** indexable, in the sitemap, no hreflang. /de/guides 301s to /guides.

### URL variants (confirm the hreflang targets are the canonical forms)
- **Trailing slash:** /de/, /merge-pdf/ and /de/merge-pdf/ each return 301 (to the form without the slash).
- **http:** http://ilovemytools.store/de/merge-pdf returns 301 to https://ilovemytools.store/de/merge-pdf.
- **www:** https://www.ilovemytools.store/de/merge-pdf returns 301 to https://ilovemytools.store/de/merge-pdf.
- **Result:** every hreflang href uses the final https, non-www form with no trailing slash, so no tag points at a redirect.
- **HTTP headers:** no `Link:` hreflang headers, so nothing conflicts with the HTML tags.
- **og:locale:** en_US, de_DE or es_ES depending on the page. The pages have no `og:locale:alternate` tags that might list the noindexed locales.

## Findings

### CONFIRMED DEFECTS
None. Every check of the hreflang policy passed on the sampled pages and in the full 259-URL sitemap crawl.

### OPPORTUNITIES

**OPP-1: The language switcher still links to all 10 locales. Severity: Low to Medium.**
- **Evidence:**
  - On the English pages (/, /merge-pdf, /category/pdf-tools, the guide and all four random tools), the switcher has anchors for en, es, pt, fr, de, it, pl, ur, ko and zh-Hant.
  - The German pages (/de, /de/merge-pdf, /de/category/pdf-tools, /de/add-text-to-pdf and the others) show the same 10.
  - The anchors look like `<a href="https://ilovemytools.store/pl/merge-pdf" hreflang="pl" lang="pl">`. They are plain followed links (no `rel` attribute).
- **Impact:**
  - This is not a hreflang error. Anchor `hreflang` attributes are not annotations Google uses.
  - However, every indexable page sends 7 followed internal links to noindexed pages. That spends crawl budget and splits internal link equity across roughly 7 times as many URLs as the indexable set. This matters while the site is recovering from de-indexing.
  - It also goes against the stated end state (switcher shows only en, de, it).
- **Recommendation:**
  - Show only en, de and it in the switcher on indexable pages. Do not change any URL or canonical.
  - If the other locales must stay reachable for users, a non-crawlable control (for example a button or select that navigates with JS) or a single "More languages" link would cut the link fan-out.

**OPP-2: zh switcher anchor attributes are inconsistent. Severity: Very low (cosmetic).**
- **Evidence:** the switcher anchor is `hreflang="zh-Hant" lang="zh"`, while /zh pages declare `<html lang="zh-Hant">`.
- **Impact:** none on search. This is an accessibility and consistency nit.
- **Recommendation:** use `lang="zh-Hant"` on the anchor, or drop the anchor entirely as part of OPP-1.

**OPP-3: The guide-page switcher points to locale home pages. Severity: Very low.**
- **Evidence:** on /guides/how-to-merge-pdf-files the de and it switcher entries go to /de and /it, which are unrelated pages.
- **Impact:** this is correct for hreflang, because the guide has no tags. It is only a small UX surprise.
- **Recommendation:** optionally label those entries (for example "German home"), or hide the switcher on English-only content.

## Method
- Fetched pages with `curl -A "Mozilla/5.0 (compatible; Googlebot/2.1)"` directly. DNS resolved to Cloudflare, and the site returned 200.
- Parsed `<head>` for hreflang, canonical, meta robots and `<html lang>`. Also checked response headers for `X-Robots-Tag` and `Link`.
- **Full crawl:** fetched all 259 `<loc>` URLs in https://ilovemytools.store/sitemap.xml. For each page, checked:
  - canonical is self
  - robots is `index`
  - lang matches the URL prefix
  - hreflang codes are exactly {de, en, it, x-default}
  - the set includes the page itself
  - x-default equals en
  - URLs are absolute
  - the HTML set matches the sitemap set
  - reciprocity holds (every target carries the same set)
- Sent HEAD-equivalent requests to all 208 unique sitemap hrefs. All returned 200, except /sitemap.xsl, which is the stylesheet and not a page.
- **Result:** 0 issues.
