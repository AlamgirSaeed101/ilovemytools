# Content quality review: /domain-authority-checker

- URL: https://ilovemytools.store/domain-authority-checker (read-only review, nothing changed)
- Fetched: 30 Nov 2026, HTTP 200, Cloudflare HIT, rendered with Playwright (browser sandbox on). Main copy, headings and FAQ are in the raw HTML, so Google gets them without running JavaScript.
- GSC status (owner): "Crawled - currently not indexed", which is a quality judgement.
- Cross-checked against the source: `config/tools.php` (entry `domain-authority-checker`), `config/tool-notes.php`, `resources/views/pages/tool.blade.php`, `app/Support/OpenPageRank.php`, `app/Support/DomainInfo.php`, `resources/js/tools/DomainAuthority.jsx`.

## Scores

| Measure | Score |
|---|---|
| **Content quality (overall)** | **62 / 100** |
| Experience (20%) | 60: one real dated test, but only 2 domains, both extremes |
| Expertise (25%) | 70: correct and honest explanation of OpenPageRank vs DA/DR/AS, cites the methodology |
| Authoritativeness (25%) | 40: no named author or reviewer, new site, one cited guide |
| Trustworthiness (30%) | 58: clear data source; two statements in the trust copy are wrong (see D1, D2) |
| E-E-A-T weighted (this skill's model, not Google's) | 57.5 |
| AI citation readiness | 70: clean question H2s, comparison table, FAQPage/HowTo schema, sources; but answers repeat each other and there is no quotable worked bulk example |
| Readability | Flesch about 58 (plain English), 13.7 words per sentence on average. Fine. |
| Templated metadata (`metadata_template.py`) | site_risk low, templated_ratio 0.0, no shared CTA, no flags |

## Page facts

- **Title** (51 chars): `Bulk Domain Authority Checker: Check 100 Sites Free`
- **Meta description** (150 chars): `Free bulk domain authority checker: check up to 100 domains at once, no sign-up. See authority score, global rank and referring domains, export as CSV.`
- **H1**: `Bulk Domain Authority Checker`. Tagline: "Compare the authority of up to 100 websites in seconds."
- **Dates**: visible "Last updated: November 16, 2026"; "Tested on the live site on November 4, 2026"; `dateModified` 2026-11-16 in the schema.
- **Schema**: WebApplication, WebPage (with citations and speakable), BreadcrumbList, HowTo, FAQPage (9 Q&As), Organization/WebSite. All valid.

**Heading outline**
```
H1 Bulk Domain Authority Checker
  H2 What is the Bulk Domain Authority Checker tool?
  H2 How to use the Bulk Domain Authority Checker tool
  H2 We tested it
    H3 Limits
  H2 Features
  H2 How do I check domain authority in bulk?
  H2 Free bulk domain rank checker: score and global rank for 100 sites
  H2 Is this the same as Moz Domain Authority?
  H2 What is a good score?
  H2 What do the domain details show?
  H2 Frequently asked questions
    H3 x9 (How do I check the DA of a website? / Where do the scores come from? / How can I increase my score? /
          Why does a site show Not found? / Is there a mass domain authority checker? / Is this bulk DA checker free? /
          Can I check Page Authority in bulk too? / Is this a bulk domain rank checker? / Why 0-10 instead of 0-100?)
  H2 Sources / Read the guide / Related tools / More in Developer Tools  (site chrome)
```

**Word count**: about 1,045 words of main content (trafilatura `extracted_text`; the full rendered page is about 2,660 words including nav, footer and tool UI). About 250 to 300 of those 1,045 words restate other sections (see D4), so the **unique, non-boilerplate text is roughly 650 to 750 words**. Template sentences shared by every tool page (badges, server notice, "sample files we made for the test", section scaffolding) are not counted as unique.

## Target keyword coverage

| Keyword | Where it appears | Verdict |
|---|---|---|
| bulk domain authority checker | Title, H1, meta, intro H2s, FAQ "Is this bulk domain authority checker free?" (3 body uses) | Well served |
| bulk domain authority check | Only inside "checker" phrasing; H2 "How do I check domain authority in bulk?" covers the intent | Adequate |
| free bulk domain authority checker | Meta description (exact), title has "Free", FAQ on price. Exact phrase not in the body | Adequate; the FAQ answer is honest about the rate limits, which is good |
| mass domain authority checker | Only in the FAQ "Is there a mass domain authority checker?" | Weak, and inserted as a keyword (D5) |
| bulk domain rank checker | H2 plus FAQ "Is this a bulk domain rank checker?" | Covered, but in two overlapping places (D4) |

None of the uses is stuffing by density. The problem is how they are used: two FAQs exist mainly to repeat a phrase and answer "Yes, this tool...".

## Honesty about what the score is

What the page does well:
- The intro names the metric straight away: "each one's OpenPageRank score from 0 to 10".
- "Is this the same as Moz Domain Authority?" answers "No. Domain Authority (DA) is a 0-100 score owned by Moz... This tool shows OpenPageRank... the numbers can't be converted into each other."
- The results footer says "Scores: OpenPageRank (0-10), based on the Common Crawl link graph." and "Data from {date}."
- It states the limits: up to 100 domains per run, 10 checks a minute, a shared daily allowance, and "Not found" for small sites.
- It cites sources: OpenPageRank methodology and Common Crawl.

What is missing or wrong is covered under D1, D2, O3 and O4.

## Findings

### D1. CONFIRMED DEFECT (High): a "Runs in your browser" badge on a tool that runs on the server
- Evidence: the header badges read "Free · Runs in your browser · No sign up". The next block says "This tool asks our server to fetch the address you enter." The test note also says "This tool does use our server".
- Cause: `resources/views/pages/tool.blade.php` line 15 puts `['shield', 'Runs in your browser']` on every tool, even though this tool has `'server' => true` in `config/tools.php`.
- Why it matters: on a trust-led site, the top of the page contradicts itself. Quality raters and users read this as careless or misleading.
- Fix: show the badge only when `server` is false. For server tools, use an accurate badge such as "Only the domain names are sent".

### D2. CONFIRMED DEFECT (High): "We don't store the address or the results" is not accurate, and it does not say domains go to a third party
- Evidence: the notice says "We don't store the address or the results." But `app/Support/OpenPageRank.php` caches each domain's result for 7 days (`CACHE_DAYS = 7`, `Cache::put("opr:$domain", ...)`), and `app/Support/DomainInfo.php` caches domain details for 6 hours. Domains are also sent to the OpenPageRank API, and for Details to RDAP registries and public DNS. The data-handling text never says so.
- Also, "fetch the address you enter" is generic server-tool wording. This tool does not fetch the site; it looks up the domain's score.
- Fix (no new claims needed, only accurate ones): for example, "Your domain list is sent to our server, which looks each domain up with the OpenPageRank API (and RDAP/DNS for Details). We keep each domain's score in a cache for up to 7 days so repeat checks are fast. The cache is not linked to you, and we don't keep your list." Check this against your logging setup before publishing.

### D3. CONFIRMED DEFECT (Medium): templated test note that doesn't fit this tool
- Evidence: "Tested on the live site on November 4, 2026, with sample files we made for the test." The tool takes no files. "the request carried only the domain names, 50 bytes in this test" is a filler metric that tells the reader nothing.
- This is the "repetitive structure across pages" pattern the QRG flags as low-effort content, and it weakens the page's only first-hand-experience section.
- Fix: replace it with one specific sentence, for example "Tested on 4 November 2026 by pasting N real domains...", and drop the byte count.

### D4. CONFIRMED DEFECT (Medium): FAQs and H2 sections that repeat each other (about a quarter of the copy)
- "How do I check domain authority in bulk?" (H2), "How do I check the domain authority of a website?" (FAQ) and "How to use" all give the same paste-and-click steps.
- The H2 "Free bulk domain rank checker: score and global rank for 100 sites" and the FAQ "Is this a bulk domain rank checker?" give the same answer.
- "Is this the same as Moz Domain Authority?" and "Why is the score from 0 to 10 instead of 0 to 100?" give the same answer.
- "up to 100" appears 10 times in about 1,045 words.
- Effect: the unique-text total falls to about 700 words, and the page looks written for keywords rather than readers.
- Fix: merge each pair. Use the freed space for the content gaps in O1 to O4.

### D5. CONFIRMED DEFECT (Low): FAQ written for a keyword
- Evidence: "Is there a mass domain authority checker? Yes, this tool checks authority in bulk, also called mass checking..." No real user asks this; it exists to place the phrase.
- Fix: work "mass" in naturally, for example in the bulk H2: "Check domain authority in bulk (mass check up to 100 sites)". Then replace the FAQ with a real question, such as "What happens to domains that aren't valid?"

### O1. OPPORTUNITY (High): no worked bulk example; the test covers only 2 extreme domains
- Evidence: the only table holds wikipedia.org (9.63, #36, 627,034) and ilovemytools.store ("Not found"). That shows the scale's ends but not the actual job: comparing a list of competitors or guest-post prospects.
- Fix: run a real check of 5 to 10 real domains from one niche (no invented numbers) and publish the dated results with 2 or 3 sentences on how to read them. For example: which prospect is strongest, what a 0.5 gap means on a logarithmic scale, how referring domains relate to the score. Show the CSV columns (domain, score, global rank, referring domains) and one sample row from that run. This is the strongest experience signal available, and AI answers can quote it.

### O2. OPPORTUNITY (Medium): the Details feature is described but never shown
- "What do the domain details show?" lists registrar, dates, IP, DNS, email provider and certificate, but the test shows none of it.
- Fix: add one real Details example, such as wikipedia.org, from an actual run. This also explains why the page links to Domain Age Checker.

### O3. OPPORTUNITY (Medium): data freshness is stated inconsistently
- The page says "The scores are updated monthly." The tool shows "Data from {date}." The server caches results for 7 days.
- Fix: say "Scores come from OpenPageRank's latest dataset (the date is shown under the results) and may be cached by us for up to 7 days." Keep "monthly" only if OpenPageRank's methodology page says so, and cite it there.

### O4. OPPORTUNITY (Medium): input handling the page doesn't explain
- The tool skips invalid lines ("Skipped (not a domain): {list}") and turns URLs into domains. The page mentions the URL handling but not the skip warning, subdomain handling, or duplicate handling.
- Fix: one short FAQ, "What counts as a domain?", covering URLs, www, subdomains (describe the real behaviour after checking the code), duplicates, and skipped lines.

### O5. OPPORTUNITY (Medium): unsourced score bands
- Evidence: "small established sites often score 2-4, well-known brands 5-7". This is plausible, but no source or own data backs it.
- Fix: link these bands to the OpenPageRank methodology, or to your own published sample from O1, or soften them to "typically lower/higher".

### O6. OPPORTUNITY (Medium): no named author or reviewer
- The page credits only the Organization. There is no visible byline or "checked by" with a name and a short relevant credential, even though the site's Organization schema has a Person.
- Fix: add a visible "Written and tested by [real person], [real role]" with a link to an about page. Do not invent credentials.

### O7. OPPORTUNITY (Low): related tools are only loosely related
- Evidence: the related tools list shows Broken Link Checker, Readability Checker, What Is My IP and Domain Age Checker, and the category block adds JSON Formatter and Base64. The page sits under "Developer Tools", although its users are SEO and link-building people.
- Inbound links are good: guides "What is a good domain authority score?" (the tool's own guide, which already has a richer real test), "How to find broken links" and the domain-age guide, plus the broken-link-checker, domain-age-checker and what-is-my-ip tool pages.
- Fix: put Domain Age Checker and Broken Link Checker first. Swap What Is My IP for the guide link. Add one in-copy link from "What is a good score?" to `/guides/what-is-a-good-domain-authority-score`, which has a fuller explanation, so the tool page and guide back each other up instead of competing.

### O8. OPPORTUNITY (Low): no short definition of the main term
- The intro is a good answer-first block. Adding one quotable sentence for AI answers would help, for example "OpenPageRank is a free 0-10 link-authority score built from Common Crawl data; it is not Moz Domain Authority." (The speakable selector already targets `.tool-intro`.)

## What is NOT a problem
- Title, meta and H1 are relevant, not templated (the script found nothing), and within length.
- Nothing claims to be Moz DA. The disclaimer appears in the intro, an H2, two FAQs and the results footer.
- The copy is in the raw HTML (no JS-only content risk), the schema is valid, and the canonical points to itself. No URL or canonical change is advised.
- (A "Moz�s" glyph seen in terminal output was a console encoding artefact. The source has a correct U+2019 apostrophe.)

## Priority order
1. D1 + D2 (trust copy accuracy). These are template-level fixes and will also fix other server tools: broken-link-checker and domain-age-checker.
2. O1 + D3 (replace the templated test note with a real multi-domain worked example).
3. D4 + D5 (merge duplicate Q&As; use the space for O3/O4 questions about real queries).
4. O6, O5, O2, O7, O8.
