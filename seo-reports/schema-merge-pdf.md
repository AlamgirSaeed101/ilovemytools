# Schema audit: /merge-pdf (primary) vs /, guide, category

Date: 2026-11-30. Live fetch (raw HTML, server-rendered; no Microdata/RDFa; all JSON-LD parses as valid). Read-only.
Schema score: **86/100**

## Baseline: exact @type list per page (document order)

- /merge-pdf: Organization, WebSite, BreadcrumbList, WebApplication, WebPage, HowTo, FAQPage
  (nested: ContactPoint, Place, Person, ListItem x3, Offer, ImageObject x2, SpeakableSpecification, CreativeWork x2, HowToTool, HowToStep x4, Question x8, Answer x8)
- / : Organization, WebSite, ItemList (60 ListItem), FAQPage (5 Q), WebPage
- /guides/how-to-merge-pdf-files: Organization, WebSite, BreadcrumbList, FAQPage (3 Q), Article, WebPage
- /category/pdf-tools: Organization, WebSite, BreadcrumbList (2 items), FAQPage (5 Q), CollectionPage (hasPart: 26 WebApplication stubs)

## Checks

- FAQPage visibility: all 21 Q/A pairs (8 + 5 + 3 + 5) found verbatim in visible text. PASS. FAQ rich results are retired (May 2026), so FAQPage here is Info only.
- HowTo (/merge-pdf only): 4 steps, all visible on page, step urls point to #how-to which exists. Valid. Owner: leave as is. No HowTo on any other page and none to be added. Google gives no rich result for it.
- BreadcrumbList matches visible breadcrumbs: merge-pdf (Home > PDF Tools > Merge PDF), guide (Home > Guides > title), category (Home > PDF Tools). PASS. Home has none (correct).
- Organization/WebSite: identical, same @id (#organization, #website) on all 4 pages, publisher references resolve. Consistent.
- WebApplication on tool page: present with name, url, applicationCategory, operatingSystem, offers (price 0), screenshot, image, author/publisher refs. PASS.
- Article on guide: present; headline, image, datePublished, dateModified, author Person, publisher. PASS.
- dateModified vs visible vs sitemap:
  - /merge-pdf: schema 2026-11-16 = visible "Last updated: November 16, 2026" = sitemap lastmod 2026-11-16. Consistent, looks like a real content date (not deploy date; / has lastmod 11-27 and category 11-19, so dates differ per page).
  - guide: dateModified = datePublished = 2026-10-10 = visible = sitemap. Consistent.
  - category: sitemap 2026-11-19, no dateModified in schema or visible date. Home: sitemap 2026-11-27, none in schema.
  - Page also shows "Tested ... November 4, 2026" (a test date, not a modification date, which is fine).

## Findings

1. OPPORTUNITY, Low: ContactPoint availableLanguage lists only English, German, Italian, but the site serves en, es, pt, fr, de, it. Add Spanish, Portuguese, French for accuracy (sitewide, in Organization).
2. OPPORTUNITY, Low: WebApplication on /merge-pdf has no datePublished and no aggregateRating/review. Do not fabricate ratings; add only if real user reviews exist. Google software-app rich results require rating or review, so there is no rich result without them.
3. OPPORTUNITY, Low: WebApplication and WebPage on /merge-pdf are unlinked (no @id, no mainEntity/about linking WebPage -> WebApplication, no breadcrumb link). Add @id to WebApplication and `"mainEntity": {"@id": ...}` on WebPage; BreadcrumbList could be tied via `breadcrumb`.
4. OPPORTUNITY, Low: WebApplication/WebPage have no @id and WebApplication lacks `offers` priced on page only; fine. Category CollectionPage `hasPart` contains 26 WebApplication stubs with only name/url. Valid but thin; could use ItemList instead (cosmetic).
5. OPPORTUNITY, Info: FAQPage present on 4 of 4 pages except none invalid; no Google SERP benefit since May 2026 retirement. Visible and accurate, so harmless; leave unless the owner wants to prune. (Related: commit 321a220 already removed keyword-variant FAQs.)
6. OPPORTUNITY, Info: HowTo on /merge-pdf has no rich result. Left as is per owner.
7. OPPORTUNITY, Info: Home and category lack dateModified on WebPage/CollectionPage while sitemap carries lastmod. Add only if tied to a real content date, to avoid build-date drift.
8. OPPORTUNITY, Info: Organization founder is a Person with @id defined at /about/m-alamgir-saeed#person; the guide Article author re-declares the same @id with fewer fields (same id, no conflict). Optional: reference by @id only.

## CONFIRMED DEFECTS

None. No invalid JSON, no placeholder text, no http contexts, no relative URLs, no deprecated types other than the owner-approved HowTo, ISO 8601 dates throughout. The only inaccuracy is Finding 1 (rated Low, filed as opportunity because it is incomplete rather than wrong).

## Notes

- Canonicals match the page URLs; nothing about URLs or canonicals was assessed or changed.
- Scratch copies of the fetched HTML are in the session scratchpad only.
