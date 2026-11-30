# Sitemap audit: https://ilovemytools.store/sitemap.xml (2026-11-30, read-only)

## Totals
- Single urlset (no index), valid XML, HTTP 200, 116,565 bytes. **259 URLs exactly**, 0 duplicates, 0 invalid locs, 0 cross-host. Matches owner's expectation of ~259.
- Declared in robots.txt. /sitemap_index.xml, /sitemap-index.xml, /wp-sitemap.xml return 404 (expected).
- Per language: en 121, de 69, it 69. **es/pt/fr/pl/ur/ko/zh: 0 URLs** (and none in any hreflang href).
- Per section (en / de / it): home 1/1/1; tools 60/60/60 (180 total); categories 8/8/8 (24); guides 47/0/0 (46 articles + /guides index); legal 4/0/0 (about, contact, privacy-policy, terms); author page /about/m-alamgir-saeed 1/0/0.
- Sum: 3 + 180 + 24 + 47 + 4 + 1 = 259.

## Status / canonical / robots (all 259 fetched, not just a sample)
- 259/259 return 200 with no redirect (Location empty). All 138 de/it URLs included.
- Canonical equals the URL itself on all 259. Meta robots on all 259: `index, follow, max-image-preview:large` (none noindex).
- Two transient 503s appeared during an 8-parallel crawl (/it/fill-pdf, /sejda-alternative). Both returned 200 on re-fetch.

## hreflang in sitemap
- Present (xhtml:link) on 207 URLs (home, tools, categories in en/de/it): each has en, de, it and x-default (x-default = English). 207 x 4 = 828 links plus the root. Counts: 207 each of en/de/it/x-default.
- Reciprocal and complete. All hreflang targets are themselves in the sitemap. No noindex language is referenced.
- Not annotated (single-language, correct): guides, legal pages, author page.

## lastmod
- 259/259 present and valid W3C dates; range 2026-09-30 to 2026-11-27; 
- Most common 2026-11-16 (78 URLs, 30%), 2026-11-10 (42), 2026-11-19 (22), 2026-10-03/04 (18 each), 2026-09-30 (17). Not all identical, so the spread looks like per-tool `updated` values.
- Home, all 8 categories (x3 languages) and the 4 legal pages use a single global value (max tool `updated`, here 2026-11-27) per the controller. The /guides index also shows 2026-11-27. These are not independent content-change dates.
- de/it URLs carry the same lastmod as the English page, so translated text changes are not reflected separately.

## Priority / changefreq
- `<priority>` appears on all 259 URLs; no changefreq. Google ignores priority.

## Pages linked from home/de/it/guides but not in sitemap
- /de and /it about, contact, privacy-policy, terms (8 URLs): noindex,follow. Correct to omit.
- /es /pt /fr /pl /ur /ko /zh: language switcher links; noindex,follow. Correct to omit.
- /site.webmanifest: not a page.
- No indexable linked page is missing. (Only home, /de, /it, /guides homepages were scanned for links; nav/footer are in those.)

## Findings
1. OPPORTUNITY, Low: `<priority>` on every URL is ignored by Google; can be dropped (no URL/canonical change).
2. OPPORTUNITY, Low: category, home and legal lastmod all equal the newest tool date (2026-11-27), so they change with any tool edit. Using the real last-change date per page would make lastmod more trustworthy to Google.
3. OPPORTUNITY, Low: 30% of URLs share 2026-11-16. Verify that this reflects real content changes (could be a batch edit). Cannot tell from the sitemap alone.
4. OPPORTUNITY, Low-Medium: transient 503s on two URLs under 8 parallel requests (Cloudflare/origin). Reproduce at low rate; if Googlebot hits these, it would delay crawling. Not reproducible on retry.
5. No CONFIRMED DEFECT found: no noindex-language URLs, no redirects, no non-200, no canonical mismatches, count matches expectation.
